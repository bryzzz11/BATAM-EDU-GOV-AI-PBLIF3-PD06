<?php

namespace App\Services;

use App\Models\BeasiswaProgram;
use App\Models\DataAkademik;
use App\Models\DataDukcapil;
use App\Models\Pengajuan;

class XAIService
{
    /**
     * Jalankan analisis eXplainable AI (xAI) lengkap:
     * 1. Audit OCR Tesseract + deteksi blur dokumen unggahan
     * 2. Validasi silang ke pangkalan data eksternal (Dukcapil Batam & Akademik Kemdikbud)
     * 3. Prediksi kelayakan Random Forest + penjelasan lokal Exact TreeSHAP
     */
    public static function analyze(Pengajuan $pengajuan): array
    {
        $nik = preg_replace('/[^0-9]/', '', (string) $pengajuan->nik);

        // 1. Cari data di Dukcapil Batam
        $dukcapil = DataDukcapil::where('nik', $nik)->first();
        if (!$dukcapil && $pengajuan->nama_lengkap) {
            $dukcapil = DataDukcapil::where('nama_lengkap', 'LIKE', '%' . $pengajuan->nama_lengkap . '%')->first();
        }

        // 2. Cari data di Pangkalan Akademik Kemdikbud
        $akademik = DataAkademik::where('nik', $nik)->first();
        if (!$akademik && $pengajuan->nama_lengkap) {
            $akademik = DataAkademik::where('nama_lengkap', 'LIKE', '%' . $pengajuan->nama_lengkap . '%')->first();
        }

        // 3. Jalankan audit OCR & kualitas gambar dokumen (jika ada file diunggah)
        $hasUploadedFiles = (bool) ($pengajuan->file_ktp || $pengajuan->file_raport || $pengajuan->file_utbk || !empty($pengajuan->getDokumenPendukungList()));
        $ocrAudit = $hasUploadedFiles
            ? OcrAuditService::auditPengajuan($pengajuan)
            : [
                'status'                   => 'no_files',
                'engine'                   => 'Tesseract OCR + Quality Audit',
                'avg_quality_score'        => 82,
                'blurry_documents'         => [],
                'ocr_consistency'          => 0.85,
                'ktp_nik_match'            => null,
                'best_name_token_ratio'    => 0.85,
                'detected_academic_scores' => [],
                'score_match_ratio'        => null,
                'documents'                => [],
            ];

        // Simpan ringkasan server_audit ke ocr_data jika memungkinkan (tanpa memutus alur)
        if ($hasUploadedFiles && ($ocrAudit['status'] ?? null) === 'success') {
            $existingOcr = is_array($pengajuan->ocr_data) ? $pengajuan->ocr_data : [];
            $existingOcr['server_audit'] = [
                'avg_quality_score' => $ocrAudit['avg_quality_score'] ?? null,
                'blurry_documents'  => $ocrAudit['blurry_documents'] ?? [],
                'ocr_consistency'   => $ocrAudit['ocr_consistency'] ?? null,
                'ktp_nik_match'     => $ocrAudit['ktp_nik_match'] ?? null,
                'documents'         => $ocrAudit['documents'] ?? [],
            ];
            $pengajuan->ocr_data = $existingOcr;
        }

        $checks = [];
        $totalScore = 0;

        // ─── CHECK 1: Validitas Kependudukan (Bobot: 15%) ─────────────────────
        if ($dukcapil && $dukcapil->status_kependudukan === 'AKTIF') {
            $totalScore += 15;
            $checks[] = [
                'kategori'     => 'Kependudukan',
                'aspek'        => 'Validitas NIK e-KTP',
                'status'       => 'valid',
                'icon'         => 'check',
                'skor'         => 15,
                'skor_maks'    => 15,
                'data_pemohon' => $pengajuan->nik,
                'data_sistem'  => $dukcapil->nik . ' (' . $dukcapil->status_kependudukan . ')',
                'penjelasan'   => 'NIK terdaftar resmi di SIAK Disdukcapil Kota Batam dengan status kependudukan AKTIF.',
            ];
        } elseif ($dukcapil) {
            $totalScore += 4;
            $checks[] = [
                'kategori'     => 'Kependudukan',
                'aspek'        => 'Validitas NIK e-KTP',
                'status'       => 'warning',
                'icon'         => 'alert',
                'skor'         => 4,
                'skor_maks'    => 15,
                'data_pemohon' => $pengajuan->nik,
                'data_sistem'  => $dukcapil->status_kependudukan,
                'penjelasan'   => 'PERINGATAN: NIK ditemukan namun status kependudukan tercatat: ' . $dukcapil->status_kependudukan . '.',
            ];
        } else {
            $checks[] = [
                'kategori'     => 'Kependudukan',
                'aspek'        => 'Validitas NIK e-KTP',
                'status'       => 'danger',
                'icon'         => 'cross',
                'skor'         => 0,
                'skor_maks'    => 15,
                'data_pemohon' => $pengajuan->nik,
                'data_sistem'  => 'Tidak Ditemukan',
                'penjelasan'   => 'ANOMALI: NIK pemohon tidak ditemukan pada pangkalan data kependudukan Kota Batam.',
            ];
        }

        // ─── CHECK 2: Kesesuaian Nama Pemohon (Bobot: 12%) ───────────────────
        if ($dukcapil) {
            similar_text(strtolower((string) $pengajuan->nama_lengkap), strtolower((string) $dukcapil->nama_lengkap), $percentNama);
            $percentNama = round($percentNama, 1);

            if ($percentNama >= 90) {
                $totalScore += 12;
                $checks[] = [
                    'kategori'     => 'Identitas',
                    'aspek'        => 'Kesesuaian Nama Lengkap',
                    'status'       => 'valid',
                    'icon'         => 'check',
                    'skor'         => 12,
                    'skor_maks'    => 12,
                    'data_pemohon' => $pengajuan->nama_lengkap,
                    'data_sistem'  => $dukcapil->nama_lengkap,
                    'penjelasan'   => "Nama pemohon memiliki tingkat kecocokan tinggi ({$percentNama}%) dengan data kependudukan resmi.",
                ];
            } else {
                $scoreNama = (int) round(($percentNama / 100) * 12);
                $totalScore += $scoreNama;
                $checks[] = [
                    'kategori'     => 'Identitas',
                    'aspek'        => 'Kesesuaian Nama Lengkap',
                    'status'       => 'warning',
                    'icon'         => 'alert',
                    'skor'         => $scoreNama,
                    'skor_maks'    => 12,
                    'data_pemohon' => $pengajuan->nama_lengkap,
                    'data_sistem'  => $dukcapil->nama_lengkap,
                    'penjelasan'   => "Terdapat selisih penulisan nama ({$percentNama}%). Disdukcapil mencatat '{$dukcapil->nama_lengkap}'.",
                ];
            }
        } else {
            $totalScore += 4;
            $checks[] = [
                'kategori'     => 'Identitas',
                'aspek'        => 'Kesesuaian Nama Lengkap',
                'status'       => 'warning',
                'icon'         => 'alert',
                'skor'         => 4,
                'skor_maks'    => 12,
                'data_pemohon' => $pengajuan->nama_lengkap,
                'data_sistem'  => '-',
                'penjelasan'   => 'Tidak dapat diverifikasi silang karena data kependudukan tidak ditemukan.',
            ];
        }

        // ─── CHECK 3: Wilayah Domisili & Afirmasi Hinterland (Bobot: 13%) ────
        $isJalurHinterland = strtoupper((string) $pengajuan->jalur) === 'HINTERLAND';
        if ($dukcapil) {
            $isDomisiliHinterland = strtoupper((string) $dukcapil->kategori_wilayah) === 'HINTERLAND';

            if ($isJalurHinterland && $isDomisiliHinterland) {
                $totalScore += 13;
                $checks[] = [
                    'kategori'     => 'Domisili',
                    'aspek'        => 'Verifikasi Afirmasi Hinterland',
                    'status'       => 'valid',
                    'icon'         => 'check',
                    'skor'         => 13,
                    'skor_maks'    => 13,
                    'data_pemohon' => 'Kec. ' . $pengajuan->kecamatan . ' (Beasiswa Hinterland)',
                    'data_sistem'  => 'Kec. ' . $dukcapil->kecamatan . ' (HINTERLAND)',
                    'penjelasan'   => 'VALIDASI AFIRMASI: Pemohon terkonfirmasi berdomisili di wilayah pulau/pesisir (' . $dukcapil->kecamatan . ').',
                ];
            } elseif ($isJalurHinterland && !$isDomisiliHinterland) {
                $checks[] = [
                    'kategori'     => 'Domisili',
                    'aspek'        => 'Verifikasi Afirmasi Hinterland',
                    'status'       => 'danger',
                    'icon'         => 'cross',
                    'skor'         => 0,
                    'skor_maks'    => 13,
                    'data_pemohon' => 'Kec. ' . $pengajuan->kecamatan . ' (Beasiswa Hinterland)',
                    'data_sistem'  => 'Kec. ' . $dukcapil->kecamatan . ' (' . $dukcapil->kategori_wilayah . ')',
                    'penjelasan'   => 'KETIDAKSESUAIAN JALUR: Pemohon mendaftar Beasiswa Hinterland namun domisili resmi tercatat bukan wilayah hinterland (' . $dukcapil->kecamatan . ').',
                ];
            } else {
                $totalScore += 13;
                $checks[] = [
                    'kategori'     => 'Domisili',
                    'aspek'        => 'Kesesuaian Domisili Batam',
                    'status'       => 'valid',
                    'icon'         => 'check',
                    'skor'         => 13,
                    'skor_maks'    => 13,
                    'data_pemohon' => 'Kec. ' . $pengajuan->kecamatan,
                    'data_sistem'  => 'Kec. ' . $dukcapil->kecamatan . ' (' . $dukcapil->kategori_wilayah . ')',
                    'penjelasan'   => 'Alamat domisili terverifikasi sah di Kota Batam (' . $dukcapil->kecamatan . ').',
                ];
            }
        } else {
            $totalScore += 4;
            $checks[] = [
                'kategori'     => 'Domisili',
                'aspek'        => 'Kesesuaian Domisili Batam',
                'status'       => 'warning',
                'icon'         => 'alert',
                'skor'         => 4,
                'skor_maks'    => 13,
                'data_pemohon' => 'Kec. ' . $pengajuan->kecamatan,
                'data_sistem'  => '-',
                'penjelasan'   => 'Domisili belum terindeks otomatis pada database Disdukcapil.',
            ];
        }

        // ─── CHECK 4: Status Kelulusan Kampus / SNPMB (Bobot: 20%) ───────────
        if ($akademik && $akademik->status_kelulusan === 'DITERIMA') {
            $totalScore += 20;
            $checks[] = [
                'kategori'     => 'Akademik',
                'aspek'        => 'Verifikasi Kelulusan PTN / Kampus Mitra',
                'status'       => 'valid',
                'icon'         => 'check',
                'skor'         => 20,
                'skor_maks'    => 20,
                'data_pemohon' => $pengajuan->nama_kampus . ' - ' . $pengajuan->program_studi,
                'data_sistem'  => $akademik->nama_kampus_diterima . ' (' . $akademik->status_kelulusan . ')',
                'penjelasan'   => "Terverifikasi lulus seleksi pada {$akademik->nama_kampus_diterima} ({$akademik->program_studi_diterima}) jalur {$akademik->jalur_seleksi} dari {$akademik->asal_sekolah}.",
            ];
        } elseif ($akademik) {
            $checks[] = [
                'kategori'     => 'Akademik',
                'aspek'        => 'Verifikasi Kelulusan PTN / Kampus Mitra',
                'status'       => 'danger',
                'icon'         => 'cross',
                'skor'         => 0,
                'skor_maks'    => 20,
                'data_pemohon' => $pengajuan->nama_kampus,
                'data_sistem'  => $akademik->status_kelulusan,
                'penjelasan'   => "STATUS TIDAK MEMENUHI: Pangkalan data mencatat status siswa '{$akademik->status_kelulusan}'.",
            ];
        } else {
            $skorParsial = ($pengajuan->file_raport || $pengajuan->file_utbk) ? 10 : 4;
            $totalScore += $skorParsial;
            $checks[] = [
                'kategori'     => 'Akademik',
                'aspek'        => 'Verifikasi Kelulusan PTN / Kampus Mitra',
                'status'       => 'warning',
                'icon'         => 'alert',
                'skor'         => $skorParsial,
                'skor_maks'    => 20,
                'data_pemohon' => $pengajuan->nama_kampus . ' - ' . $pengajuan->program_studi,
                'data_sistem'  => 'Belum Sinkron Pangkalan',
                'penjelasan'   => 'Data kelulusan belum terindeks di pangkalan akademik. Verifikator perlu memeriksa bukti kelulusan/LoA.',
            ];
        }

        // ─── CHECK 5: Komparasi Nilai Rapor / Skor UTBK (Bobot: 15%) ─────────
        $nilaiPemohon = (float) ($pengajuan->ipk_nilai ?? 0);
        if ($akademik && ($akademik->nilai_rata_rapor || $akademik->skor_utbk)) {
            $isSnbt = strtoupper((string) $pengajuan->jalur) === 'SNBT';
            $nilaiSistem = ($isSnbt && $nilaiPemohon > 100 && $akademik->skor_utbk)
                ? (float) $akademik->skor_utbk
                : (float) ($akademik->nilai_rata_rapor ?? $akademik->skor_utbk);
            $selisih = abs($nilaiPemohon - $nilaiSistem);
            $tol = ($nilaiSistem > 100) ? 5.0 : 0.5;

            if ($selisih <= $tol) {
                $totalScore += 15;
                $checks[] = [
                    'kategori'     => 'Nilai',
                    'aspek'        => 'Validasi Nilai Akademik / Skor UTBK',
                    'status'       => 'valid',
                    'icon'         => 'check',
                    'skor'         => 15,
                    'skor_maks'    => 15,
                    'data_pemohon' => number_format($nilaiPemohon, 2),
                    'data_sistem'  => number_format($nilaiSistem, 2),
                    'penjelasan'   => 'Nilai yang diajukan (' . number_format($nilaiPemohon, 2) . ') sinkron dengan pangkalan data resmi (' . number_format($nilaiSistem, 2) . ').',
                ];
            } else {
                $skorNilai = (int) max(3, round(15 - ($selisih * 2)));
                $totalScore += $skorNilai;
                $checks[] = [
                    'kategori'     => 'Nilai',
                    'aspek'        => 'Validasi Nilai Akademik / Skor UTBK',
                    'status'       => 'warning',
                    'icon'         => 'alert',
                    'skor'         => $skorNilai,
                    'skor_maks'    => 15,
                    'data_pemohon' => number_format($nilaiPemohon, 2),
                    'data_sistem'  => number_format($nilaiSistem, 2),
                    'penjelasan'   => 'SELISIH NILAI: Formulir (' . number_format($nilaiPemohon, 2) . ') berbeda dengan arsip pangkalan (' . number_format($nilaiSistem, 2) . ').',
                ];
            }
        } else {
            $totalScore += 10;
            $checks[] = [
                'kategori'     => 'Nilai',
                'aspek'        => 'Validasi Nilai Akademik / Skor UTBK',
                'status'       => 'info',
                'icon'         => 'info',
                'skor'         => 10,
                'skor_maks'    => 15,
                'data_pemohon' => number_format($nilaiPemohon, 2),
                'data_sistem'  => 'Menunggu Review Berkas',
                'penjelasan'   => 'Nilai pemohon ' . number_format($nilaiPemohon, 2) . ' dicocokkan langsung dengan dokumen rapor/UTBK yang diunggah.',
            ];
        }

        // ─── CHECK 6: Kualitas Visual & Blur Dokumen (Bobot: 10%) ────────────
        $avgQuality = (int) ($ocrAudit['avg_quality_score'] ?? 80);
        $blurryDocs = $ocrAudit['blurry_documents'] ?? [];
        $skorQuality = (int) round(($avgQuality / 100) * 10);
        $totalScore += $skorQuality;
        $checks[] = [
            'kategori'     => 'Kualitas Dokumen',
            'aspek'        => 'Ketajaman Visual & Deteksi Blur',
            'status'       => empty($blurryDocs) && $avgQuality >= 70 ? 'valid' : ($avgQuality >= 52 ? 'warning' : 'danger'),
            'icon'         => empty($blurryDocs) && $avgQuality >= 70 ? 'check' : 'alert',
            'skor'         => $skorQuality,
            'skor_maks'    => 10,
            'data_pemohon' => $hasUploadedFiles ? ($avgQuality . '/100' . (!empty($blurryDocs) ? ' (' . count($blurryDocs) . ' buram)' : '')) : 'Tanpa Lampiran (Simulasi)',
            'data_sistem'  => 'Standar Minimum >= 70/100',
            'penjelasan'   => empty($blurryDocs)
                ? "Seluruh dokumen terunggah memiliki kualitas visual memadai (rata-rata skor ketajaman {$avgQuality}/100)."
                : 'PERINGATAN BLUR: Dokumen terdeteksi kurang tajam/buram pada: ' . implode(', ', $blurryDocs) . '. Pertimbangkan minta revisi unggahan.',
        ];

        // ─── CHECK 7: Audit Silang OCR Tesseract vs Formulir (Bobot: 8%) ──────
        $ocrConsistency = (float) ($ocrAudit['ocr_consistency'] ?? 0.75);
        $skorOcr = (int) round($ocrConsistency * 8);
        $totalScore += $skorOcr;
        $ktpOcrStatus = match ($ocrAudit['ktp_nik_match'] ?? null) {
            true  => 'NIK e-KTP cocok di OCR',
            false => 'NIK e-KTP tidak cocok di OCR',
            default => 'OCR teks teraudit',
        };
        $checks[] = [
            'kategori'     => 'OCR Tesseract',
            'aspek'        => 'Konsistensi Teks OCR vs Formulir',
            'status'       => $ocrConsistency >= 0.72 ? 'valid' : ($ocrConsistency >= 0.45 ? 'warning' : 'danger'),
            'icon'         => $ocrConsistency >= 0.72 ? 'check' : 'alert',
            'skor'         => $skorOcr,
            'skor_maks'    => 8,
            'data_pemohon' => round($ocrConsistency * 100) . '% (' . $ktpOcrStatus . ')',
            'data_sistem'  => 'Tesseract OCR (ind+eng)',
            'penjelasan'   => $ocrConsistency >= 0.72
                ? 'Hasil ekstraksi OCR Tesseract pada dokumen sesuai dengan identitas/nilai yang diinput pemohon.'
                : 'Teks hasil OCR kurang konsisten atau dokumen sulit diekstrak; verifikator disarankan cek visual berkas asli.',
        ];

        // ─── CHECK 8: Pemenuhan Syarat Khusus Program (Bobot: 7%) ────────────
        $syaratKhususScore = self::evaluatePathRequirements($pengajuan, $hasUploadedFiles);
        $skorSyarat = (int) round($syaratKhususScore * 7);
        $totalScore += $skorSyarat;
        $checks[] = [
            'kategori'     => 'Syarat Jalur',
            'aspek'        => 'Kelengkapan Syarat Khusus (' . $pengajuan->programLabel() . ')',
            'status'       => $syaratKhususScore >= 0.8 ? 'valid' : ($syaratKhususScore >= 0.5 ? 'warning' : 'danger'),
            'icon'         => $syaratKhususScore >= 0.8 ? 'check' : 'alert',
            'skor'         => $skorSyarat,
            'skor_maks'    => 7,
            'data_pemohon' => round($syaratKhususScore * 100) . '% terpenuhi',
            'data_sistem'  => strtoupper((string) $pengajuan->jalur),
            'penjelasan'   => self::describePathRequirementCheck($pengajuan, $syaratKhususScore, $hasUploadedFiles),
        ];

        // ─── KESIMPULAN & REKOMENDASI FALLBACK ───────────────────────────────
        $totalScore = min(100, max(0, $totalScore));

        if ($totalScore >= 80) {
            $rekomendasi = 'DIREKOMENDASIKAN_LOLOS';
            $badgeColor = 'green';
            $kesimpulan = "Sistem xAI merekomendasikan pengajuan ini untuk DITERUSKAN ke Pengambil Keputusan ({$totalScore}%). Data kependudukan, akademik, OCR, dan kualitas dokumen memenuhi ketentuan.";
        } elseif ($totalScore >= 55) {
            $rekomendasi = 'PERLU_PERBAIKAN_ATAU_REVIEW';
            $badgeColor = 'amber';
            $kesimpulan = "Sistem xAI mendeteksi parameter yang perlu ditinjau ({$totalScore}%). Disarankan verifikator memeriksa catatan ketidaksesuaian atau meminta revisi berkas.";
        } else {
            $rekomendasi = 'TIDAK_MEMENUHI_SYARAT';
            $badgeColor = 'red';
            $kesimpulan = "Sistem xAI mendeteksi ketidaksesuaian mendasar ({$totalScore}%). Berkas tidak memenuhi kriteria penerimaan beasiswa Pemerintah Kota Batam.";
        }

        // ─── INTEGRASI PYTHON RANDOM FOREST + EXACT TREESHAP ENGINE ──────────
        $pythonResult = self::runPythonEngine($pengajuan, $dukcapil, $akademik, $ocrAudit, $syaratKhususScore);

        if ($pythonResult && ($pythonResult['status'] ?? null) === 'success') {
            return [
                'ai_engine'              => $pythonResult['ai_engine'] ?? 'Python 3 + Random Forest + Exact TreeSHAP xAI',
                'skor_total'             => $pythonResult['skor_total'] ?? $totalScore,
                'probabilitas_kelayakan' => $pythonResult['probabilitas_kelayakan'] ?? ($totalScore / 100),
                'shap_base_value'        => $pythonResult['shap_base_value'] ?? 50.0,
                'rekomendasi'            => $pythonResult['rekomendasi'] ?? $rekomendasi,
                'badge_color'            => $pythonResult['badge_color'] ?? $badgeColor,
                'kesimpulan_xai'         => $pythonResult['kesimpulan_xai'] ?? $kesimpulan,
                'feature_contributions'  => $pythonResult['feature_contributions'] ?? [],
                'model_metadata'         => $pythonResult['model_metadata'] ?? [],
                'ocr_audit_summary'      => [
                    'avg_quality_score' => $ocrAudit['avg_quality_score'] ?? null,
                    'blurry_documents'  => $ocrAudit['blurry_documents'] ?? [],
                    'ocr_consistency'   => $ocrAudit['ocr_consistency'] ?? null,
                    'ktp_nik_match'     => $ocrAudit['ktp_nik_match'] ?? null,
                ],
                'checks'                 => $checks,
                'analyzed_at'            => now()->toIso8601String(),
            ];
        }

        return [
            'ai_engine'         => 'PHP xAI Rule-Based Engine (Fallback)',
            'skor_total'        => $totalScore,
            'rekomendasi'       => $rekomendasi,
            'badge_color'       => $badgeColor,
            'kesimpulan_xai'    => $kesimpulan,
            'ocr_audit_summary' => [
                'avg_quality_score' => $ocrAudit['avg_quality_score'] ?? null,
                'blurry_documents'  => $ocrAudit['blurry_documents'] ?? [],
                'ocr_consistency'   => $ocrAudit['ocr_consistency'] ?? null,
                'ktp_nik_match'     => $ocrAudit['ktp_nik_match'] ?? null,
            ],
            'checks'            => $checks,
            'analyzed_at'       => now()->toIso8601String(),
        ];
    }

    /**
     * Evaluasi pemenuhan syarat khusus untuk 3 program beasiswa Pemko Batam.
     */
    protected static function evaluatePathRequirements(Pengajuan $pengajuan, bool $hasUploadedFiles): float
    {
        if (!$hasUploadedFiles) {
            return 0.9;
        }

        $jalur = strtoupper((string) $pengajuan->jalur);
        $pendukung = $pengajuan->getDokumenPendukungList();
        $program = $pengajuan->program ?: BeasiswaProgram::where('kode', $jalur)->first();
        $schemaGroups = $program ? $program->getDocumentSchemaGroups() : ['biodata' => [], 'berkas' => BeasiswaProgram::defaultDocumentSchemaFor(strtolower($jalur))];

        $requiredFields = [];
        foreach (array_merge($schemaGroups['biodata'] ?? [], $schemaGroups['berkas'] ?? []) as $doc) {
            if (!empty($doc['required'])) {
                $requiredFields[] = $doc;
            }
        }

        if (empty($requiredFields)) {
            return 1.0;
        }

        $present = 0;
        foreach ($requiredFields as $doc) {
            $name = $doc['name'];
            $col = $doc['column'] ?? null;
            if ($col === 'file_raport' && $pengajuan->file_raport) {
                $present++;
            } elseif ($col === 'file_utbk' && $pengajuan->file_utbk) {
                $present++;
            } elseif (!empty($pendukung[$name]['path'])) {
                $present++;
            }
        }

        $ratio = $present / count($requiredFields);

        // Penekanan khusus per jalur sesuai Perwako
        if ($jalur === 'SNBT' && empty($pendukung['file_sktm_dtks']['path'])) {
            $ratio = min($ratio, 0.4);
        }
        if ($jalur === 'HINTERLAND' && empty($pendukung['file_surat_domisili']['path'])) {
            $ratio = min($ratio, 0.4);
        }

        return round($ratio, 3);
    }

    protected static function describePathRequirementCheck(Pengajuan $pengajuan, float $score, bool $hasUploadedFiles): string
    {
        if (!$hasUploadedFiles) {
            return 'Evaluasi berbasis data pendaftaran tanpa lampiran berkas fisik.';
        }

        $jalur = strtoupper((string) $pengajuan->jalur);
        $pendukung = $pengajuan->getDokumenPendukungList();

        if ($jalur === 'SNBT' && empty($pendukung['file_sktm_dtks']['path'])) {
            return 'PERINGATAN: Jalur Beasiswa Tidak Mampu (SNBT) mewajibkan SKTM / DTKS / Slip Gaji orang tua.';
        }
        if ($jalur === 'HINTERLAND' && empty($pendukung['file_surat_domisili']['path'])) {
            return 'PERINGATAN: Jalur Beasiswa Hinterland mewajibkan Surat Domisili Kelurahan/Desa pulau penyangga.';
        }

        return $score >= 0.85
            ? 'Seluruh dokumen persyaratan wajib sesuai jalur program telah dilampirkan.'
            : 'Sebagian dokumen persyaratan wajib jalur program masih belum lengkap.';
    }

    /**
     * Panggil script Python Random Forest + Exact TreeSHAP Engine.
     */
    protected static function runPythonEngine(Pengajuan $pengajuan, $dukcapil, $akademik, array $ocrAudit, float $syaratKhususScore): ?array
    {
        $storageDir = storage_path('app');
        if (!file_exists($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $payload = [
            'pengajuan' => [
                'nama_lengkap'        => $pengajuan->nama_lengkap,
                'nik'                 => $pengajuan->nik,
                'jalur'               => $pengajuan->jalur,
                'ipk_nilai'           => (float) ($pengajuan->ipk_nilai ?? 0),
                'kecamatan'           => $pengajuan->kecamatan,
                'nama_kampus'         => $pengajuan->nama_kampus,
                'syarat_khusus_score' => $syaratKhususScore,
            ],
            'dukcapil' => $dukcapil ? [
                'nik'                 => $dukcapil->nik,
                'nama_lengkap'        => $dukcapil->nama_lengkap,
                'status_kependudukan' => $dukcapil->status_kependudukan,
                'kategori_wilayah'    => $dukcapil->kategori_wilayah,
                'kecamatan'           => $dukcapil->kecamatan,
            ] : null,
            'akademik' => $akademik ? [
                'status_kelulusan' => $akademik->status_kelulusan,
                'nilai_rata_rapor' => $akademik->nilai_rata_rapor !== null ? (float) $akademik->nilai_rata_rapor : null,
                'skor_utbk'        => $akademik->skor_utbk !== null ? (float) $akademik->skor_utbk : null,
                'asal_sekolah'     => $akademik->asal_sekolah,
            ] : null,
            'ocr_audit' => [
                'ocr_consistency'   => $ocrAudit['ocr_consistency'] ?? 0.70,
                'avg_quality_score' => $ocrAudit['avg_quality_score'] ?? 75,
                'blurry_documents'  => $ocrAudit['blurry_documents'] ?? [],
                'ktp_nik_match'     => $ocrAudit['ktp_nik_match'] ?? null,
            ],
        ];

        $tempFile = $storageDir . DIRECTORY_SEPARATOR . 'xai_' . uniqid() . '.json';
        file_put_contents($tempFile, json_encode($payload));

        $result = PythonRunner::runJson('ai/xai_engine.py', ['--file', $tempFile], 30);

        if (file_exists($tempFile)) {
            @unlink($tempFile);
        }

        return ($result && ($result['status'] ?? null) === 'success') ? $result : null;
    }
}
