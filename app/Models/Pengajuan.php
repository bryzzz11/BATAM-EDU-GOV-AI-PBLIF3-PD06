<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $table = 'pengajuans';

    protected $fillable = [
        'user_id',
        'nomor_registrasi',
        'jalur',
        'nama_lengkap',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'no_hp',
        'email',
        'kecamatan',
        'kelurahan',
        'alamat_lengkap',
        'nama_kampus',
        'program_studi',
        'nim',
        'semester',
        'ipk_nilai',
        'file_ktp',
        'file_raport',
        'file_utbk',
        'dokumen_pendukung',
        'status',
        'catatan',
        'ocr_data',
        'xai_data',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'dokumen_pendukung' => 'array',
        'ocr_data' => 'array',
        'xai_data' => 'array',
        'ipk_nilai' => 'float',
    ];

    /**
     * Mengembalikan daftar dokumen pendukung (kompatibel baik dengan kolom JSON baru maupun fallback ocr_data).
     */
    public function getDokumenPendukungList(): array
    {
        if (is_array($this->dokumen_pendukung) && !empty($this->dokumen_pendukung)) {
            return $this->dokumen_pendukung;
        }

        if (is_array($this->ocr_data) && isset($this->ocr_data['dokumen_pendukung']) && is_array($this->ocr_data['dokumen_pendukung'])) {
            return $this->ocr_data['dokumen_pendukung'];
        }

        return [];
    }

    /**
     * Memeriksa apakah path berkas tertentu dimiliki oleh pengajuan ini.
     */
    public function ownsFilePath(string $path): bool
    {
        if (in_array($path, [$this->file_ktp, $this->file_raport, $this->file_utbk], true)) {
            return true;
        }

        foreach ($this->getDokumenPendukungList() as $doc) {
            if (($doc['path'] ?? null) === $path) {
                return true;
            }
        }

        return false;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
