<?php

namespace App\Services;

use App\Models\BeasiswaProgram;
use App\Models\Pengajuan;

class OcrAuditService
{
    /**
     * Resolve absolute path to a stored submission document (storage/app or legacy public/).
     */
    public static function resolvePath(?string $relativePath): ?string
    {
        if (!$relativePath) {
            return null;
        }

        $storageFull = storage_path('app/' . ltrim($relativePath, '/'));
        if (file_exists($storageFull)) {
            return $storageFull;
        }

        $publicFull = public_path(ltrim($relativePath, '/'));
        if (file_exists($publicFull)) {
            return $publicFull;
        }

        return null;
    }

    /**
     * Audit semua dokumen yang diunggah pada pengajuan menggunakan Tesseract + cek ketajaman gambar.
     */
    public static function auditPengajuan(Pengajuan $pengajuan): array
    {
        $documents = [];

        if ($ktpPath = self::resolvePath($pengajuan->file_ktp)) {
            $documents[] = [
                'field'    => 'file_ktp',
                'label'    => 'Scan e-KTP Kota Batam',
                'ocr_type' => 'ktp',
                'path'     => $ktpPath,
            ];
        }

        $program = $pengajuan->program ?: BeasiswaProgram::where('kode', strtoupper((string) $pengajuan->jalur))->first();
        $schemaGroups = $program
            ? $program->getDocumentSchemaGroups()
            : [
                'biodata' => [],
                'berkas'  => BeasiswaProgram::defaultDocumentSchemaFor(strtolower((string) $pengajuan->jalur)),
            ];

        $schemaByName = [];
        foreach (array_merge($schemaGroups['biodata'] ?? [], $schemaGroups['berkas'] ?? []) as $doc) {
            $schemaByName[$doc['name']] = $doc;
        }

        if ($raportPath = self::resolvePath($pengajuan->file_raport)) {
            $meta = $schemaByName['file_raport'] ?? [];
            $documents[] = [
                'field'    => 'file_raport',
                'label'    => $meta['label'] ?? 'Rapor / Transkrip Nilai',
                'ocr_type' => $meta['ocr_type'] ?? 'raport',
                'path'     => $raportPath,
            ];
        }

        if ($utbkPath = self::resolvePath($pengajuan->file_utbk)) {
            $meta = $schemaByName['file_utbk'] ?? [];
            $documents[] = [
                'field'    => 'file_utbk',
                'label'    => $meta['label'] ?? 'Sertifikat Hasil UTBK-SNBT',
                'ocr_type' => $meta['ocr_type'] ?? 'utbk',
                'path'     => $utbkPath,
            ];
        }

        foreach ($pengajuan->getDokumenPendukungList() as $field => $docInfo) {
            $resolved = self::resolvePath($docInfo['path'] ?? null);
            if (!$resolved) {
                continue;
            }
            $meta = $schemaByName[$field] ?? [];
            $documents[] = [
                'field'    => $field,
                'label'    => $docInfo['label'] ?? ($meta['label'] ?? $field),
                'ocr_type' => $meta['ocr_type'] ?? 'none',
                'path'     => $resolved,
            ];
        }

        if (empty($documents)) {
            return [
                'status'                   => 'skipped',
                'engine'                   => 'Tesseract OCR + Quality Audit',
                'avg_quality_score'        => 70,
                'blurry_documents'         => [],
                'ocr_consistency'          => 0.65,
                'ktp_nik_match'            => null,
                'best_name_token_ratio'    => 0.0,
                'detected_academic_scores' => [],
                'score_match_ratio'        => null,
                'documents'                => [],
            ];
        }

        $storageDir = storage_path('app');
        if (!file_exists($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $manifestFile = $storageDir . DIRECTORY_SEPARATOR . 'ocr_manifest_' . uniqid() . '.json';
        file_put_contents($manifestFile, json_encode([
            'applicant' => [
                'nama_lengkap' => $pengajuan->nama_lengkap,
                'nik'          => preg_replace('/[^0-9]/', '', (string) $pengajuan->nik),
                'kecamatan'    => $pengajuan->kecamatan,
                'ipk_nilai'    => $pengajuan->ipk_nilai,
                'jalur'        => $pengajuan->jalur,
            ],
            'documents' => $documents,
        ]));

        $result = PythonRunner::runJson('ai/ocr_engine.py', ['--file', $manifestFile], 60);

        if (file_exists($manifestFile)) {
            @unlink($manifestFile);
        }

        if (is_array($result) && ($result['status'] ?? null) === 'success') {
            return $result;
        }

        return [
            'status'                   => 'fallback',
            'engine'                   => 'OCR Audit Fallback',
            'avg_quality_score'        => 70,
            'blurry_documents'         => [],
            'ocr_consistency'          => 0.65,
            'ktp_nik_match'            => null,
            'best_name_token_ratio'    => 0.0,
            'detected_academic_scores' => [],
            'score_match_ratio'        => null,
            'documents'                => [],
        ];
    }
}
