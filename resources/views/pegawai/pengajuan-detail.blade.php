<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review xAI: {{ $pengajuan->nomor_registrasi }} - BATAM EDU-GOV AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#F8F9FA] text-gray-900 antialiased flex flex-col selection:bg-green-200">

    <x-pegawai-header />

    @php
        $xai = $pengajuan->xai_data ?? [];
        $score = $xai['skor_total'] ?? 0;
        $baseValue = $xai['shap_base_value'] ?? ($xai['model_metadata']['shap_base_value_pct'] ?? null);
        $rekomendasi = $xai['rekomendasi'] ?? 'PERLU_PERBAIKAN_ATAU_REVIEW';
        $checks = $xai['checks'] ?? [];
        $kesimpulan = $xai['kesimpulan_xai'] ?? 'Sistem telah menganalisis kelayakan berkas berdasarkan data eksternal dan OCR.';
        $engine = $xai['ai_engine'] ?? 'Python 3 + Random Forest + Exact TreeSHAP xAI';
        $contributions = $xai['feature_contributions'] ?? [];
        $modelMeta = $xai['model_metadata'] ?? [];
        $ocrServerAudit = $pengajuan->ocr_data['server_audit'] ?? [];
        $ocrDocs = $ocrServerAudit['documents'] ?? [];
        $role = Auth::user()->role;
    @endphp

    <main class="mx-auto max-w-7xl w-full px-6 py-8 flex-1 space-y-6">

        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs font-semibold text-red-800">{{ session('error') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('pegawai.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-gray-600 hover:text-gray-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Daftar Pengajuan</span>
            </a>
            <span class="text-xs font-mono text-gray-500">{{ $pengajuan->nomor_registrasi }}</span>
        </div>

        <!-- Top Title Bar -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider
                        @if($pengajuan->jalur === 'SNBP') bg-green-100 text-green-800
                        @elseif($pengajuan->jalur === 'SNBT') bg-blue-100 text-blue-800
                        @else bg-amber-100 text-amber-800 @endif">
                        {{ $pengajuan->programLabel() }}
                    </span>
                    <span class="text-xs text-gray-400 font-mono">{{ $pengajuan->nomor_registrasi }}</span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-black text-gray-900 tracking-tight">{{ $pengajuan->nama_lengkap }}</h1>
                <p class="text-xs text-gray-500">
                    Mendaftar {{ $pengajuan->created_at->format('d F Y - H:i') }} WIB &bull; NIK: <span class="font-mono font-bold text-gray-800">{{ $pengajuan->nik }}</span>
                </p>
            </div>

            <div class="flex flex-col items-start md:items-end gap-2 shrink-0">
                <span class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Status Berkas Saat Ini:</span>
                <span class="px-4 py-2 rounded-2xl text-xs font-extrabold border flex items-center gap-2
                    @if($pengajuan->status === 'disetujui') bg-green-50 text-green-800 border-green-200
                    @elseif($pengajuan->status === 'ditolak') bg-red-50 text-red-800 border-red-200
                    @elseif($pengajuan->status === 'menunggu_keputusan') bg-purple-50 text-purple-800 border-purple-200
                    @elseif($pengajuan->status === 'perlu_perbaikan') bg-amber-50 text-amber-800 border-amber-200
                    @else bg-blue-50 text-blue-800 border-blue-200 @endif">
                    {{ $pengajuan->statusLabel() }}
                </span>
                @if($program)
                    <span class="text-[11px] font-bold text-gray-600">
                        Sisa Slot {{ $program->kode }}: <strong class="{{ $program->sisaSlot() > 0 ? 'text-emerald-700' : 'text-red-600' }}">{{ $program->sisaSlot() }} / {{ $program->kuota }}</strong>
                    </span>
                @endif
            </div>
        </div>

        @if($pengajuan->catatan)
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-1">Catatan Terakhir Petugas:</p>
                <p class="text-xs text-gray-800 font-medium leading-relaxed">{{ $pengajuan->catatan }}</p>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- LEFT COLUMN: Biodata, Dokumen & Audit OCR/Blur -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider border-b border-gray-100 pb-3">Biodata & Akademik Pemohon</h3>
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">Nama Lengkap</span><span class="font-bold text-gray-900 text-right">{{ $pengajuan->nama_lengkap }}</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">NIK e-KTP</span><span class="font-mono font-bold text-gray-900">{{ $pengajuan->nik }}</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">TTL / Gender</span><span class="font-semibold text-gray-900 text-right">{{ $pengajuan->tempat_lahir }}, {{ $pengajuan->tanggal_lahir?->format('d/m/Y') }} ({{ $pengajuan->jenis_kelamin }})</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">Kecamatan / Kel.</span><span class="font-semibold text-gray-900 text-right">{{ $pengajuan->kecamatan }} / {{ $pengajuan->kelurahan }}</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">Alamat</span><span class="font-semibold text-gray-900 text-right max-w-[240px]">{{ $pengajuan->alamat_lengkap }}</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">Perguruan Tinggi</span><span class="font-bold text-emerald-800 text-right">{{ $pengajuan->nama_kampus }}</span></div>
                        <div class="flex justify-between py-1 border-b border-gray-50"><span class="text-gray-500">Prodi / NIM</span><span class="font-semibold text-gray-900 text-right">{{ $pengajuan->program_studi }} ({{ $pengajuan->nim }})</span></div>
                        <div class="flex justify-between py-2 bg-green-50/70 px-3 rounded-xl"><span class="text-emerald-900 font-bold">Nilai / IPK / UTBK</span><span class="font-mono font-black text-emerald-700">{{ $pengajuan->ipk_nilai ? number_format($pengajuan->ipk_nilai, 2) : '-' }}</span></div>
                    </div>
                </div>

                <!-- Lampiran Dokumen + Kualitas Visual -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
                    <div class="border-b border-gray-100 pb-3 flex items-center justify-between">
                        <h3 class="text-sm font-extrabold text-gray-900 uppercase tracking-wider">Dokumen & Audit OCR/Blur</h3>
                        @if(isset($ocrServerAudit['avg_quality_score']))
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full {{ $ocrServerAudit['avg_quality_score'] >= 70 ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                Kualitas: {{ $ocrServerAudit['avg_quality_score'] }}/100
                            </span>
                        @endif
                    </div>

                    @php
                        $docAuditMap = [];
                        foreach ($ocrDocs as $od) {
                            $docAuditMap[$od['field']] = $od;
                        }
                        $filesToDisplay = [];
                        if ($pengajuan->file_ktp) {
                            $filesToDisplay[] = ['field' => 'file_ktp', 'label' => 'Scan e-KTP Kota Batam', 'path' => $pengajuan->file_ktp];
                        }
                        if ($pengajuan->file_raport) {
                            $filesToDisplay[] = ['field' => 'file_raport', 'label' => 'Scan Rapor / Transkrip Nilai', 'path' => $pengajuan->file_raport];
                        }
                        if ($pengajuan->file_utbk) {
                            $filesToDisplay[] = ['field' => 'file_utbk', 'label' => 'Sertifikat Hasil UTBK-SNBT', 'path' => $pengajuan->file_utbk];
                        }
                        foreach ($pengajuan->getDokumenPendukungList() as $fieldKey => $docItem) {
                            if (!empty($docItem['path'])) {
                                $filesToDisplay[] = ['field' => $fieldKey, 'label' => $docItem['label'] ?? $fieldKey, 'path' => $docItem['path']];
                            }
                        }
                    @endphp

                    <div class="space-y-3">
                        @foreach($filesToDisplay as $f)
                            @php
                                $isPdf = str_ends_with(strtolower($f['path']), '.pdf');
                                $audit = $docAuditMap[$f['field']] ?? null;
                            @endphp
                            <div class="p-3 bg-gray-50 rounded-2xl border border-gray-200 space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-gray-800">{{ $f['label'] }}</span>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        @if($audit)
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold
                                                @if(($audit['quality_status'] ?? '') === 'baik') bg-emerald-100 text-emerald-800
                                                @elseif(($audit['quality_status'] ?? '') === 'cukup') bg-amber-100 text-amber-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ strtoupper($audit['quality_status'] ?? 'N/A') }} ({{ $audit['quality_score'] ?? 0 }})
                                            </span>
                                        @endif
                                        <a href="{{ route('file.serve', ['path' => $f['path']]) }}" target="_blank" class="px-2.5 py-1 rounded-lg bg-white border border-gray-300 hover:border-gray-400 text-[11px] font-bold text-gray-700">
                                            Buka ↗
                                        </a>
                                    </div>
                                </div>

                                @if($isPdf)
                                    <div class="rounded-xl border border-gray-200 bg-white px-3 py-2 text-xs text-gray-600 flex items-center justify-between">
                                        <span class="font-semibold">Dokumen PDF terlampir</span>
                                        <span class="text-[10px] font-mono px-2 py-0.5 rounded bg-red-50 text-red-700 border border-red-200">PDF</span>
                                    </div>
                                @else
                                    <div class="rounded-xl overflow-hidden border border-gray-300 bg-black flex items-center justify-center max-h-44">
                                        <img src="{{ route('file.serve', ['path' => $f['path']]) }}" alt="{{ $f['label'] }}" class="max-h-44 object-contain">
                                    </div>
                                @endif

                                @if($audit && !empty($audit['note']))
                                    <p class="text-[11px] text-gray-600">{{ $audit['note'] }}</p>
                                @endif
                                @if($audit && !empty($audit['raw_excerpt']))
                                    <details class="text-[10px] text-gray-500">
                                        <summary class="cursor-pointer font-bold text-emerald-700">Lihat Hasil Ekstraksi OCR Server</summary>
                                        <pre class="mt-1 p-2 bg-white border border-gray-200 rounded-lg whitespace-pre-wrap max-h-28 overflow-y-auto font-mono text-[10px] text-gray-700">{{ $audit['raw_excerpt'] }}</pre>
                                    </details>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN: Explainable AI (Random Forest + SHAP) & Role Action Panel -->
            <div class="lg:col-span-7 space-y-6">
                <div class="bg-gradient-to-br from-slate-950 via-neutral-900 to-black rounded-3xl border border-emerald-500/30 p-6 sm:p-8 text-white shadow-xl space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-neutral-800 pb-5">
                        <div>
                            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-2">
                                <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                <span>{{ $engine }}</span>
                            </div>
                            <h2 class="text-xl font-black text-white">Explainable AI (Random Forest + Exact TreeSHAP)</h2>
                            <p class="text-xs text-gray-400 mt-1">Validasi silang Disdukcapil, Akademik, OCR Tesseract, dan Kualitas Dokumen</p>
                        </div>

                        <div class="flex items-center gap-3 bg-neutral-900/90 border border-neutral-700 p-3.5 rounded-2xl shrink-0">
                            <div class="text-right">
                                <p class="text-[10px] font-bold text-gray-400 uppercase">Skor Kelayakan</p>
                                <p class="text-2xl font-black @if($score >= 80) text-emerald-400 @elseif($score >= 55) text-amber-400 @else text-red-400 @endif font-mono">
                                    {{ $score }}/100
                                </p>
                            </div>
                            <div class="w-12 h-12 rounded-xl flex items-center justify-center font-black text-lg
                                @if($score >= 80) bg-emerald-500/20 text-emerald-400 border border-emerald-500/40
                                @elseif($score >= 55) bg-amber-500/20 text-amber-400 border border-amber-500/40
                                @else bg-red-500/20 text-red-400 border border-red-500/40 @endif">
                                {{ $score >= 80 ? 'A' : ($score >= 55 ? 'B' : 'C') }}
                            </div>
                        </div>
                    </div>

                    <!-- Narasi Alasan AI -->
                    <div class="p-4 rounded-2xl bg-white/[0.04] border border-white/10 space-y-1.5">
                        <span class="text-xs font-black uppercase tracking-wider @if($score >= 80) text-emerald-400 @elseif($score >= 55) text-amber-400 @else text-red-400 @endif">
                            ● Rekomendasi AI: {{ str_replace('_', ' ', $rekomendasi) }}
                        </span>
                        <p class="text-xs text-gray-200 leading-relaxed">{{ $kesimpulan }}</p>
                    </div>

                    <!-- SHAP Local Feature Contributions -->
                    @if(!empty($contributions))
                        <div class="space-y-3">
                            <div class="flex items-center justify-between flex-wrap gap-2">
                                <div>
                                    <p class="text-[11px] font-black uppercase tracking-wider text-emerald-400">Penjelasan Lokal SHAP (Kontribusi Fitur Pemohon Ini)</p>
                                    <p class="text-[10px] text-gray-400">
                                        Baseline Model: {{ $baseValue !== null ? number_format($baseValue, 1) . '%' : '-' }}
                                        &rarr; Skor Akhir: {{ $score }}%
                                        ({{ $modelMeta['explainability_method'] ?? 'Exact TreeSHAP' }})
                                    </p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-2.5 bg-neutral-900/80 border border-neutral-800 p-4 rounded-2xl">
                                @foreach($contributions as $item)
                                    @php
                                        $shapVal = $item['shap_value'] ?? null;
                                        $bobot = $item['bobot_kontribusi'] ?? 0;
                                        $arah = $item['arah'] ?? ($shapVal !== null && $shapVal < 0 ? 'negatif' : 'positif');
                                        $barWidth = $shapVal !== null ? min(100, max(6, abs($shapVal) * 4)) : min(100, max(6, $bobot * 2.5));
                                    @endphp
                                    <div class="space-y-1 pb-2 border-b border-neutral-800/70 last:border-b-0 last:pb-0">
                                        <div class="flex items-center justify-between text-xs gap-2">
                                            <span class="text-gray-200 font-semibold">{{ $item['fitur'] }}</span>
                                            <span class="font-mono text-[11px] font-extrabold shrink-0
                                                @if($arah === 'positif') text-emerald-400
                                                @elseif($arah === 'negatif') text-red-400
                                                @else text-gray-400 @endif">
                                                @if($shapVal !== null)
                                                    {{ $shapVal >= 0 ? '+' : '' }}{{ number_format($shapVal, 2) }}% SHAP
                                                @else
                                                    {{ $bobot }}%
                                                @endif
                                            </span>
                                        </div>
                                        <div class="w-full bg-neutral-800 rounded-full h-1.5 overflow-hidden">
                                            <div class="h-1.5 rounded-full
                                                @if($arah === 'positif') bg-emerald-400
                                                @elseif($arah === 'negatif') bg-red-400
                                                @else bg-gray-500 @endif"
                                                style="width: {{ $barWidth }}%"></div>
                                        </div>
                                        @if(!empty($item['penjelasan_lokal']))
                                            <p class="text-[10px] text-gray-400">{{ $item['penjelasan_lokal'] }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Audit Parameter Eksternal & OCR -->
                    <div class="space-y-3 pt-2">
                        <p class="text-[11px] font-black uppercase tracking-wider text-gray-400">Rincian Audit Silang (Data Pemohon vs Eksternal):</p>
                        @foreach($checks as $chk)
                            <div class="p-3.5 rounded-2xl bg-neutral-900/80 border border-neutral-800 space-y-2">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-lg flex items-center justify-center text-xs font-black shrink-0
                                            @if($chk['status'] === 'valid') bg-emerald-950 text-emerald-400 border border-emerald-800
                                            @elseif($chk['status'] === 'warning') bg-amber-950 text-amber-400 border border-amber-800
                                            @elseif($chk['status'] === 'danger') bg-red-950 text-red-400 border border-red-800
                                            @else bg-blue-950 text-blue-400 border border-blue-800 @endif">
                                            {{ $chk['status'] === 'valid' ? '✓' : ($chk['status'] === 'danger' ? '✕' : '!') }}
                                        </span>
                                        <div>
                                            <span class="text-xs font-bold text-white">{{ $chk['aspek'] }}</span>
                                            <span class="text-[10px] text-gray-400 ml-1 uppercase font-mono">({{ $chk['kategori'] }})</span>
                                        </div>
                                    </div>
                                    <span class="font-mono text-xs font-black {{ $chk['skor'] == $chk['skor_maks'] ? 'text-emerald-400' : 'text-amber-400' }} shrink-0">
                                        {{ $chk['skor'] }}/{{ $chk['skor_maks'] }} pt
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] bg-black/50 p-2.5 rounded-xl border border-neutral-800/80">
                                    <div><span class="text-gray-400">Data Pemohon:</span><p class="font-semibold text-gray-200 truncate">{{ $chk['data_pemohon'] }}</p></div>
                                    <div><span class="text-gray-400">Data Eksternal / Target:</span><p class="font-semibold text-emerald-400 truncate">{{ $chk['data_sistem'] }}</p></div>
                                </div>
                                <p class="text-[11px] text-gray-400">{{ $chk['penjelasan'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- ACTION DECISION PANEL (TERPISAH KETAT PER ROLE) -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm space-y-5">
                    <div class="border-b border-gray-100 pb-3">
                        <h3 class="text-base font-extrabold text-gray-900">
                            @if($role === 'pimpinan')
                                Penetapan Keputusan Pimpinan (ACC / Tolak)
                            @elseif($role === 'verifikator')
                                Keputusan Tindakan Verifikator
                            @else
                                Status Audit & Alur Keputusan (Mode Administrator)
                            @endif
                        </h3>
                    </div>

                    @if($role === 'verifikator')
                        @if(in_array($pengajuan->status, ['menunggu_verifikasi', 'perlu_perbaikan'], true))
                            <div class="space-y-4">
                                <form action="{{ route('pegawai.pengajuan.teruskan', $pengajuan->id) }}" method="POST" onsubmit="return confirm('Teruskan pengajuan ini ke Pengambil Keputusan (Pimpinan)?')">
                                    @csrf
                                    <div class="p-4 bg-green-50/50 rounded-2xl border border-green-200 space-y-3">
                                        <p class="text-green-900 font-extrabold text-xs">Opsi 1: Loloskan Verifikasi & Teruskan ke Pimpinan</p>
                                        <input type="text" name="catatan" placeholder="Catatan rekomendasi verifikator untuk pimpinan (opsional)..." class="w-full bg-white border border-green-300 rounded-xl px-3 py-2 text-xs outline-none focus:ring-2 focus:ring-green-600">
                                        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#166534] hover:bg-green-800 text-white font-extrabold text-xs transition-all">
                                            Loloskan & Teruskan ke Pimpinan &rarr;
                                        </button>
                                    </div>
                                </form>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <form action="{{ route('pegawai.pengajuan.kembalikan', $pengajuan->id) }}" method="POST" class="p-4 bg-amber-50/50 rounded-2xl border border-amber-200 space-y-3">
                                        @csrf
                                        <p class="text-amber-900 font-bold text-xs">Opsi 2: Minta Revisi Pemohon</p>
                                        <textarea name="catatan_perbaikan" rows="3" required placeholder="Alasan revisi (misal: KTP/KK buram, SKTM belum terbaca)..." class="w-full bg-white border border-amber-300 rounded-xl p-2.5 text-xs outline-none"></textarea>
                                        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-bold text-xs">Kembalikan untuk Revisi</button>
                                    </form>

                                    <form action="{{ route('pegawai.pengajuan.tolak', $pengajuan->id) }}" method="POST" class="p-4 bg-red-50/50 rounded-2xl border border-red-200 space-y-3" onsubmit="return confirm('Tolak pengajuan ini secara permanen?')">
                                        @csrf
                                        <p class="text-red-900 font-bold text-xs">Opsi 3: Tolak Pengajuan</p>
                                        <textarea name="alasan_penolakan" rows="3" required placeholder="Alasan penolakan (misal: NIK tidak terdaftar / tidak memenuhi syarat)..." class="w-full bg-white border border-red-300 rounded-xl p-2.5 text-xs outline-none"></textarea>
                                        <button type="submit" class="w-full py-2 px-3 rounded-xl bg-red-600 hover:bg-red-700 text-white font-bold text-xs">Tolak Permohonan</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 text-xs text-gray-600">
                                Pengajuan ini berstatus <strong>{{ $pengajuan->statusLabel() }}</strong> sehingga tidak dapat diubah lagi oleh Verifikator.
                            </div>
                        @endif
                    @elseif($role === 'pimpinan')
                        @if($program)
                            <div class="p-4 rounded-2xl border {{ $program->sisaSlot() > 0 ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-red-50 border-red-200 text-red-900' }} flex items-center justify-between text-xs">
                                <div>
                                    <span class="font-extrabold block">Kuota Tersedia: {{ $program->nama_program }}</span>
                                    <span class="text-[11px]">Terpakai: {{ $program->slotTerpakai() }} &bull; Total Kuota: {{ $program->kuota }}</span>
                                </div>
                                <span class="text-lg font-black font-mono">Sisa {{ $program->sisaSlot() }} Slot</span>
                            </div>
                        @endif

                        @if($pengajuan->status === 'menunggu_keputusan')
                            <form action="{{ route('pegawai.pengajuan.putuskan', $pengajuan->id) }}" method="POST" class="space-y-4" onsubmit="return confirm('Simpan keputusan final ini?')">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <label class="p-4 rounded-2xl border-2 border-green-300 bg-green-50/50 flex items-center gap-3 cursor-pointer {{ ($program && $program->sisaSlot() <= 0) ? 'opacity-50' : '' }}">
                                        <input type="radio" name="keputusan" value="disetujui" @disabled($program && $program->sisaSlot() <= 0) @checked(!$program || $program->sisaSlot() > 0) class="w-4 h-4 text-[#166534]">
                                        <div>
                                            <span class="block text-xs font-black text-green-900">ACC / SETUJUI BEASISWA</span>
                                            <span class="text-[11px] text-green-700">{{ ($program && $program->sisaSlot() <= 0) ? 'Slot kuota penuh' : 'Mengurangi 1 slot tersedia' }}</span>
                                        </div>
                                    </label>

                                    <label class="p-4 rounded-2xl border-2 border-red-300 bg-red-50/50 flex items-center gap-3 cursor-pointer">
                                        <input type="radio" name="keputusan" value="ditolak" @checked($program && $program->sisaSlot() <= 0) class="w-4 h-4 text-red-600">
                                        <div>
                                            <span class="block text-xs font-black text-red-900">TOLAK PENGAJUAN</span>
                                            <span class="text-[11px] text-red-700">Tidak memenuhi kriteria/kuota</span>
                                        </div>
                                    </label>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-1">Catatan Keputusan / Nomor SK (Opsional)</label>
                                    <textarea name="catatan" rows="3" placeholder="Catatan resmi Pengambil Keputusan..." class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-xs outline-none focus:ring-2 focus:ring-[#166534]"></textarea>
                                </div>

                                <button type="submit" class="w-full py-3.5 px-6 rounded-xl bg-gray-900 hover:bg-black text-white font-black text-sm shadow-md transition-all">
                                    Simpan Keputusan Final Pimpinan
                                </button>
                            </form>
                        @else
                            <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200 text-xs text-gray-600">
                                Pengajuan ini saat ini berstatus <strong>{{ $pengajuan->statusLabel() }}</strong>. Keputusan final Pimpinan hanya tersedia untuk berkas yang sudah lolos verifikasi (<em>Menunggu Keputusan Pimpinan</em>).
                            </div>
                        @endif
                    @else
                        <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 text-xs text-purple-900">
                            Anda masuk sebagai <strong>Administrator</strong> (mode pemantauan). Keputusan verifikasi berkas dilakukan oleh <strong>Verifikator</strong> dan penetapan akhir dilakukan oleh <strong>Pengambil Keputusan (Pimpinan)</strong>.
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
        <p>&copy; 2026 Pemerintah Kota Batam &bull; Dinas Pendidikan &bull; BATAM EDU-GOV AI</p>
    </footer>
</body>
</html>
