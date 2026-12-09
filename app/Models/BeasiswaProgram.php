<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BeasiswaProgram extends Model
{
    use HasFactory;

    protected $table = 'beasiswa_programs';

    protected $fillable = [
        'kode',
        'kode_referensi',
        'nama_program',
        'subjudul',
        'kategori_badge',
        'warna',
        'deskripsi',
        'nominal_bantuan',
        'kuota',
        'tanggal_buka',
        'tanggal_tutup',
        'is_active',
        'persyaratan',
        'dokumen_schema',
    ];

    protected $casts = [
        'kuota'          => 'integer',
        'tanggal_buka'   => 'date',
        'tanggal_tutup'  => 'date',
        'is_active'      => 'boolean',
        'persyaratan'    => 'array',
        'dokumen_schema' => 'array',
    ];

    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'beasiswa_program_id');
    }

    /**
     * Hitung slot yang sudah disetujui (ACC oleh Pimpinan).
     */
    public function slotTerpakai(): int
    {
        return Pengajuan::where(function ($q) {
            $q->where('beasiswa_program_id', $this->id)
              ->orWhere(function ($q2) {
                  $q2->whereNull('beasiswa_program_id')
                     ->where('jalur', strtoupper($this->kode));
              });
        })->where('status', 'disetujui')->count();
    }

    /**
     * Sisa kuota tersedia untuk program ini.
     */
    public function sisaSlot(): int
    {
        return max(0, (int) $this->kuota - $this->slotTerpakai());
    }

    /**
     * Cek apakah program sedang dibuka berdasarkan status aktif, rentang tanggal, dan sisa kuota.
     */
    public function isOpen(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->sisaSlot() <= 0) {
            return false;
        }

        $today = Carbon::today();

        if ($this->tanggal_buka && $today->lt($this->tanggal_buka->startOfDay())) {
            return false;
        }

        if ($this->tanggal_tutup && $today->gt($this->tanggal_tutup->endOfDay())) {
            return false;
        }

        return true;
    }

    /**
     * Alasan singkat jika pendaftaran ditutup.
     */
    public function statusPendaftaranLabel(): string
    {
        if (!$this->is_active) {
            return 'Dinonaktifkan Admin';
        }
        if ($this->sisaSlot() <= 0) {
            return 'Kuota Penuh';
        }
        $today = Carbon::today();
        if ($this->tanggal_buka && $today->lt($this->tanggal_buka->startOfDay())) {
            return 'Belum Dibuka (' . $this->tanggal_buka->format('d M Y') . ')';
        }
        if ($this->tanggal_tutup && $today->gt($this->tanggal_tutup->endOfDay())) {
            return 'Pendaftaran Ditutup';
        }

        return 'Dibuka';
    }

    /**
     * Mengembalikan skema dokumen terkelompok ['biodata' => [...], 'berkas' => [...]].
     */
    public function getDocumentSchemaGroups(): array
    {
        $docs = is_array($this->dokumen_schema) && !empty($this->dokumen_schema)
            ? $this->dokumen_schema
            : self::defaultDocumentSchemaFor(strtolower($this->kode));

        $grouped = ['biodata' => [], 'berkas' => []];
        foreach ($docs as $doc) {
            $bagian = ($doc['bagian'] ?? 'berkas') === 'biodata' ? 'biodata' : 'berkas';
            $grouped[$bagian][] = $doc;
        }

        return $grouped;
    }

    /**
     * Pastikan 3 program beasiswa resmi selalu tersedia di database (idempoten).
     */
    public static function ensureDefaults(): void
    {
        if (static::count() > 0) {
            return;
        }

        foreach (self::defaultProgramsData() as $program) {
            static::updateOrCreate(['kode' => $program['kode']], $program);
        }
    }

    /**
     * Definisi default dokumen per jalur (mendukung JPG/PNG & PDF agar OCR + audit berjalan optimal).
     */
    public static function defaultDocumentSchemaFor(string $jalurKey): array
    {
        $commonBiodata = [
            [
                'name'         => 'file_pasfoto',
                'bagian'       => 'biodata',
                'ocr_type'     => 'none',
                'label'        => 'Pasfoto Formal Terbaru',
                'desc'         => 'Pasfoto formal berwarna terbaru dengan latar belakang rapi.',
                'required'     => true,
                'mimes'        => 'jpg,jpeg,png',
                'accept'       => '.jpg,.jpeg,.png',
                'format_label' => 'JPG/PNG',
                'max_kb'       => 2048,
                'max_mb'       => 2,
            ],
            [
                'name'         => 'file_kk',
                'bagian'       => 'biodata',
                'ocr_type'     => 'kk',
                'label'        => 'Kartu Keluarga (KK) Kota Batam',
                'desc'         => 'Scan Kartu Keluarga (KK) asli yang terbaca jelas untuk validasi anggota keluarga & domisili.',
                'required'     => true,
                'mimes'        => 'pdf,jpg,jpeg,png',
                'accept'       => '.pdf,.jpg,.jpeg,.png',
                'format_label' => 'PDF/JPG/PNG',
                'max_kb'       => 4096,
                'max_mb'       => 4,
            ],
        ];

        return match (strtolower($jalurKey)) {
            'snbp' => array_merge($commonBiodata, [
                [
                    'name'          => 'file_raport',
                    'bagian'        => 'berkas',
                    'column'        => 'file_raport',
                    'academic_type' => 'raport',
                    'ocr_type'      => 'raport',
                    'label'         => 'Rapor SMA/SMK/MA Semester 1–5 Legalisir',
                    'desc'          => 'Scan rapor SMA/SMK/MA semester 1–5 yang dilegalisir sekolah.',
                    'required'      => true,
                    'mimes'         => 'pdf,jpg,jpeg,png',
                    'accept'        => '.pdf,.jpg,.jpeg,.png',
                    'format_label'  => 'PDF/JPG/PNG',
                    'max_kb'        => 5120,
                    'max_mb'        => 5,
                ],
                [
                    'name'         => 'file_bukti_kelulusan_snbp',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'kelulusan',
                    'label'        => 'Bukti Pengumuman Kelulusan SNBP PTN',
                    'desc'         => 'Dokumen atau tangkapan layar resmi bukti dinyatakan lulus jalur SNBP.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_registrasi_ulang',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'kampus',
                    'label'        => 'Bukti Registrasi Ulang / Surat Aktif Kuliah PTN',
                    'desc'         => 'Bukti daftar ulang PTN atau surat keterangan aktif kuliah resmi dari kampus.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_sertifikat_prestasi',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'prestasi',
                    'label'        => 'Sertifikat Prestasi Akademik / Non-Akademik',
                    'desc'         => 'Piagam atau sertifikat penghargaan prestasi (opsional jika ada).',
                    'required'     => false,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 5120,
                    'max_mb'       => 5,
                ],
                [
                    'name'         => 'file_surat_pernyataan',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'pernyataan',
                    'label'        => 'Surat Pernyataan Tidak Menerima Beasiswa Lain',
                    'desc'         => 'Surat pernyataan bermeterai bahwa tidak sedang menerima beasiswa instansi lain.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
            ]),
            'snbt' => array_merge($commonBiodata, [
                [
                    'name'         => 'file_sktm_dtks',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'sktm',
                    'label'        => 'SKTM Kelurahan / Bukti DTKS / Slip Gaji Orang Tua',
                    'desc'         => 'Syarat wajib Beasiswa Tidak Mampu: Surat Keterangan Tidak Mampu (SKTM) resmi atau bukti terdaftar DTKS / penghasilan orang tua.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 4096,
                    'max_mb'       => 4,
                ],
                [
                    'name'         => 'file_kartu_peserta_utbk',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'utbk_kartu',
                    'label'        => 'Kartu Peserta UTBK-SNBT',
                    'desc'         => 'Kartu tanda peserta resmi ujian UTBK-SNBT.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'          => 'file_utbk',
                    'bagian'        => 'berkas',
                    'column'        => 'file_utbk',
                    'academic_type' => 'utbk',
                    'ocr_type'      => 'utbk',
                    'label'         => 'Sertifikat Hasil Skor UTBK-SNBT',
                    'desc'          => 'Sertifikat resmi hasil skor UTBK-SNBT yang diterbitkan panitia SNPMB.',
                    'required'      => true,
                    'mimes'         => 'pdf,jpg,jpeg,png',
                    'accept'        => '.pdf,.jpg,.jpeg,.png',
                    'format_label'  => 'PDF/JPG/PNG',
                    'max_kb'        => 3072,
                    'max_mb'        => 3,
                ],
                [
                    'name'         => 'file_bukti_kelulusan_snbt',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'kelulusan',
                    'label'        => 'Bukti Kelulusan SNBT & Registrasi Ulang PTN',
                    'desc'         => 'Bukti pengumuman lulus jalur SNBT beserta bukti registrasi ulang di PTN.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_ijazah_skl',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'ijazah',
                    'label'        => 'Ijazah atau Surat Keterangan Lulus (SKL)',
                    'desc'         => 'Scan Ijazah SMA/SMK/MA atau SKL yang sah dari sekolah asal Batam.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_surat_pernyataan',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'pernyataan',
                    'label'        => 'Surat Pernyataan Tidak Menerima Beasiswa Lain',
                    'desc'         => 'Surat pernyataan bermeterai tidak sedang menerima beasiswa instansi lain.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
            ]),
            'hinterland' => array_merge($commonBiodata, [
                [
                    'name'         => 'file_surat_domisili',
                    'bagian'       => 'biodata',
                    'ocr_type'     => 'domisili',
                    'label'        => 'Surat Keterangan Domisili Kelurahan/Desa Wilayah Hinterland',
                    'desc'         => 'Surat keterangan domisili resmi dari Kelurahan/Kecamatan pulau penyangga (Belakang Padang, Bulang, atau Galang).',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_ijazah_skl_hinterland',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'ijazah',
                    'label'        => 'Ijazah / SKL atau Keterangan Asal Sekolah Wilayah Hinterland',
                    'desc'         => 'Scan Ijazah, SKL, atau surat keterangan asal sekolah di wilayah hinterland Batam.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'          => 'file_raport',
                    'bagian'        => 'berkas',
                    'column'        => 'file_raport',
                    'academic_type' => 'raport',
                    'ocr_type'      => 'raport',
                    'label'         => 'Rapor / Transkrip Nilai Terakhir',
                    'desc'          => 'Scan rapor semester akhir atau transkrip nilai terakhir yang dilegalisir.',
                    'required'      => true,
                    'mimes'         => 'pdf,jpg,jpeg,png',
                    'accept'        => '.pdf,.jpg,.jpeg,.png',
                    'format_label'  => 'PDF/JPG/PNG',
                    'max_kb'        => 5120,
                    'max_mb'        => 5,
                ],
                [
                    'name'         => 'file_bukti_kuliah',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'kampus',
                    'label'        => 'Bukti Diterima Kampus Mitra (Polibatam / ITS / UMRAH) atau KTM',
                    'desc'         => 'Surat penerimaan mahasiswa (LoA), bukti lulus seleksi kerja sama kampus mitra Pemko Batam, atau KTM aktif.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
                [
                    'name'         => 'file_surat_pernyataan_hinterland',
                    'bagian'       => 'berkas',
                    'ocr_type'     => 'pernyataan',
                    'label'        => 'Surat Pernyataan Keaslian Dokumen & Tidak Menerima Beasiswa Lain',
                    'desc'         => 'Surat pernyataan resmi keaslian dokumen dan tidak sedang menerima beasiswa lain.',
                    'required'     => true,
                    'mimes'        => 'pdf,jpg,jpeg,png',
                    'accept'       => '.pdf,.jpg,.jpeg,.png',
                    'format_label' => 'PDF/JPG/PNG',
                    'max_kb'       => 3072,
                    'max_mb'       => 3,
                ],
            ]),
            default => [],
        };
    }

    /**
     * Data default 3 program beasiswa Pemko Batam sesuai Perwako Nomor 5 & 6 Tahun 2026.
     */
    public static function defaultProgramsData(): array
    {
        return [
            [
                'kode'            => 'SNBP',
                'kode_referensi'  => 'BPP-SNBP-01',
                'nama_program'    => 'Beasiswa Berprestasi (Jalur SNBP)',
                'subjudul'        => 'Seleksi Nasional Berdasarkan Prestasi',
                'kategori_badge'  => 'Prestasi Akademik',
                'warna'           => 'green',
                'deskripsi'       => 'Ditujukan bagi lulusan SMA/SMK/MA asal Kota Batam yang lolos seleksi masuk Perguruan Tinggi Negeri melalui jalur Seleksi Nasional Berdasarkan Prestasi (SNBP).',
                'nominal_bantuan' => 'Rp 6.000.000 / semester',
                'kuota'           => 450,
                'tanggal_buka'    => '2026-01-01',
                'tanggal_tutup'   => '2027-12-31',
                'is_active'       => true,
                'persyaratan'     => [
                    'Lulusan SMA/SMK/MA asal Kota Batam yang lolos seleksi SNBP di PTN',
                    'Memiliki e-KTP dan Kartu Keluarga (KK) Kota Batam aktif',
                    'Melampirkan Rapor SMA/SMK Semester 1–5 & bukti kelulusan SNBP resmi',
                    'Tidak sedang menerima bantuan beasiswa dari instansi/sumber lain',
                ],
                'dokumen_schema'  => self::defaultDocumentSchemaFor('snbp'),
            ],
            [
                'kode'            => 'SNBT',
                'kode_referensi'  => 'BTM-SNBT-02',
                'nama_program'    => 'Beasiswa Tidak Mampu (Jalur SNBT)',
                'subjudul'        => 'Keluarga Kurang Mampu Lolos Jalur Tes SNBT',
                'kategori_badge'  => 'Afirmasi Ekonomi',
                'warna'           => 'blue',
                'deskripsi'       => 'Dikhususkan bagi pelajar asal Kota Batam dari keluarga kurang mampu yang lolos seleksi masuk Perguruan Tinggi Negeri melalui jalur Seleksi Nasional Berdasarkan Tes (SNBT).',
                'nominal_bantuan' => 'Rp 7.000.000 / semester',
                'kuota'           => 500,
                'tanggal_buka'    => '2026-01-01',
                'tanggal_tutup'   => '2027-12-31',
                'is_active'       => true,
                'persyaratan'     => [
                    'Pelajar asal Batam dari keluarga kurang mampu (wajib SKTM / DTKS / Slip Gaji)',
                    'Lolos seleksi masuk PTN melalui jalur UTBK-SNBT resmi',
                    'Memiliki e-KTP dan Kartu Keluarga (KK) Kota Batam aktif',
                    'Melampirkan Kartu Peserta, Sertifikat Skor UTBK-SNBT, & bukti registrasi PTN',
                ],
                'dokumen_schema'  => self::defaultDocumentSchemaFor('snbt'),
            ],
            [
                'kode'            => 'HINTERLAND',
                'kode_referensi'  => 'HTL-KMS-03',
                'nama_program'    => 'Beasiswa Hinterland',
                'subjudul'        => 'Kerja Sama Kampus Mitra (Polibatam, ITS, UMRAH)',
                'kategori_badge'  => 'Afirmasi Kepulauan',
                'warna'           => 'amber',
                'deskripsi'       => 'Diperuntukkan bagi putra-putri asal wilayah hinterland (pulau-pulau kecil di Batam: Belakang Padang, Bulang, Galang) melalui kerja sama kampus mitra seperti Politeknik Negeri Batam (Polibatam), ITS, dan UMRAH.',
                'nominal_bantuan' => 'Rp 6.500.000 / semester',
                'kuota'           => 300,
                'tanggal_buka'    => '2026-01-01',
                'tanggal_tutup'   => '2027-12-31',
                'is_active'       => true,
                'persyaratan'     => [
                    'Putra/putri berdomisili tetap di wilayah hinterland (Belakang Padang, Bulang, Galang)',
                    'Diterima pada kampus mitra Pemko Batam (Polibatam, ITS, UMRAH, atau PTN mitra)',
                    'Melampirkan Surat Keterangan Domisili Kelurahan/Desa wilayah hinterland',
                    'Tidak sedang menerima bantuan beasiswa dari instansi lain',
                ],
                'dokumen_schema'  => self::defaultDocumentSchemaFor('hinterland'),
            ],
        ];
    }
}
