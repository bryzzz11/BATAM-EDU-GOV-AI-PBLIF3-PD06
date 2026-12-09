<?php

namespace App\Http\Controllers;

use App\Models\BeasiswaProgram;
use App\Models\Pengajuan;
use App\Services\XAIService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PengajuanController extends Controller
{
    /**
     * Halaman Pilih Jalur Beasiswa (3 Program Resmi Pemko Batam)
     */
    public function index()
    {
        BeasiswaProgram::ensureDefaults();

        $user = Auth::user();
        $latestPengajuan = $user->latestPengajuan;
        $programs = BeasiswaProgram::orderBy('id')->get();

        return view('pengajuan.index', compact('latestPengajuan', 'programs'));
    }

    /**
     * Halaman Form Pengajuan (Biodata + OCR -> Upload Dokumen)
     */
    public function form(string $jalur)
    {
        BeasiswaProgram::ensureDefaults();

        $jalurKey = strtolower($jalur);
        $program = BeasiswaProgram::where('kode', strtoupper($jalurKey))->first();

        if (!$program) {
            return redirect()->route('pengajuan.index')->with('error', 'Program beasiswa tidak valid.');
        }

        if (!$program->isOpen()) {
            return redirect()->route('pengajuan.index')->with('error', "Pendaftaran {$program->nama_program} saat ini belum/tidak dibuka ({$program->statusPendaftaranLabel()}).");
        }

        $currentJalur = [
            'code'     => $program->kode_referensi ?? $program->kode,
            'title'    => $program->nama_program,
            'subtitle' => $program->subjudul ?? $program->deskripsi,
            'nominal'  => $program->nominal_bantuan,
            'color'    => $program->warna ?? 'green',
            'sisa'     => $program->sisaSlot(),
            'kuota'    => $program->kuota,
        ];

        $documentSchema = $program->getDocumentSchemaGroups();
        $user = Auth::user();

        return view('pengajuan.form', compact('jalurKey', 'program', 'currentJalur', 'documentSchema', 'user'));
    }

    /**
     * Proses Simpan Data Biodata & Upload Dokumen + OCR + xAI
     */
    public function store(Request $request, string $jalur)
    {
        BeasiswaProgram::ensureDefaults();

        $jalurKey = strtolower($jalur);
        $program = BeasiswaProgram::where('kode', strtoupper($jalurKey))->first();

        if (!$program) {
            return redirect()->route('pengajuan.index')->with('error', 'Program beasiswa tidak valid.');
        }

        if (!$program->isOpen()) {
            return redirect()->route('pengajuan.index')->with('error', "Pendaftaran {$program->nama_program} sudah ditutup atau kuota penuh ({$program->statusPendaftaranLabel()}).");
        }

        $documentSchema = $program->getDocumentSchemaGroups();
        $allDocs = array_merge($documentSchema['biodata'], $documentSchema['berkas']);

        $rules = [
            'nama_lengkap'   => 'required|string|max:255',
            'nik'            => 'required|numeric|digits_between:12,16',
            'tempat_lahir'   => 'required|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'no_hp'          => 'required|string|max:20',
            'email'          => 'required|email|max:255',
            'kecamatan'      => 'required|string|max:100',
            'kelurahan'      => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'nama_kampus'    => 'required|string|max:255',
            'program_studi'  => 'required|string|max:255',
            'nim'            => 'required|string|max:50',
            'semester'       => 'required|integer|min:1|max:14',
            'ipk_nilai'      => 'nullable|numeric|min:0|max:999.99',
            'file_ktp'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'ocr_data'       => 'nullable|string',
        ];

        foreach ($allDocs as $doc) {
            $reqRule = !empty($doc['required']) ? 'required' : 'nullable';
            $rules[$doc['name']] = "{$reqRule}|file|mimes:{$doc['mimes']}|max:{$doc['max_kb']}";
        }

        $validated = $request->validate($rules);

        $destinationPath = storage_path('app/pengajuan');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        $fileKtpPath = null;
        if ($request->hasFile('file_ktp')) {
            $ktpFile = $request->file('file_ktp');
            $ktpFileName = 'ktp_' . time() . '_' . Str::random(6) . '.' . $ktpFile->getClientOriginalExtension();
            $ktpFile->move($destinationPath, $ktpFileName);
            $fileKtpPath = 'pengajuan/' . $ktpFileName;
        }

        $fileRaportPath = null;
        $fileUtbkPath = null;
        $dokumenPendukung = [];

        foreach ($allDocs as $doc) {
            $field = $doc['name'];
            if (!$request->hasFile($field)) {
                continue;
            }

            $uploadedFile = $request->file($field);
            $prefixName = Str::replaceFirst('file_', '', $field);
            $savedName = $prefixName . '_' . time() . '_' . Str::random(6) . '.' . $uploadedFile->getClientOriginalExtension();
            $uploadedFile->move($destinationPath, $savedName);
            $savedPath = 'pengajuan/' . $savedName;

            if (($doc['column'] ?? null) === 'file_raport') {
                $fileRaportPath = $savedPath;
            } elseif (($doc['column'] ?? null) === 'file_utbk') {
                $fileUtbkPath = $savedPath;
            } else {
                $dokumenPendukung[$field] = [
                    'label'  => $doc['label'],
                    'bagian' => $doc['bagian'],
                    'path'   => $savedPath,
                ];
            }
        }

        // Generate No. Registrasi Unik
        $prefix = strtoupper($program->kode);
        $tahun = date('Y');
        $pattern = "BTM-{$prefix}-{$tahun}-";
        $lastRegistrasi = Pengajuan::where('nomor_registrasi', 'LIKE', $pattern . '%')
            ->orderByDesc('id')
            ->value('nomor_registrasi');

        $lastNumber = 0;
        if ($lastRegistrasi) {
            $parts = explode('-', $lastRegistrasi);
            $lastNumber = (int) end($parts);
        }
        $nomorRegistrasi = $pattern . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        // Parse OCR Data jika dikirim dari frontend Tesseract.js
        $parsedOcrData = null;
        if ($request->filled('ocr_data')) {
            $decoded = json_decode($request->input('ocr_data'), true);
            if (is_array($decoded)) {
                $parsedOcrData = $decoded;
            }
        }

        $hasDokumenColumn = Schema::hasColumn('pengajuans', 'dokumen_pendukung');
        if (!$hasDokumenColumn && !empty($dokumenPendukung)) {
            $parsedOcrData = is_array($parsedOcrData) ? $parsedOcrData : [];
            $parsedOcrData['dokumen_pendukung'] = $dokumenPendukung;
        }

        $createPayload = [
            'user_id'             => Auth::id(),
            'beasiswa_program_id' => $program->id,
            'nomor_registrasi'    => $nomorRegistrasi,
            'jalur'               => $prefix,
            'nama_lengkap'        => $validated['nama_lengkap'],
            'nik'                 => $validated['nik'],
            'tempat_lahir'        => $validated['tempat_lahir'],
            'tanggal_lahir'       => $validated['tanggal_lahir'],
            'jenis_kelamin'       => $validated['jenis_kelamin'],
            'no_hp'               => $validated['no_hp'],
            'email'               => $validated['email'],
            'kecamatan'           => $validated['kecamatan'],
            'kelurahan'           => $validated['kelurahan'],
            'alamat_lengkap'      => $validated['alamat_lengkap'],
            'nama_kampus'         => $validated['nama_kampus'],
            'program_studi'       => $validated['program_studi'],
            'nim'                 => $validated['nim'],
            'semester'            => $validated['semester'],
            'ipk_nilai'           => $validated['ipk_nilai'] ?? null,
            'file_ktp'            => $fileKtpPath,
            'file_raport'         => $fileRaportPath,
            'file_utbk'           => $fileUtbkPath,
            'status'              => 'menunggu_verifikasi',
            'catatan'             => 'Berkas berhasil diajukan dan sedang menunggu verifikasi.',
            'ocr_data'            => $parsedOcrData,
        ];

        if ($hasDokumenColumn) {
            $createPayload['dokumen_pendukung'] = $dokumenPendukung;
        }

        $pengajuan = Pengajuan::create($createPayload);

        // Jalankan Audit OCR Server + Analisis Random Forest & Exact TreeSHAP otomatis
        try {
            $xaiAnalysis = XAIService::analyze($pengajuan);
            $pengajuan->update([
                'xai_data' => $xaiAnalysis,
                'ocr_data' => $pengajuan->ocr_data,
            ]);
        } catch (\Throwable $e) {
            Log::warning('xAI analysis error: ' . $e->getMessage());
        }

        return redirect()->route('pengajuan.sukses', $pengajuan->id);
    }

    /**
     * Halaman Sukses Pengajuan
     */
    public function sukses($id)
    {
        $pengajuan = Pengajuan::with('program')->where('user_id', Auth::id())->findOrFail($id);

        return view('pengajuan.sukses', compact('pengajuan'));
    }

    /**
     * Halaman Perbaikan Berkas jika diminta oleh Verifikator
     */
    public function editPerbaikan($id)
    {
        $pengajuan = Pengajuan::with('program')->where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'perlu_perbaikan') {
            return redirect()->route('dashboard')->with('info', 'Status pengajuan Anda saat ini tidak memerlukan perbaikan.');
        }

        $jalurKey = strtolower($pengajuan->jalur);
        $program = $pengajuan->program ?: BeasiswaProgram::where('kode', strtoupper($jalurKey))->first();
        $documentSchema = $program
            ? $program->getDocumentSchemaGroups()
            : ['biodata' => [], 'berkas' => BeasiswaProgram::defaultDocumentSchemaFor($jalurKey)];

        return view('pengajuan.perbaikan', compact('pengajuan', 'jalurKey', 'documentSchema', 'program'));
    }

    /**
     * Simpan Pembaruan Berkas Perbaikan
     */
    public function updatePerbaikan(Request $request, $id)
    {
        $pengajuan = Pengajuan::with('program')->where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'perlu_perbaikan') {
            return redirect()->route('dashboard')->with('error', 'Status pengajuan tidak valid untuk perbaikan.');
        }

        $jalurKey = strtolower($pengajuan->jalur);
        $program = $pengajuan->program ?: BeasiswaProgram::where('kode', strtoupper($jalurKey))->first();
        $documentSchema = $program
            ? $program->getDocumentSchemaGroups()
            : ['biodata' => [], 'berkas' => BeasiswaProgram::defaultDocumentSchemaFor($jalurKey)];
        $allDocs = array_merge($documentSchema['biodata'], $documentSchema['berkas']);

        $rules = [
            'nama_lengkap'   => 'required|string|max:255',
            'nik'            => 'required|numeric|digits_between:12,16',
            'tempat_lahir'   => 'required|string|max:100',
            'tanggal_lahir'  => 'required|date',
            'jenis_kelamin'  => 'required|in:Laki-laki,Perempuan',
            'no_hp'          => 'required|string|max:20',
            'email'          => 'required|email|max:255',
            'kecamatan'      => 'required|string|max:100',
            'kelurahan'      => 'required|string|max:100',
            'alamat_lengkap' => 'required|string',
            'nama_kampus'    => 'required|string|max:255',
            'program_studi'  => 'required|string|max:255',
            'nim'            => 'required|string|max:50',
            'semester'       => 'required|integer|min:1|max:14',
            'ipk_nilai'      => 'nullable|numeric|min:0|max:999.99',
            'file_ktp'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'ocr_data'       => 'nullable|string',
        ];

        foreach ($allDocs as $doc) {
            $rules[$doc['name']] = "nullable|file|mimes:{$doc['mimes']}|max:{$doc['max_kb']}";
        }

        $validated = $request->validate($rules);

        $destinationPath = storage_path('app/pengajuan');
        if (!file_exists($destinationPath)) {
            mkdir($destinationPath, 0755, true);
        }

        if ($request->hasFile('file_ktp')) {
            $ktpFile = $request->file('file_ktp');
            $ktpFileName = 'ktp_' . time() . '_' . Str::random(6) . '.' . $ktpFile->getClientOriginalExtension();
            $ktpFile->move($destinationPath, $ktpFileName);
            $validated['file_ktp'] = 'pengajuan/' . $ktpFileName;
        }

        $existingPendukung = $pengajuan->getDokumenPendukungList();
        $pendukungUpdated = false;

        foreach ($allDocs as $doc) {
            $field = $doc['name'];
            if (!$request->hasFile($field)) {
                continue;
            }

            $uploadedFile = $request->file($field);
            $prefixName = Str::replaceFirst('file_', '', $field);
            $savedName = $prefixName . '_' . time() . '_' . Str::random(6) . '.' . $uploadedFile->getClientOriginalExtension();
            $uploadedFile->move($destinationPath, $savedName);
            $savedPath = 'pengajuan/' . $savedName;

            if (($doc['column'] ?? null) === 'file_raport') {
                $validated['file_raport'] = $savedPath;
            } elseif (($doc['column'] ?? null) === 'file_utbk') {
                $validated['file_utbk'] = $savedPath;
            } else {
                $existingPendukung[$field] = [
                    'label'  => $doc['label'],
                    'bagian' => $doc['bagian'],
                    'path'   => $savedPath,
                ];
                $pendukungUpdated = true;
            }
        }

        if ($pendukungUpdated) {
            if (Schema::hasColumn('pengajuans', 'dokumen_pendukung')) {
                $validated['dokumen_pendukung'] = $existingPendukung;
            } else {
                $ocrData = is_array($pengajuan->ocr_data) ? $pengajuan->ocr_data : [];
                $ocrData['dokumen_pendukung'] = $existingPendukung;
                $validated['ocr_data'] = $ocrData;
            }
        }

        if ($request->filled('ocr_data')) {
            $decoded = json_decode($request->input('ocr_data'), true);
            if (is_array($decoded)) {
                $mergedOcr = is_array($validated['ocr_data'] ?? $pengajuan->ocr_data) ? ($validated['ocr_data'] ?? $pengajuan->ocr_data) : [];
                $validated['ocr_data'] = array_merge($mergedOcr, $decoded);
            }
        }

        $validated['status'] = 'menunggu_verifikasi';
        $validated['catatan'] = 'Pemohon telah memperbarui dan mengirimkan ulang perbaikan berkas.';

        $pengajuan->update($validated);

        try {
            $xaiAnalysis = XAIService::analyze($pengajuan);
            $pengajuan->update([
                'xai_data' => $xaiAnalysis,
                'ocr_data' => $pengajuan->ocr_data,
            ]);
        } catch (\Throwable $e) {
            Log::warning('xAI re-analysis error: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success', 'Perbaikan berkas Anda telah berhasil dikirimkan kembali ke Verifikator!');
    }
}
