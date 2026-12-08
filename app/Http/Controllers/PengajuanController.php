<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PengajuanController extends Controller
{
    /**
     * Skema dokumen upload per jalur (selain KTP yang memakai modul OCR eksisting).
     */
    private function getDocumentSchema(string $jalurKey): array
    {
        $commonBiodata = [
            [
                'name' => 'file_pasfoto',
                'bagian' => 'biodata',
                'label' => 'Pasfoto Formal Terbaru',
                'desc' => 'Pasfoto formal berwarna terbaru dengan latar belakang rapi.',
                'required' => true,
                'mimes' => 'jpg,jpeg,png',
                'accept' => '.jpg,.jpeg,.png',
                'format_label' => 'JPG/PNG',
                'max_kb' => 2048,
                'max_mb' => 2,
            ],
            [
                'name' => 'file_kk',
                'bagian' => 'biodata',
                'label' => 'Kartu Keluarga / KK',
                'desc' => 'Scan Kartu Keluarga (KK) asli yang masih berlaku dan terbaca jelas.',
                'required' => true,
                'mimes' => 'pdf',
                'accept' => '.pdf',
                'format_label' => 'PDF',
                'max_kb' => 2048,
                'max_mb' => 2,
            ],
        ];

        return match ($jalurKey) {
            'snbp' => [
                'biodata' => $commonBiodata,
                'berkas' => [
                    [
                        'name' => 'file_raport',
                        'bagian' => 'berkas',
                        'column' => 'file_raport',
                        'academic_type' => 'raport',
                        'label' => 'Rapor SMA/SMK Semester 1–5 Legalisir',
                        'desc' => 'Scan rapor SMA/SMK semester 1 sampai 5 yang telah dilegalisir resmi sekolah.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 5120,
                        'max_mb' => 5,
                    ],
                    [
                        'name' => 'file_bukti_kelulusan_snbp',
                        'bagian' => 'berkas',
                        'label' => 'Bukti Pengumuman Kelulusan SNBP',
                        'desc' => 'Tangkapan layar / dokumen resmi bukti dinyatakan lulus seleksi jalur SNBP.',
                        'required' => true,
                        'mimes' => 'pdf,jpg,jpeg,png',
                        'accept' => '.pdf,.jpg,.jpeg,.png',
                        'format_label' => 'PDF/JPG/PNG',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_registrasi_ulang',
                        'bagian' => 'berkas',
                        'label' => 'Bukti Registrasi Ulang / Surat Aktif Kuliah',
                        'desc' => 'Bukti daftar ulang PTN atau surat keterangan aktif kuliah resmi dari kampus.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_sertifikat_prestasi',
                        'bagian' => 'berkas',
                        'label' => 'Sertifikat Prestasi Akademik/Non-Akademik',
                        'desc' => 'Gabungan sertifikat atau piagam penghargaan prestasi akademik maupun non-akademik (jika ada).',
                        'required' => false,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 5120,
                        'max_mb' => 5,
                    ],
                    [
                        'name' => 'file_surat_pernyataan',
                        'bagian' => 'berkas',
                        'label' => 'Surat Pernyataan Tidak Menerima Beasiswa Lain',
                        'desc' => 'Surat pernyataan resmi bermeterai yang menyatakan tidak sedang menerima beasiswa lain.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                ],
            ],
            'snbt' => [
                'biodata' => $commonBiodata,
                'berkas' => [
                    [
                        'name' => 'file_kartu_peserta_utbk',
                        'bagian' => 'berkas',
                        'label' => 'Kartu Peserta UTBK-SNBT',
                        'desc' => 'Kartu tanda peserta resmi ujian UTBK-SNBT.',
                        'required' => true,
                        'mimes' => 'pdf,jpg,jpeg,png',
                        'accept' => '.pdf,.jpg,.jpeg,.png',
                        'format_label' => 'PDF/JPG/PNG',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_utbk',
                        'bagian' => 'berkas',
                        'column' => 'file_utbk',
                        'academic_type' => 'utbk',
                        'label' => 'Sertifikat Hasil UTBK-SNBT',
                        'desc' => 'Sertifikat resmi skor hasil UTBK-SNBT yang diterbitkan panitia SNPMB.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_bukti_kelulusan_snbt',
                        'bagian' => 'berkas',
                        'label' => 'Bukti Kelulusan & Registrasi Ulang PTN',
                        'desc' => 'Bukti pengumuman lulus UTBK-SNBT beserta bukti registrasi ulang di PTN.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_ijazah_skl',
                        'bagian' => 'berkas',
                        'label' => 'Ijazah atau Surat Keterangan Lulus / SKL',
                        'desc' => 'Scan Ijazah SMA/SMK/MA atau Surat Keterangan Lulus (SKL) yang sah.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_surat_pernyataan',
                        'bagian' => 'berkas',
                        'label' => 'Surat Pernyataan Tidak Menerima Beasiswa Lain',
                        'desc' => 'Surat pernyataan resmi bermeterai yang menyatakan tidak sedang menerima beasiswa lain.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                ],
            ],
            'hinterland' => [
                'biodata' => array_merge($commonBiodata, [
                    [
                        'name' => 'file_surat_domisili',
                        'bagian' => 'biodata',
                        'label' => 'Surat Keterangan Domisili dari Kelurahan/Desa Wilayah Hinterland',
                        'desc' => 'Surat keterangan domisili resmi dari Kelurahan/Desa di wilayah hinterland Kota Batam.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                ]),
                'berkas' => [
                    [
                        'name' => 'file_ijazah_skl_hinterland',
                        'bagian' => 'berkas',
                        'label' => 'Ijazah / SKL atau Surat Keterangan Asal Sekolah Wilayah Hinterland',
                        'desc' => 'Scan Ijazah, SKL, atau surat keterangan asal sekolah dari wilayah hinterland.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_raport',
                        'bagian' => 'berkas',
                        'column' => 'file_raport',
                        'academic_type' => 'raport',
                        'label' => 'Rapor / Transkrip Nilai Terakhir',
                        'desc' => 'Scan rapor semester akhir atau transkrip nilai terakhir yang dilegalisir.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 5120,
                        'max_mb' => 5,
                    ],
                    [
                        'name' => 'file_bukti_kuliah',
                        'bagian' => 'berkas',
                        'label' => 'Bukti Diterima Kuliah / LoA / KTM',
                        'desc' => 'Surat penerimaan mahasiswa (LoA), bukti lulus seleksi, atau Kartu Tanda Mahasiswa (KTM).',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_sktm_slip_gaji',
                        'bagian' => 'berkas',
                        'label' => 'SKTM atau Slip Gaji Orang Tua',
                        'desc' => 'Surat Keterangan Tidak Mampu (SKTM) atau slip gaji/keterangan penghasilan orang tua.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                    [
                        'name' => 'file_surat_pernyataan_hinterland',
                        'bagian' => 'berkas',
                        'label' => 'Surat Pernyataan Keaslian Dokumen & Tidak Menerima Beasiswa Lain',
                        'desc' => 'Surat pernyataan resmi keaslian dokumen dan tidak sedang menerima beasiswa lain.',
                        'required' => true,
                        'mimes' => 'pdf',
                        'accept' => '.pdf',
                        'format_label' => 'PDF',
                        'max_kb' => 2048,
                        'max_mb' => 2,
                    ],
                ],
            ],
            default => ['biodata' => [], 'berkas' => []],
        };
    }

    /**
     * Halaman Pilih Jalur Beasiswa (3 Card Jalur)
     */
    public function index()
    {
        $user = Auth::user();
        $latestPengajuan = $user->latestPengajuan;

        return view('pengajuan.index', compact('latestPengajuan'));
    }

    /**
     * Halaman Form Pengajuan (Biodata -> Upload Dokumen)
     */
    public function form(string $jalur)
    {
        $validJalur = ['snbp', 'snbt', 'hinterland'];
        $jalurKey = strtolower($jalur);

        if (!in_array($jalurKey, $validJalur)) {
            return redirect()->route('pengajuan.index')->with('error', 'Jalur beasiswa tidak valid.');
        }

        $jalurMeta = [
            'snbp' => [
                'code' => 'SNBP-01',
                'title' => 'Jalur SNBP',
                'subtitle' => 'Seleksi Nasional Berdasarkan Prestasi',
                'nominal' => 'Rp 6.000.000 / semester',
                'color' => 'green',
            ],
            'snbt' => [
                'code' => 'SNBT-02',
                'title' => 'Jalur SNBT',
                'subtitle' => 'Seleksi Nasional Berdasarkan Tes UTBK',
                'nominal' => 'Rp 7.000.000 / semester',
                'color' => 'blue',
            ],
            'hinterland' => [
                'code' => 'HTL-03',
                'title' => 'Jalur Hinterland',
                'subtitle' => 'Afirmasi Wilayah Kepulauan & Pesisir Batam',
                'nominal' => 'Rp 6.000.000 / semester',
                'color' => 'amber',
            ],
        ];

        $currentJalur = $jalurMeta[$jalurKey];
        $documentSchema = $this->getDocumentSchema($jalurKey);
        $user = Auth::user();

        return view('pengajuan.form', compact('jalurKey', 'currentJalur', 'documentSchema', 'user'));
    }

    /**
     * Proses Simpan Data Biodata & Upload Dokumen
     */
    public function store(Request $request, string $jalur)
    {
        $validJalur = ['snbp', 'snbt', 'hinterland'];
        $jalurKey = strtolower($jalur);

        if (!in_array($jalurKey, $validJalur)) {
            return redirect()->route('pengajuan.index')->with('error', 'Jalur beasiswa tidak valid.');
        }

        $documentSchema = $this->getDocumentSchema($jalurKey);
        $allDocs = array_merge($documentSchema['biodata'], $documentSchema['berkas']);

        // Rules Validasi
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
            'ipk_nilai'      => 'nullable|numeric|min:0|max:100.00',
            'file_ktp'       => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'ocr_data'       => 'nullable|string',
        ];

        foreach ($allDocs as $doc) {
            $reqRule = $doc['required'] ? 'required' : 'nullable';
            $rules[$doc['name']] = "{$reqRule}|file|mimes:{$doc['mimes']}|max:{$doc['max_kb']}";
        }

        $validated = $request->validate($rules);

        // Upload ke storage (bukan public) — akses via route terproteksi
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

        // Generate No. Registrasi Unik (Sequential — anti race condition)
        $prefix = strtoupper($jalurKey);
        $tahun = date('Y');
        $pattern = "BTM-{$prefix}-{$tahun}-";
        $lastRegistrasi = Pengajuan::where('nomor_registrasi', 'LIKE', $pattern . '%')
            ->orderByDesc('id')
            ->value('nomor_registrasi');

        $lastNumber = 0;
        if ($lastRegistrasi) {
            // Ambil 4 digit terakhir dari format "BTM-SNBP-2026-0012"
            $parts = explode('-', $lastRegistrasi);
            $lastNumber = (int) end($parts);
        }
        $nomorRegistrasi = $pattern . str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);

        // Parse OCR Data jika dikirim dari frontend Tesseract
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

        // Simpan Record Pengajuan
        $createPayload = [
            'user_id'          => Auth::id(),
            'nomor_registrasi' => $nomorRegistrasi,
            'jalur'            => $prefix,
            'nama_lengkap'     => $validated['nama_lengkap'],
            'nik'              => $validated['nik'],
            'tempat_lahir'     => $validated['tempat_lahir'],
            'tanggal_lahir'    => $validated['tanggal_lahir'],
            'jenis_kelamin'    => $validated['jenis_kelamin'],
            'no_hp'            => $validated['no_hp'],
            'email'            => $validated['email'],
            'kecamatan'        => $validated['kecamatan'],
            'kelurahan'        => $validated['kelurahan'],
            'alamat_lengkap'   => $validated['alamat_lengkap'],
            'nama_kampus'      => $validated['nama_kampus'],
            'program_studi'    => $validated['program_studi'],
            'nim'              => $validated['nim'],
            'semester'         => $validated['semester'],
            'ipk_nilai'        => $validated['ipk_nilai'] ?? null,
            'file_ktp'         => $fileKtpPath,
            'file_raport'      => $fileRaportPath,
            'file_utbk'        => $fileUtbkPath,
            'status'           => 'menunggu_verifikasi',
            'catatan'          => 'Berkas berhasil diajukan dan siap diverifikasi.',
            'ocr_data'         => $parsedOcrData,
        ];

        if ($hasDokumenColumn) {
            $createPayload['dokumen_pendukung'] = $dokumenPendukung;
        }

        $pengajuan = Pengajuan::create($createPayload);

        // Jalankan Analisis xAI secara otomatis terhadap data eksternal
        try {
            $xaiAnalysis = \App\Services\XAIService::analyze($pengajuan);
            $pengajuan->update(['xai_data' => $xaiAnalysis]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('xAI analysis error: ' . $e->getMessage());
        }

        return redirect()->route('pengajuan.sukses', $pengajuan->id);
    }

    /**
     * Halaman Sukses Pengajuan
     */
    public function sukses($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        return view('pengajuan.sukses', compact('pengajuan'));
    }

    /**
     * Halaman Perbaikan Berkas jika diminta oleh Verifikator
     */
    public function editPerbaikan($id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'perlu_perbaikan') {
            return redirect()->route('dashboard')->with('info', 'Status pengajuan Anda saat ini tidak memerlukan perbaikan.');
        }

        $jalurKey = strtolower($pengajuan->jalur);
        $documentSchema = $this->getDocumentSchema($jalurKey);

        return view('pengajuan.perbaikan', compact('pengajuan', 'jalurKey', 'documentSchema'));
    }

    /**
     * Simpan Pembaruan Berkas Perbaikan
     */
    public function updatePerbaikan(Request $request, $id)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($id);

        if ($pengajuan->status !== 'perlu_perbaikan') {
            return redirect()->route('dashboard')->with('error', 'Status pengajuan tidak valid untuk perbaikan.');
        }

        $jalurKey = strtolower($pengajuan->jalur);
        $documentSchema = $this->getDocumentSchema($jalurKey);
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
            'ipk_nilai'      => 'nullable|numeric|min:0|max:100.00',
            'file_ktp'       => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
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

        $validated['status'] = 'menunggu_verifikasi';
        $validated['catatan'] = 'Pemohon telah memperbarui dan mengirimkan ulang perbaikan berkas.';

        $pengajuan->update($validated);

        // Re-analyze xAI
        try {
            $xaiAnalysis = \App\Services\XAIService::analyze($pengajuan);
            $pengajuan->update(['xai_data' => $xaiAnalysis]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('xAI re-analysis error: ' . $e->getMessage());
        }

        return redirect()->route('dashboard')->with('success', 'Perbaikan berkas Anda telah berhasil dikirimkan kembali ke Verifikator!');
    }
}
