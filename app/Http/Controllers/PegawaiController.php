<?php

namespace App\Http\Controllers;

use App\Models\BeasiswaProgram;
use App\Models\DataAkademik;
use App\Models\DataDukcapil;
use App\Models\Pengajuan;
use App\Models\User;
use App\Services\PythonRunner;
use App\Services\XAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    /**
     * Dashboard Utama Pegawai (Admin, Verifikator, Pimpinan)
     */
    public function dashboard(Request $request)
    {
        BeasiswaProgram::ensureDefaults();

        $user = Auth::user();
        $role = $user->role;

        $query = Pengajuan::query()->with(['user', 'program'])->latest();

        // Filter status: Pimpinan default melihat berkas siap diputuskan jika tidak memilih filter eksplisit
        $statusFilter = $request->query('status');
        if ($statusFilter !== null && $statusFilter !== '' && $statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        } elseif ($statusFilter === null && !$request->filled('search') && !$request->filled('jalur')) {
            if ($role === 'pimpinan') {
                $statusFilter = 'menunggu_keputusan';
                $query->where('status', 'menunggu_keputusan');
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%")
                  ->orWhere('nomor_registrasi', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('jalur')) {
            $query->where('jalur', strtoupper($request->jalur));
        }

        $pengajuans = $query->paginate(10)->withQueryString();

        // Pastikan setiap pengajuan memiliki xai_data terbaru
        foreach ($pengajuans as $p) {
            if (!$p->xai_data) {
                $p->xai_data = XAIService::analyze($p);
                $p->save();
            }
        }

        $programs = BeasiswaProgram::orderBy('id')->get();

        $stats = [
            'total'               => Pengajuan::count(),
            'menunggu_verifikasi' => Pengajuan::where('status', 'menunggu_verifikasi')->count(),
            'perlu_perbaikan'     => Pengajuan::where('status', 'perlu_perbaikan')->count(),
            'menunggu_keputusan'  => Pengajuan::where('status', 'menunggu_keputusan')->count(),
            'disetujui'           => Pengajuan::where('status', 'disetujui')->count(),
            'ditolak'             => Pengajuan::where('status', 'ditolak')->count(),
            'dukcapil_count'      => DataDukcapil::count(),
            'akademik_count'      => DataAkademik::count(),
            'users_count'         => User::count(),
        ];

        return view('pegawai.dashboard', compact('user', 'role', 'pengajuans', 'stats', 'programs', 'statusFilter'));
    }

    /**
     * Detail Berkas Pengajuan & Hasil Analisis xAI + Audit OCR
     */
    public function show(int $id)
    {
        BeasiswaProgram::ensureDefaults();

        $pengajuan = Pengajuan::with(['user', 'program', 'verifier', 'decider'])->findOrFail($id);

        if (!$pengajuan->xai_data) {
            $pengajuan->xai_data = XAIService::analyze($pengajuan);
            $pengajuan->save();
        }

        $program = $pengajuan->program ?: BeasiswaProgram::where('kode', strtoupper((string) $pengajuan->jalur))->first();

        return view('pegawai.pengajuan-detail', compact('pengajuan', 'program'));
    }

    /**
     * Aksi Verifikator: Loloskan & Teruskan ke Pengambil Keputusan (Pimpinan)
     */
    public function teruskan(Request $request, int $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!in_array($pengajuan->status, ['menunggu_verifikasi', 'perlu_perbaikan'], true)) {
            return redirect()->back()->with('error', 'Pengajuan ini sudah melewati tahap verifikasi.');
        }

        $request->validate([
            'catatan' => 'nullable|string|max:1000',
        ]);

        $catatanVerifikator = $request->filled('catatan')
            ? $request->catatan
            : 'Berkas, hasil OCR, dan analisis xAI telah diperiksa oleh Verifikator. Memenuhi syarat untuk diteruskan ke Pengambil Keputusan.';

        $pengajuan->update([
            'status'      => 'menunggu_keputusan',
            'catatan'     => $catatanVerifikator,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('pegawai.dashboard')
            ->with('success', "Pengajuan {$pengajuan->nomor_registrasi} ({$pengajuan->nama_lengkap}) berhasil disetujui verifikator dan diteruskan ke Pengambil Keputusan.");
    }

    /**
     * Aksi Verifikator: Kembalikan Berkas ke Calon Penerima (Perlu Perbaikan)
     */
    public function kembalikan(Request $request, int $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!in_array($pengajuan->status, ['menunggu_verifikasi', 'perlu_perbaikan'], true)) {
            return redirect()->back()->with('error', 'Pengajuan yang sudah diputuskan tidak dapat dikembalikan.');
        }

        $validated = $request->validate([
            'catatan_perbaikan' => 'required|string|min:5|max:1000',
        ]);

        $pengajuan->update([
            'status'      => 'perlu_perbaikan',
            'catatan'     => $validated['catatan_perbaikan'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('pegawai.dashboard')
            ->with('warning', "Pengajuan {$pengajuan->nomor_registrasi} dikembalikan kepada pemohon untuk revisi.");
    }

    /**
     * Aksi Verifikator: Tolak Pengajuan
     */
    public function tolak(Request $request, int $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (!in_array($pengajuan->status, ['menunggu_verifikasi', 'perlu_perbaikan'], true)) {
            return redirect()->back()->with('error', 'Pengajuan ini tidak dapat ditolak pada tahap saat ini.');
        }

        $validated = $request->validate([
            'alasan_penolakan' => 'required|string|min:5|max:1000',
        ]);

        $pengajuan->update([
            'status'      => 'ditolak',
            'catatan'     => $validated['alasan_penolakan'],
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return redirect()->route('pegawai.dashboard')
            ->with('error', "Pengajuan {$pengajuan->nomor_registrasi} ditolak oleh Verifikator.");
    }

    /**
     * Aksi Pimpinan: Putuskan Penerimaan Beasiswa (ACC / Tolak Final + Cek Sisa Slot)
     */
    public function putuskan(Request $request, int $id)
    {
        $validated = $request->validate([
            'keputusan' => 'required|in:disetujui,ditolak',
            'catatan'   => 'nullable|string|max:1000',
        ]);

        return DB::transaction(function () use ($validated, $id) {
            $pengajuan = Pengajuan::lockForUpdate()->findOrFail($id);

            if ($pengajuan->status !== 'menunggu_keputusan') {
                return redirect()->back()->with('error', 'Hanya pengajuan berstatus Menunggu Keputusan yang dapat diputuskan oleh Pimpinan.');
            }

            $status = $validated['keputusan'];

            if ($status === 'disetujui') {
                $program = BeasiswaProgram::where('id', $pengajuan->beasiswa_program_id)
                    ->orWhere('kode', strtoupper((string) $pengajuan->jalur))
                    ->lockForUpdate()
                    ->first();

                if ($program && $program->sisaSlot() <= 0) {
                    return redirect()->back()->with('error', "Kuota untuk {$program->nama_program} sudah penuh (0 slot tersisa). Tidak dapat menyetujui pengajuan tambahan.");
                }
            }

            $catatan = !empty($validated['catatan'])
                ? $validated['catatan']
                : ($status === 'disetujui'
                    ? 'Selamat! Permohonan beasiswa Anda telah disetujui secara resmi oleh Pengambil Keputusan Pemko Batam.'
                    : 'Mohon maaf, permohonan beasiswa belum dapat disetujui oleh Pengambil Keputusan.');

            $pengajuan->update([
                'status'     => $status,
                'catatan'    => $catatan,
                'decided_by' => Auth::id(),
                'decided_at' => now(),
            ]);

            $label = $status === 'disetujui' ? 'Diterima (ACC Resmi)' : 'Ditolak';
            return redirect()->route('pegawai.dashboard')
                ->with('success', "Keputusan final berhasil disimpan: {$pengajuan->nomor_registrasi} dinyatakan {$label}.");
        });
    }

    // ─────────────────────────────────────────────────────────────────────
    //  MANAJEMEN DATA EKSTERNAL (Referensi Dukcapil & Akademik)
    // ─────────────────────────────────────────────────────────────────────

    public function dataEksternal(Request $request)
    {
        $user = Auth::user();
        $role = $user->role;
        $activeTab = $request->query('tab', 'dukcapil');
        $search = $request->query('search');

        $dukcapilQuery = DataDukcapil::query()->latest();
        if ($search && $activeTab === 'dukcapil') {
            $dukcapilQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%")
                  ->orWhere('kecamatan', 'LIKE', "%{$search}%")
                  ->orWhere('kelurahan', 'LIKE', "%{$search}%");
            });
        }
        $dukcapils = $dukcapilQuery->paginate(15, ['*'], 'dukcapil_page')->withQueryString();

        $akademikQuery = DataAkademik::query()->latest();
        if ($search && $activeTab === 'akademik') {
            $akademikQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%")
                  ->orWhere('nisn', 'LIKE', "%{$search}%")
                  ->orWhere('asal_sekolah', 'LIKE', "%{$search}%")
                  ->orWhere('nama_kampus_diterima', 'LIKE', "%{$search}%");
            });
        }
        $akademiks = $akademikQuery->paginate(15, ['*'], 'akademik_page')->withQueryString();

        $stats = [
            'dukcapil_count' => DataDukcapil::count(),
            'akademik_count' => DataAkademik::count(),
        ];

        return view('pegawai.data-eksternal', compact('user', 'role', 'activeTab', 'dukcapils', 'akademiks', 'stats', 'search'));
    }

    public function storeDataEksternal(Request $request)
    {
        $tipe = $request->input('tipe_data');
        if ($tipe === 'dukcapil') {
            $validated = $request->validate([
                'nik'                 => 'required|string|max:20|unique:data_dukcapils,nik',
                'nama_lengkap'        => 'required|string|max:255',
                'tempat_lahir'        => 'required|string|max:100',
                'tanggal_lahir'       => 'required|date',
                'jenis_kelamin'       => 'required|in:Laki-laki,Perempuan',
                'kecamatan'           => 'required|string|max:100',
                'kelurahan'           => 'required|string|max:100',
                'alamat_lengkap'      => 'required|string',
                'status_kependudukan' => 'required|string|max:50',
                'kategori_wilayah'    => 'required|in:MAINLAND,HINTERLAND,LUAR_BATAM',
            ]);
            DataDukcapil::create($validated);
            $this->reanalyzeActiveByNik($validated['nik']);
            return redirect()->route('pegawai.data-eksternal', ['tab' => 'dukcapil'])
                ->with('success', "Data Dukcapil untuk {$validated['nama_lengkap']} berhasil ditambahkan.");
        }

        $validated = $request->validate([
            'nik'                    => 'required|string|max:20',
            'nisn'                   => 'nullable|string|max:20',
            'nama_lengkap'           => 'required|string|max:255',
            'asal_sekolah'           => 'required|string|max:255',
            'jurusan_sekolah'        => 'nullable|string|max:100',
            'tahun_lulus'            => 'nullable|integer|min:2015|max:2035',
            'jalur_seleksi'          => 'required|in:SNBP,SNBT,HINTERLAND',
            'nama_kampus_diterima'   => 'required|string|max:255',
            'program_studi_diterima' => 'required|string|max:255',
            'nilai_rata_rapor'       => 'nullable|numeric|min:0|max:100',
            'skor_utbk'              => 'nullable|numeric|min:0|max:1000',
            'status_kelulusan'       => 'required|in:DITERIMA,TIDAK_LOLOS',
        ]);
        DataAkademik::create($validated);
        $this->reanalyzeActiveByNik($validated['nik']);

        return redirect()->route('pegawai.data-eksternal', ['tab' => 'akademik'])
            ->with('success', "Data Akademik untuk {$validated['nama_lengkap']} berhasil ditambahkan.");
    }

    public function updateDataEksternal(Request $request, string $type, int $id)
    {
        if ($type === 'dukcapil') {
            $record = DataDukcapil::findOrFail($id);
            $validated = $request->validate([
                'nama_lengkap'        => 'required|string|max:255',
                'kecamatan'           => 'required|string|max:100',
                'kelurahan'           => 'required|string|max:100',
                'status_kependudukan' => 'required|string|max:50',
                'kategori_wilayah'    => 'required|in:MAINLAND,HINTERLAND,LUAR_BATAM',
            ]);
            $record->update($validated);
            $this->reanalyzeActiveByNik($record->nik);
            return redirect()->route('pegawai.data-eksternal', ['tab' => 'dukcapil'])
                ->with('success', "Data Dukcapil NIK {$record->nik} diperbarui.");
        }

        $record = DataAkademik::findOrFail($id);
        $validated = $request->validate([
            'nama_lengkap'           => 'required|string|max:255',
            'jalur_seleksi'          => 'required|in:SNBP,SNBT,HINTERLAND',
            'nama_kampus_diterima'   => 'required|string|max:255',
            'program_studi_diterima' => 'required|string|max:255',
            'nilai_rata_rapor'       => 'nullable|numeric|min:0|max:100',
            'skor_utbk'              => 'nullable|numeric|min:0|max:1000',
            'status_kelulusan'       => 'required|in:DITERIMA,TIDAK_LOLOS',
        ]);
        $record->update($validated);
        $this->reanalyzeActiveByNik($record->nik);

        return redirect()->route('pegawai.data-eksternal', ['tab' => 'akademik'])
            ->with('success', "Data Akademik NIK {$record->nik} diperbarui.");
    }

    public function importDataEksternal(Request $request)
    {
        $request->validate([
            'tipe_data'  => 'required|in:dukcapil,akademik',
            'file_excel' => 'required|file|max:10240',
            'mode'       => 'required|in:upsert,truncate',
        ]);

        $file = $request->file('file_excel');
        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, ['xlsx', 'xls', 'csv', 'txt'], true)) {
            return redirect()->back()->with('error', 'Format berkas tidak didukung. Harap unggah berkas Excel (.xlsx) atau CSV (.csv).');
        }

        $storageDir = storage_path('app/temp_imports');
        if (!file_exists($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $tempFileName = 'import_' . uniqid() . '.' . $ext;
        $tempPath = $storageDir . DIRECTORY_SEPARATOR . $tempFileName;
        $file->move($storageDir, $tempFileName);

        $targetType = $request->tipe_data;
        $decoded = PythonRunner::runJson('ai/excel_parser.py', ['--file', $tempPath, '--type', $targetType], 60);

        if (file_exists($tempPath)) {
            @unlink($tempPath);
        }

        if (!$decoded || ($decoded['status'] ?? null) !== 'success') {
            $msg = $decoded['message'] ?? 'Terjadi kesalahan saat membaca isi tabel Excel/CSV.';
            return redirect()->back()->with('error', 'Gagal parsing berkas: ' . $msg);
        }

        $records = $decoded['records'] ?? [];
        if (empty($records)) {
            return redirect()->back()->with('warning', 'Berkas terbaca namun tidak ada baris data yang valid.');
        }

        if ($request->mode === 'truncate') {
            $targetType === 'dukcapil' ? DataDukcapil::truncate() : DataAkademik::truncate();
        }

        $inserted = 0;
        $updated = 0;

        try {
            foreach ($records as $r) {
                if (empty($r['nik'])) {
                    continue;
                }

                if ($targetType === 'dukcapil') {
                    if (empty($r['tanggal_lahir'])) {
                        continue;
                    }
                    $existing = DataDukcapil::where('nik', $r['nik'])->first();
                    if ($existing) {
                        $existing->update($r);
                        $updated++;
                    } else {
                        DataDukcapil::create($r);
                        $inserted++;
                    }
                } else {
                    $existing = DataAkademik::where('nik', $r['nik'])->first();
                    if ($existing) {
                        $existing->update($r);
                        $updated++;
                    } else {
                        DataAkademik::create($r);
                        $inserted++;
                    }
                }
            }
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan data ke database. Pastikan format kolom dan pilihan Pangkalan Data Target sudah sesuai (' . $e->getMessage() . ').');
        }

        $label = $targetType === 'dukcapil' ? 'Disdukcapil Kota Batam' : 'Pangkalan Akademik Kemdikbud';
        $reanalyzed = $this->reanalyzeAllActive();
        $extraInfo = $reanalyzed > 0 ? " Analisis xAI diperbarui untuk {$reanalyzed} pengajuan aktif." : '';

        return redirect()->route('pegawai.data-eksternal', ['tab' => $targetType])
            ->with('success', "Berhasil memproses {$decoded['total_records']} baris data {$label} ({$inserted} baru ditambahkan, {$updated} diperbarui).{$extraInfo}");
    }

    public function deleteDataEksternal(Request $request, string $type, int $id)
    {
        if ($type === 'dukcapil') {
            $row = DataDukcapil::findOrFail($id);
            $nik = $row->nik;
            $row->delete();
            $this->reanalyzeActiveByNik($nik);
        } elseif ($type === 'akademik') {
            $row = DataAkademik::findOrFail($id);
            $nik = $row->nik;
            $row->delete();
            $this->reanalyzeActiveByNik($nik);
        }

        return redirect()->back()->with('success', 'Data referensi berhasil dihapus.');
    }

    public function downloadTemplate(string $type)
    {
        if ($type === 'dukcapil') {
            $headers = ['nik', 'nama_lengkap', 'tempat_lahir', 'tanggal_lahir', 'jenis_kelamin', 'kecamatan', 'kelurahan', 'alamat_lengkap', 'status_kependudukan', 'kategori_wilayah'];
            $sample = ['2171010101010001', 'Fulan bin Fulan', 'Batam', '2005-01-01', 'Laki-laki', 'Batam Kota', 'Belian', 'Perumahan Graha Batam Blok A No. 1', 'AKTIF', 'MAINLAND'];
            $filename = 'template_data_dukcapil_batam.csv';
        } else {
            $headers = ['nik', 'nisn', 'nama_lengkap', 'asal_sekolah', 'jurusan_sekolah', 'tahun_lulus', 'jalur_seleksi', 'nama_kampus_diterima', 'program_studi_diterima', 'nilai_rata_rapor', 'skor_utbk', 'status_kelulusan'];
            $sample = ['2171010101010001', '0061234567', 'Fulan bin Fulan', 'SMA Negeri 1 Batam', 'MIPA', '2026', 'SNBP', 'Politeknik Negeri Batam', 'Teknik Informatika', '88.50', '', 'DITERIMA'];
            $filename = 'template_data_akademik_kemdikbud.csv';
        }

        $callback = function () use ($headers, $sample) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            fputcsv($file, $sample);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    // ─────────────────────────────────────────────────────────────────────
    //  ADMIN: KELOLA PROGRAM BEASISWA (Slot, Requirement, Tanggal)
    // ─────────────────────────────────────────────────────────────────────

    public function beasiswaIndex()
    {
        BeasiswaProgram::ensureDefaults();
        $programs = BeasiswaProgram::orderBy('id')->get();
        return view('pegawai.beasiswa', compact('programs'));
    }

    public function beasiswaUpdate(Request $request, int $id)
    {
        $program = BeasiswaProgram::findOrFail($id);

        $validated = $request->validate([
            'nama_program'    => 'required|string|max:255',
            'subjudul'        => 'nullable|string|max:255',
            'kategori_badge'  => 'nullable|string|max:60',
            'deskripsi'       => 'nullable|string|max:2000',
            'nominal_bantuan' => 'required|string|max:100',
            'kuota'           => 'required|integer|min:0|max:100000',
            'tanggal_buka'    => 'nullable|date',
            'tanggal_tutup'   => 'nullable|date|after_or_equal:tanggal_buka',
            'is_active'       => 'nullable|boolean',
            'persyaratan_text'=> 'nullable|string|max:4000',
            'required_docs'   => 'nullable|array',
        ]);

        $persyaratanLines = [];
        if (!empty($validated['persyaratan_text'])) {
            $persyaratanLines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $validated['persyaratan_text']))));
        }

        // Update status wajib/opsional dokumen pada dokumen_schema jika dikirim
        $schema = $program->dokumen_schema ?: BeasiswaProgram::defaultDocumentSchemaFor(strtolower($program->kode));
        $requiredDocs = $request->input('required_docs', []);
        if ($request->has('update_doc_flags')) {
            foreach ($schema as &$doc) {
                $doc['required'] = in_array($doc['name'], $requiredDocs, true);
            }
            unset($doc);
        }

        $program->update([
            'nama_program'    => $validated['nama_program'],
            'subjudul'        => $validated['subjudul'] ?? $program->subjudul,
            'kategori_badge'  => $validated['kategori_badge'] ?? $program->kategori_badge,
            'deskripsi'       => $validated['deskripsi'] ?? $program->deskripsi,
            'nominal_bantuan' => $validated['nominal_bantuan'],
            'kuota'           => $validated['kuota'],
            'tanggal_buka'    => $validated['tanggal_buka'] ?? null,
            'tanggal_tutup'   => $validated['tanggal_tutup'] ?? null,
            'is_active'       => $request->boolean('is_active'),
            'persyaratan'     => !empty($persyaratanLines) ? $persyaratanLines : $program->persyaratan,
            'dokumen_schema'  => $schema,
        ]);

        return redirect()->route('pegawai.beasiswa.index')
            ->with('success', "Pengaturan program {$program->nama_program} berhasil diperbarui.");
    }

    // ─────────────────────────────────────────────────────────────────────
    //  ADMIN: MANAJEMEN AKUN PENGGUNA (Pemohon, Verifikator, Pimpinan, Admin)
    // ─────────────────────────────────────────────────────────────────────

    public function usersIndex(Request $request)
    {
        $roleFilter = $request->query('role');
        $search = $request->query('search');

        $query = User::query()->latest();
        if ($roleFilter && in_array($roleFilter, ['pemohon', 'verifikator', 'pimpinan', 'admin'], true)) {
            $query->where('role', $roleFilter);
        }
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('employee_id', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->paginate(15)->withQueryString();
        $counts = [
            'all'         => User::count(),
            'pemohon'     => User::where('role', 'pemohon')->count(),
            'verifikator' => User::where('role', 'verifikator')->count(),
            'pimpinan'    => User::where('role', 'pimpinan')->count(),
            'admin'       => User::where('role', 'admin')->count(),
        ];

        return view('pegawai.users', compact('users', 'counts', 'roleFilter', 'search'));
    }

    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email',
            'role'        => ['required', Rule::in(['pemohon', 'verifikator', 'pimpinan', 'admin'])],
            'employee_id' => 'nullable|string|max:50|unique:users,employee_id',
            'password'    => 'required|string|min:8',
        ]);

        User::create([
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'role'        => $validated['role'],
            'employee_id' => $validated['role'] === 'pemohon' ? null : ($validated['employee_id'] ?: null),
            'password'    => Hash::make($validated['password']),
            'is_active'   => true,
        ]);

        return redirect()->route('pegawai.users.index')
            ->with('success', "Akun {$validated['name']} ({$validated['role']}) berhasil dibuat.");
    }

    public function usersUpdate(Request $request, int $id)
    {
        $target = User::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($target->id)],
            'role'        => ['required', Rule::in(['pemohon', 'verifikator', 'pimpinan', 'admin'])],
            'employee_id' => ['nullable', 'string', 'max:50', Rule::unique('users', 'employee_id')->ignore($target->id)],
            'password'    => 'nullable|string|min:8',
        ]);

        $payload = [
            'name'        => $validated['name'],
            'email'       => $validated['email'],
            'role'        => $validated['role'],
            'employee_id' => $validated['role'] === 'pemohon' ? null : ($validated['employee_id'] ?: null),
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $target->update($payload);

        return redirect()->route('pegawai.users.index')
            ->with('success', "Data akun {$target->name} berhasil diperbarui.");
    }

    public function usersToggle(int $id)
    {
        $target = User::findOrFail($id);
        if ($target->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $target->update(['is_active' => !$target->is_active]);
        $statusText = $target->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()->with('success', "Akun {$target->name} berhasil {$statusText}.");
    }

    public function usersDelete(int $id)
    {
        $target = User::findOrFail($id);
        if ($target->id === Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $name = $target->name;
        $target->delete();

        return redirect()->route('pegawai.users.index')->with('success', "Akun {$name} berhasil dihapus.");
    }

    // ─────────────────────────────────────────────────────────────────────
    //  INTERNAL HELPERS
    // ─────────────────────────────────────────────────────────────────────

    protected function reanalyzeActiveByNik(?string $nik): void
    {
        if (!$nik) {
            return;
        }
        $cleanNik = preg_replace('/[^0-9]/', '', $nik);
        $active = Pengajuan::whereIn('status', ['menunggu_verifikasi', 'perlu_perbaikan', 'menunggu_keputusan'])
            ->where('nik', $cleanNik)
            ->get();

        foreach ($active as $p) {
            try {
                $p->xai_data = XAIService::analyze($p);
                $p->save();
            } catch (\Throwable $e) {
                Log::warning("Re-analyze xAI gagal untuk #{$p->id}: " . $e->getMessage());
            }
        }
    }

    protected function reanalyzeAllActive(): int
    {
        $stalePengajuans = Pengajuan::whereIn('status', [
            'menunggu_verifikasi',
            'perlu_perbaikan',
            'menunggu_keputusan',
        ])->get();

        $reanalyzed = 0;
        foreach ($stalePengajuans as $p) {
            try {
                $p->xai_data = XAIService::analyze($p);
                $p->save();
                $reanalyzed++;
            } catch (\Throwable $e) {
                Log::warning("Re-analyze xAI gagal untuk #{$p->id}: " . $e->getMessage());
            }
        }

        return $reanalyzed;
    }
}
