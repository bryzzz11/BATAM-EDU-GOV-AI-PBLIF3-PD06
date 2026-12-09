<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Pegawai - BATAM EDU-GOV AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F8F9FA] text-gray-900 antialiased flex flex-col selection:bg-green-200">

    <x-pegawai-header />

    <main class="mx-auto max-w-7xl w-full px-6 py-8 flex-1 space-y-8">

        <!-- Flash Notifications -->
        @if (session('success'))
            <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-xs font-semibold text-green-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('warning'))
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs font-semibold text-amber-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs font-semibold text-red-800 flex items-center gap-3 shadow-sm">
                <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <!-- Banner Role Intro -->
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-neutral-900 to-black p-6 sm:p-8 text-white shadow-xl border border-neutral-800">
            <div class="absolute -right-12 -top-12 h-44 w-44 rounded-full bg-emerald-500/10 blur-3xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-white/10 text-emerald-400 border border-white/10">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Random Forest + Exact TreeSHAP &bull; Tesseract OCR Audit
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">
                        @if($role === 'verifikator')
                            Portal Verifikator Berkas & Validasi Silang AI
                        @elseif($role === 'pimpinan')
                            Panel Pengambil Keputusan Penerima Beasiswa
                        @else
                            Pusat Administrasi & Monitoring Beasiswa Pemko Batam
                        @endif
                    </h1>
                    <p class="text-xs text-gray-300 max-w-2xl leading-relaxed">
                        @if($role === 'verifikator')
                            Periksa kelayakan berkas, ketajaman dokumen (anti-blur), hasil OCR, dan alasan SHAP terhadap data eksternal Disdukcapil & Kemdikbud, lalu teruskan ke Pimpinan, minta revisi, atau tolak.
                        @elseif($role === 'pimpinan')
                            Tinjau berkas yang telah lolos verifikasi, lihat skor kelayakan & alasan SHAP, pantau sisa slot kuota per program, dan terbitkan keputusan final ACC atau Tolak.
                        @else
                            Pantau seluruh pengajuan, kelola 3 program beasiswa (kuota, syarat, tanggal), kelola akun pengguna, serta kelola pangkalan data eksternal.
                        @endif
                    </p>
                </div>

                @if($role === 'admin')
                    <div class="flex flex-wrap items-center gap-3 shrink-0">
                        <a href="{{ route('pegawai.beasiswa.index') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-center min-w-[115px] transition-all block">
                            <p class="text-2xl font-black text-emerald-400">{{ $programs->count() }}</p>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Program ↗</p>
                        </a>
                        <a href="{{ route('pegawai.users.index') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-center min-w-[115px] transition-all block">
                            <p class="text-2xl font-black text-purple-400">{{ $stats['users_count'] }}</p>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Akun ↗</p>
                        </a>
                        <a href="{{ route('pegawai.data-eksternal') }}" class="p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-center min-w-[115px] transition-all block">
                            <p class="text-2xl font-black text-blue-400">{{ $stats['dukcapil_count'] + $stats['akademik_count'] }}</p>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Eksternal ↗</p>
                        </a>
                    </div>
                @else
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('pegawai.data-eksternal', ['tab' => 'dukcapil']) }}" class="p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-center min-w-[120px] transition-all block">
                            <p class="text-2xl font-black text-emerald-400">{{ $stats['dukcapil_count'] }}</p>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Data Dukcapil ↗</p>
                        </a>
                        <a href="{{ route('pegawai.data-eksternal', ['tab' => 'akademik']) }}" class="p-4 rounded-2xl bg-white/5 hover:bg-white/10 border border-white/10 text-center min-w-[120px] transition-all block">
                            <p class="text-2xl font-black text-blue-400">{{ $stats['akademik_count'] }}</p>
                            <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider">Data Akademik ↗</p>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Monitoring Sisa Slot / Kuota per Program Beasiswa (Utama untuk Pimpinan & Admin) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($programs as $prog)
                @php
                    $terpakai = $prog->slotTerpakai();
                    $sisa = $prog->sisaSlot();
                    $pct = $prog->kuota > 0 ? min(100, round(($terpakai / $prog->kuota) * 100)) : 0;
                @endphp
                <div class="bg-white rounded-2xl border border-gray-200 p-5 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-black uppercase border
                            @if($prog->warna === 'green') bg-green-50 text-green-800 border-green-200
                            @elseif($prog->warna === 'blue') bg-blue-50 text-blue-800 border-blue-200
                            @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                            {{ $prog->kode }}
                        </span>
                        <span class="text-[11px] font-bold {{ $sisa > 0 ? 'text-emerald-700' : 'text-red-600' }}">
                            Sisa Slot: {{ $sisa }} / {{ $prog->kuota }}
                        </span>
                    </div>
                    <div>
                        <h3 class="text-sm font-extrabold text-gray-900">{{ $prog->nama_program }}</h3>
                        <p class="text-[11px] text-gray-500">{{ $prog->nominal_bantuan }}</p>
                    </div>
                    <div class="space-y-1">
                        <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                            <div class="h-2 rounded-full {{ $sisa > 0 ? 'bg-[#166534]' : 'bg-red-500' }}" style="width: {{ $pct }}%"></div>
                        </div>
                        <div class="flex justify-between text-[10px] text-gray-500 font-medium">
                            <span>ACC Terisi: <strong>{{ $terpakai }}</strong></span>
                            <span>{{ $prog->statusPendaftaranLabel() }}</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Metric Stat Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <a href="{{ route('pegawai.dashboard', ['status' => 'semua']) }}" class="p-5 rounded-2xl bg-white border {{ $statusFilter === 'semua' ? 'border-gray-900 ring-1 ring-gray-900' : 'border-gray-200 hover:border-gray-300' }} shadow-sm transition-all">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wider">Total Masuk</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-gray-900">{{ $stats['total'] }}</span>
                    <span class="text-xs text-gray-400 font-semibold">Semua</span>
                </div>
            </a>

            <a href="{{ route('pegawai.dashboard', ['status' => 'menunggu_verifikasi']) }}" class="p-5 rounded-2xl bg-white border {{ $statusFilter === 'menunggu_verifikasi' ? 'border-blue-600 ring-1 ring-blue-600' : 'border-gray-200 hover:border-blue-300' }} shadow-sm transition-all">
                <p class="text-xs font-bold text-blue-600 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                    Menunggu Verif
                </p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-blue-700">{{ $stats['menunggu_verifikasi'] }}</span>
                    <span class="text-[11px] text-blue-600/80 font-bold">Verifikator</span>
                </div>
            </a>

            <a href="{{ route('pegawai.dashboard', ['status' => 'perlu_perbaikan']) }}" class="p-5 rounded-2xl bg-white border {{ $statusFilter === 'perlu_perbaikan' ? 'border-amber-600 ring-1 ring-amber-600' : 'border-gray-200 hover:border-amber-300' }} shadow-sm transition-all">
                <p class="text-xs font-bold text-amber-600 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    Perlu Revisi
                </p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-amber-700">{{ $stats['perlu_perbaikan'] }}</span>
                    <span class="text-[11px] text-amber-600/80 font-bold">Di Pemohon</span>
                </div>
            </a>

            <a href="{{ route('pegawai.dashboard', ['status' => 'menunggu_keputusan']) }}" class="p-5 rounded-2xl bg-white border {{ $statusFilter === 'menunggu_keputusan' ? 'border-purple-600 ring-1 ring-purple-600' : 'border-gray-200 hover:border-purple-300' }} shadow-sm transition-all">
                <p class="text-xs font-bold text-purple-600 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-purple-500"></span>
                    Siap Diputuskan
                </p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-purple-700">{{ $stats['menunggu_keputusan'] }}</span>
                    <span class="text-[11px] text-purple-600/80 font-bold">Pimpinan</span>
                </div>
            </a>

            <a href="{{ route('pegawai.dashboard', ['status' => 'disetujui']) }}" class="p-5 rounded-2xl bg-white border {{ $statusFilter === 'disetujui' ? 'border-green-700 ring-1 ring-green-700' : 'border-gray-200 hover:border-green-300' }} shadow-sm transition-all col-span-2 lg:col-span-1">
                <p class="text-xs font-bold text-green-700 uppercase tracking-wider flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                    Diterima (ACC)
                </p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-2xl font-black text-green-800">{{ $stats['disetujui'] }}</span>
                    <span class="text-[11px] text-green-700 font-bold">SK Terbit</span>
                </div>
            </a>
        </div>

        <!-- Filter & Search Section -->
        <div class="bg-white rounded-3xl border border-gray-200 p-5 shadow-sm">
            <form action="{{ route('pegawai.dashboard') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
                <div class="sm:col-span-5 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pemohon, NIK, atau no registrasi..." class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-[#166534] outline-none">
                    <svg class="w-4 h-4 text-gray-400 absolute left-3.5 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>

                <div class="sm:col-span-3">
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-[#166534] outline-none">
                        <option value="semua" @selected($statusFilter === 'semua' || !$statusFilter)>-- Semua Status --</option>
                        <option value="menunggu_verifikasi" @selected($statusFilter === 'menunggu_verifikasi')>Menunggu Verifikasi</option>
                        <option value="perlu_perbaikan" @selected($statusFilter === 'perlu_perbaikan')>Perlu Perbaikan</option>
                        <option value="menunggu_keputusan" @selected($statusFilter === 'menunggu_keputusan')>Menunggu Keputusan Pimpinan</option>
                        <option value="disetujui" @selected($statusFilter === 'disetujui')>Disetujui Beasiswa</option>
                        <option value="ditolak" @selected($statusFilter === 'ditolak')>Ditolak</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <select name="jalur" class="w-full px-3 py-2.5 rounded-xl border border-gray-300 text-xs focus:ring-2 focus:ring-[#166534] outline-none">
                        <option value="">-- Semua Program --</option>
                        <option value="snbp" @selected(strtolower((string) request('jalur')) === 'snbp')>Berprestasi (SNBP)</option>
                        <option value="snbt" @selected(strtolower((string) request('jalur')) === 'snbt')>Tidak Mampu (SNBT)</option>
                        <option value="hinterland" @selected(strtolower((string) request('jalur')) === 'hinterland')>Hinterland</option>
                    </select>
                </div>

                <div class="sm:col-span-2 flex items-center gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold transition-colors">
                        Filter
                    </button>
                    <a href="{{ route('pegawai.dashboard', ['status' => 'semua']) }}" class="p-2.5 rounded-xl border border-gray-300 hover:bg-gray-100 text-gray-500 text-xs font-bold transition-colors" title="Reset">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                    </a>
                </div>
            </form>
        </div>

        <!-- Table of Pengajuan -->
        <div class="bg-white rounded-3xl border border-gray-200 overflow-hidden shadow-sm">
            <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-extrabold text-gray-900">Daftar Berkas Pengajuan Beasiswa</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Skor Random Forest + SHAP, audit kualitas dokumen (blur), dan status alur verifikasi</p>
                </div>
                <span class="text-xs font-bold text-gray-400">{{ $pengajuans->total() }} Data Ditemukan</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-50/75 border-b border-gray-200 text-gray-500 font-bold uppercase tracking-wider text-[10px]">
                            <th class="py-3.5 px-6">No. Registrasi</th>
                            <th class="py-3.5 px-6">Calon Penerima</th>
                            <th class="py-3.5 px-4">Program Bantuan</th>
                            <th class="py-3.5 px-4">Kampus & Nilai</th>
                            <th class="py-3.5 px-4">Skor xAI & Kualitas</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 font-medium">
                        @forelse($pengajuans as $p)
                            @php
                                $xai = $p->xai_data ?? [];
                                $score = $xai['skor_total'] ?? 0;
                                $ocrSummary = $xai['ocr_audit_summary'] ?? [];
                                $quality = $ocrSummary['avg_quality_score'] ?? null;
                                $blurryCount = count($ocrSummary['blurry_documents'] ?? []);
                            @endphp
                            <tr class="hover:bg-gray-50/80 transition-colors">
                                <td class="py-4 px-6 font-mono font-bold text-gray-900">
                                    {{ $p->nomor_registrasi }}
                                    <span class="block text-[10px] text-gray-400 font-sans font-normal">{{ $p->created_at->format('d M Y, H:i') }}</span>
                                </td>

                                <td class="py-4 px-6">
                                    <div class="font-extrabold text-gray-900 text-sm">{{ $p->nama_lengkap }}</div>
                                    <div class="text-[11px] text-gray-500 font-mono mt-0.5">NIK: {{ $p->nik }}</div>
                                    <div class="text-[11px] text-gray-500">Kec. {{ $p->kecamatan }}</div>
                                </td>

                                <td class="py-4 px-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold border inline-block
                                        @if($p->jalur === 'SNBP') bg-green-50 text-green-800 border-green-200
                                        @elseif($p->jalur === 'SNBT') bg-blue-50 text-blue-800 border-blue-200
                                        @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                        {{ $p->programLabel() }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 space-y-0.5">
                                    <p class="font-semibold text-gray-800 truncate max-w-[180px]">{{ $p->nama_kampus }}</p>
                                    <p class="text-[11px] text-gray-500 truncate max-w-[180px]">{{ $p->program_studi }}</p>
                                    <p class="text-[11px] font-mono text-emerald-700 font-bold">Nilai: {{ $p->ipk_nilai ? number_format($p->ipk_nilai, 2) : '-' }}</p>
                                </td>

                                <td class="py-4 px-4">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center gap-2">
                                            <div class="w-16 bg-gray-200 rounded-full h-2 overflow-hidden">
                                                <div class="h-2 rounded-full @if($score >= 80) bg-emerald-500 @elseif($score >= 55) bg-amber-500 @else bg-red-500 @endif" style="width: {{ $score }}%"></div>
                                            </div>
                                            <span class="font-mono font-extrabold text-xs @if($score >= 80) text-emerald-700 @elseif($score >= 55) text-amber-700 @else text-red-700 @endif">
                                                {{ $score }}%
                                            </span>
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1">
                                            <span class="inline-block text-[9px] font-extrabold uppercase px-2 py-0.5 rounded-full
                                                @if($score >= 80) bg-emerald-100 text-emerald-800
                                                @elseif($score >= 55) bg-amber-100 text-amber-800
                                                @else bg-red-100 text-red-800 @endif">
                                                {{ $score >= 80 ? '✓ Layak (xAI)' : ($score >= 55 ? 'Review' : 'Anomali') }}
                                            </span>
                                            @if($blurryCount > 0)
                                                <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-red-50 text-red-700 border border-red-200">{{ $blurryCount }} Buram</span>
                                            @elseif($quality !== null)
                                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded bg-gray-100 text-gray-600">Dok: {{ $quality }}/100</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    @if($p->status === 'menunggu_verifikasi')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-50 text-blue-800 border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                            Menunggu Verif
                                        </span>
                                    @elseif($p->status === 'perlu_perbaikan')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Perlu Perbaikan
                                        </span>
                                    @elseif($p->status === 'menunggu_keputusan')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-purple-50 text-purple-800 border border-purple-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-purple-500"></span>
                                            Siap Diputuskan
                                        </span>
                                    @elseif($p->status === 'disetujui')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-green-50 text-green-800 border border-green-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                            Disetujui (ACC)
                                        </span>
                                    @elseif($p->status === 'ditolak')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-red-50 text-red-800 border border-red-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                            Ditolak
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('pegawai.pengajuan.show', $p->id) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#166534] hover:bg-green-800 text-white font-bold text-xs shadow-sm transition-all">
                                        <span>Detail & xAI</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-gray-400">
                                    <p class="font-bold text-gray-600">Tidak ada pengajuan pada filter saat ini.</p>
                                    <p class="text-xs text-gray-400 mt-1">Gunakan filter status atau klik "Total Masuk" untuk melihat semua pengajuan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pengajuans->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </div>

    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
        <p>&copy; 2026 Pemerintah Kota Batam &bull; Dinas Pendidikan &bull; PBLIF3-PD06 Sistem Seleksi Beasiswa Cerdas</p>
    </footer>

</body>
</html>
