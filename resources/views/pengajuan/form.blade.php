<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pengajuan {{ $currentJalur['title'] }} - BATAM EDU-GOV AI</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8F9FA] text-gray-800 antialiased min-h-screen flex flex-col selection:bg-green-200">

    <!-- Outer Wrapper -->
    <div class="flex-1 flex flex-col md:flex-row min-h-screen">

        <!-- ============================================================== -->
        <!-- SIDEBAR (Black Theme)                                          -->
        <!-- ============================================================== -->
        <aside id="sidebar" class="w-full md:w-64 lg:w-72 bg-black border-r border-neutral-800 flex flex-col justify-between shrink-0 z-30 transition-all">
            
            <!-- Top Section -->
            <div>
                <div class="p-5 border-b border-neutral-800 flex items-center justify-between">
                    <a href="{{ url('/') }}" class="flex items-center gap-3">
                        <img src="{{ asset('BATAM EDU-GOV AI W RBG.png') }}" alt="Logo BATAM EDU-GOV AI" class="h-10 w-auto object-contain">
                    </a>

                    <button type="button" onclick="toggleSidebarMenu()" class="md:hidden p-2 text-gray-400 hover:text-white rounded-lg hover:bg-neutral-800 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>

                <div class="px-5 pt-4 pb-2">
                    <div class="flex items-center justify-between text-xs font-semibold text-gray-400 mb-1">
                        <span class="uppercase tracking-wider text-[11px] text-gray-400">Portal Layanan</span>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-neutral-900 text-green-400 border border-neutral-800">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                            Masyarakat
                        </span>
                    </div>
                </div>

                <nav id="sidebar-nav" class="hidden md:block p-4 space-y-1.5">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-white hover:bg-neutral-900 text-sm font-medium transition-colors group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('pengajuan.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-[#166534] text-white text-sm font-semibold shadow-sm transition-all group">
                        <svg class="w-5 h-5 text-white/90 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Pengajuan Beasiswa</span>
                    </a>

                    <a href="{{ route('dashboard') }}#section-status" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-white hover:bg-neutral-900 text-sm font-medium transition-colors group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Status Seleksi</span>
                    </a>

                    <a href="{{ route('bantuan') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-300 hover:text-white hover:bg-neutral-900 text-sm font-medium transition-colors group">
                        <svg class="w-5 h-5 text-gray-400 group-hover:text-green-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Pusat Bantuan</span>
                    </a>
                </nav>
            </div>

            <!-- Bottom Section -->
            <div id="sidebar-footer" class="hidden md:block p-4 border-t border-neutral-800 bg-black">
                <div class="flex items-center gap-3 p-2 rounded-xl hover:bg-neutral-900 transition-colors mb-2 cursor-pointer" onclick="openProfileModal()">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-10 h-10 rounded-full object-cover ring-2 ring-green-600/30">
                    @else
                        <div class="w-10 h-10 rounded-full bg-[#166534] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-400 truncate">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl border border-neutral-800 text-gray-300 hover:text-red-400 hover:bg-neutral-900 hover:border-red-900/40 text-xs font-bold transition-all">
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ============================================================== -->
        <!-- MAIN CONTENT AREA                                              -->
        <!-- ============================================================== -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Top Header Navbar -->
            <header class="bg-black border-b border-neutral-800 px-6 py-4 flex flex-wrap items-center justify-between gap-4 sticky top-0 z-20">
                <div class="flex items-center gap-2 text-xs font-semibold text-gray-400">
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-200 transition-colors">Dashboard</a>
                    <span class="text-neutral-600">/</span>
                    <a href="{{ route('pengajuan.index') }}" class="hover:text-gray-200 transition-colors">Pengajuan Beasiswa</a>
                    <span class="text-neutral-600">/</span>
                    <span class="text-white font-bold">{{ $currentJalur['title'] }}</span>
                </div>

                <div class="flex items-center gap-3">
                    <div class="hidden sm:flex items-center gap-2 px-3 py-1.5 bg-neutral-900 text-gray-300 rounded-lg text-xs font-mono border border-neutral-800">
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                        </svg>
                        <span>NIK: 217101******</span>
                    </div>

                    <button type="button" onclick="openProfileModal()" class="flex items-center gap-2 p-1 pl-2 pr-3 bg-neutral-900 border border-neutral-800 rounded-full hover:bg-neutral-800 hover:border-neutral-700 transition-colors shadow-sm">
                        @if(Auth::user()->avatar)
                            <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-7 h-7 rounded-full object-cover">
                        @else
                            <div class="w-7 h-7 rounded-full bg-[#166534] text-white flex items-center justify-center text-xs font-bold">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <span class="text-xs font-bold text-gray-200 hidden sm:inline">{{ explode(' ', Auth::user()->name)[0] }}</span>
                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                </div>
            </header>

            <!-- Main Body -->
            <main class="flex-1 p-6 md:p-10 space-y-8 max-w-5xl w-full mx-auto">

                <!-- Alert Errors if any -->
                @if (isset($errors) && $errors->any())
                    <div class="p-5 bg-red-50 border border-red-200 rounded-2xl text-red-800 text-xs space-y-1.5 shadow-sm">
                        <div class="font-bold flex items-center gap-2 text-sm text-red-900">
                            <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Terdapat beberapa data yang belum lengkap atau tidak sesuai:
                        </div>
                        <ul class="list-disc list-inside space-y-1 pl-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- ========================================================== -->
                <!-- HEADER & JALUR BANNER                                      -->
                <!-- ========================================================== -->
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                    <div class="space-y-2">
                        <div class="flex items-center gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-extrabold bg-green-100 text-[#166534] border border-green-200">
                                {{ $currentJalur['code'] }}
                            </span>
                            <span class="text-xs text-gray-500 font-semibold uppercase tracking-wider">Pemerintah Kota Batam</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 tracking-tight">
                            Formulir Pendaftaran: {{ $currentJalur['title'] }}
                        </h1>
                        <p class="text-xs text-gray-500">
                            {{ $currentJalur['subtitle'] }} &bull; Alokasi: <span class="font-bold text-[#166534]">{{ $currentJalur['nominal'] }}</span>
                        </p>
                    </div>

                    <a href="{{ route('pengajuan.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-gray-200 hover:border-gray-300 text-gray-600 hover:text-gray-900 bg-gray-50 text-xs font-bold transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Ganti Jalur Lain</span>
                    </a>
                </div>

                <!-- ========================================================== -->
                <!-- STEPPER PROGRESS WIZARD                                    -->
                <!-- ========================================================== -->
                <div class="grid grid-cols-2 gap-4">
                    <!-- Step 1 Button -->
                    <button type="button" id="tab-step-1" onclick="goToStep(1)" class="p-4 rounded-2xl border-2 border-[#166534] bg-green-50/50 flex items-center gap-3 text-left transition-all">
                        <div id="badge-step-1" class="w-9 h-9 rounded-xl bg-[#166534] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm">
                            1
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-500 uppercase tracking-wider">Tahap 1</p>
                            <h4 class="text-sm font-extrabold text-gray-900">Pengisian Biodata Lengkap</h4>
                        </div>
                    </button>

                    <!-- Step 2 Button -->
                    <button type="button" id="tab-step-2" onclick="validateAndGoToStep2()" class="p-4 rounded-2xl border-2 border-gray-200 bg-white hover:border-gray-300 flex items-center gap-3 text-left transition-all">
                        <div id="badge-step-2" class="w-9 h-9 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center font-bold text-sm shrink-0">
                            2
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Tahap 2</p>
                            <h4 id="title-step-2" class="text-sm font-bold text-gray-500">Unggah Dokumen Berkas</h4>
                        </div>
                    </button>
                </div>

                <!-- ========================================================== -->
                <!-- MULTI-STEP FORM                                            -->
                <!-- ========================================================== -->
                <form id="form-pengajuan" action="{{ route('pengajuan.store', $jalurKey) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <input type="hidden" name="ocr_data" id="input_ocr_data" value="">

                    <!-- ====================================================== -->
                    <!-- STEP 1 CONTAINER: BIODATA                              -->
                    <!-- ====================================================== -->
                    <div id="container-step-1" class="space-y-8">

                        <!-- ================================================== -->
                        <!-- AI OCR SCANNER (AUTO-FILL KTP)                    -->
                        <!-- ================================================== -->
                        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-neutral-900 to-emerald-950 border border-emerald-500/40 p-6 sm:p-8 text-white shadow-xl">
                            <!-- Background glow decoration -->
                            <div class="absolute -right-16 -top-16 h-52 w-52 rounded-full bg-emerald-500/15 blur-3xl pointer-events-none"></div>
                            <div class="absolute -left-16 -bottom-16 h-52 w-52 rounded-full bg-green-500/10 blur-3xl pointer-events-none"></div>

                            <div class="relative z-10 space-y-5">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-neutral-800 pb-4">
                                    <div class="space-y-1">
                                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-500/40">
                                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                                            AI-Powered Feature
                                        </div>
                                        <h3 class="text-xl font-extrabold tracking-tight text-white flex items-center gap-2">
                                            <span>Scan e-KTP untuk Auto-Fill Biodata</span>
                                            <span class="text-xs font-normal text-emerald-400 bg-emerald-950/80 px-2.5 py-0.5 rounded-lg border border-emerald-800/50">Tesseract.js OCR</span>
                                        </h3>
                                        <p class="text-xs text-gray-300 leading-relaxed max-w-2xl">
                                            Unggah foto atau scan e-KTP Kota Batam. AI OCR akan mendeteksi dan mengisi otomatis <strong>NIK</strong>, <strong>Nama Lengkap</strong>, <strong>Tempat & Tanggal Lahir</strong>, <strong>Jenis Kelamin</strong>, dan <strong>Alamat Domisili</strong> Anda.
                                        </p>
                                    </div>
                                    <div class="shrink-0 flex items-center gap-2 text-[11px] font-semibold text-emerald-400 bg-emerald-950/50 border border-emerald-800/40 px-3 py-2 rounded-xl">
                                        <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        <span>Proses Cepat & Privat</span>
                                    </div>
                                </div>

                                <!-- Dropzone & Scanner Container -->
                                <div id="ocr_dropzone" class="border-2 border-dashed border-emerald-500/40 hover:border-emerald-400 rounded-2xl p-6 sm:p-8 bg-neutral-900/60 hover:bg-neutral-900/90 transition-all text-center cursor-pointer group relative">
                                    <input type="file" id="ocr_ktp_input" accept="image/png, image/jpeg, image/jpg" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-20" onchange="handleOcrFileInput(this)">
                                    
                                    <!-- Prompt Area -->
                                    <div id="ocr_prompt_area" class="space-y-4">
                                        <div class="w-16 h-16 rounded-2xl bg-emerald-950 text-emerald-400 border border-emerald-700/50 flex items-center justify-center mx-auto group-hover:scale-110 transition-transform shadow-lg shadow-emerald-900/30">
                                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-bold text-white group-hover:text-emerald-300 transition-colors">
                                                Klik untuk Pilih Foto e-KTP atau Tarik & Lepas File ke Sini
                                            </p>
                                            <p class="text-xs text-gray-400 mt-1">
                                                Format didukung: JPG, JPEG, PNG (Maks 5MB)
                                            </p>
                                        </div>
                                        <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-white/5 border border-white/10 text-xs text-gray-300 font-medium">
                                            <span>💡 Tips: Pastikan teks di foto e-KTP terbaca jelas dan tidak silau</span>
                                        </div>
                                    </div>

                                    <!-- Loading / Scanning State -->
                                    <div id="ocr_loading_area" class="hidden space-y-4 py-4">
                                        <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-900/50 border border-emerald-500/50 text-emerald-400 animate-spin">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        </div>
                                        <div>
                                            <p id="ocr_status_label" class="text-sm font-bold text-emerald-300">Memulai pemindaian OCR...</p>
                                            <p id="ocr_detail_label" class="text-xs text-gray-400 mt-1">Sedang menganalisis karakter pada e-KTP</p>
                                        </div>
                                        <div class="w-full max-w-md mx-auto bg-neutral-800 rounded-full h-2.5 overflow-hidden border border-neutral-700">
                                            <div id="ocr_progress_bar" class="bg-gradient-to-r from-emerald-500 to-green-400 h-2.5 rounded-full transition-all duration-300" style="width: 5%"></div>
                                        </div>
                                        <span id="ocr_percentage" class="text-xs font-mono text-emerald-400 font-bold">5%</span>
                                    </div>

                                    <!-- Success State -->
                                    <div id="ocr_success_area" class="hidden space-y-4 text-left">
                                        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-emerald-950/60 border border-emerald-500/40 rounded-2xl p-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 border border-emerald-500/40 flex items-center justify-center shrink-0">
                                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-extrabold text-white">Ekstraksi OCR Berhasil!</p>
                                                    <p id="ocr_summary_text" class="text-xs text-emerald-300">Biodata e-KTP telah disalin otomatis ke formulir di bawah.</p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-2 self-end sm:self-auto z-30">
                                                <button type="button" onclick="toggleOcrDebug(event)" class="px-3 py-1.5 rounded-xl bg-emerald-900/40 hover:bg-emerald-900/70 border border-emerald-700/50 text-emerald-300 text-xs font-bold transition-colors">
                                                    Lihat Raw OCR
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Ringkasan Ekstraksi OCR (tanpa preview gambar otomatis) -->
                                        <img id="ocr_preview_img" src="" alt="Pratinjau KTP" class="hidden">
                                        <div class="space-y-2 text-xs pt-1">
                                            <p class="font-bold text-gray-300 uppercase tracking-wider text-[10px]">Ringkasan Data Terisi:</p>
                                            <div id="ocr_extracted_chips" class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                                <!-- Chips dynamically generated -->
                                            </div>
                                            <p class="text-[11px] text-emerald-400/90 pt-1 flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                <span>Foto e-KTP ini otomatis tersimpan. Gunakan tombol <strong>Lihat Dokumen</strong> di bawah untuk membuka preview.</span>
                                            </p>
                                        </div>

                                        <!-- Raw Text Accordion -->
                                        <div id="ocr_debug_box" class="hidden mt-3 p-3 bg-black/80 rounded-xl border border-neutral-800 text-[11px] font-mono text-gray-300 space-y-2">
                                            <p class="text-xs font-bold text-emerald-400">Teks Mentah Hasil Tesseract OCR:</p>
                                            <pre id="ocr_raw_text" class="whitespace-pre-wrap max-h-40 overflow-y-auto text-gray-400 text-[10px]"></pre>
                                        </div>
                                    </div>
                                </div>

                                <!-- Info File & Tombol Aksi KTP (Lihat, Ganti, Hapus) -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                                    <div id="ktp_status_bar" class="hidden text-xs font-semibold text-emerald-300 bg-emerald-950/60 px-3 py-2 rounded-xl border border-emerald-700/50 truncate"></div>
                                    <div class="flex flex-wrap items-center gap-2 sm:ml-auto">
                                        <button type="button"
                                                id="btn_view_file_ktp"
                                                disabled
                                                onclick="openDocumentPreview(event, 'file_ktp', 'Scan e-KTP Kota Batam')"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border border-emerald-500/50 bg-emerald-950/80 text-emerald-300 hover:bg-emerald-900 transition-all opacity-50 cursor-not-allowed disabled:pointer-events-none">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            <span>Lihat Dokumen</span>
                                        </button>

                                        <button type="button"
                                                id="btn_replace_file_ktp"
                                                onclick="triggerKtpReplace(event)"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border border-neutral-700 bg-neutral-800 text-gray-200 hover:bg-neutral-700 transition-all cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                            </svg>
                                            <span>Ganti Dokumen</span>
                                        </button>

                                        <button type="button"
                                                id="btn_delete_file_ktp"
                                                disabled
                                                onclick="removeKtpFile(event)"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold border border-red-800/60 bg-red-950/60 text-red-300 hover:bg-red-900/70 transition-all opacity-50 cursor-not-allowed disabled:pointer-events-none">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            <span>Hapus</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section A: Data Pribadi & Identitas -->
                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <div class="border-b border-gray-100 pb-4">
                                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#166534]"></span>
                                    1. Data Identitas Pribadi (Sesuai e-KTP)
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">Pastikan data sesuai dengan kartu identitas KTP Kota Batam resmi</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Nama Lengkap Pemohon <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_lengkap" id="input_nama_lengkap" value="{{ old('nama_lengkap', $user->name) }}" required placeholder="Masukkan nama lengkap sesuai KTP" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">NIK e-KTP Batam (16 Digit) <span class="text-red-500">*</span></label>
                                    <input type="text" name="nik" id="input_nik" maxlength="16" value="{{ old('nik') }}" required placeholder="Contoh: 2171050809020004" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Tempat Lahir <span class="text-red-500">*</span></label>
                                    <input type="text" name="tempat_lahir" id="input_tempat_lahir" value="{{ old('tempat_lahir', 'Batam') }}" required placeholder="Kota tempat lahir" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                                    <input type="date" name="tanggal_lahir" id="input_tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                                    <select name="jenis_kelamin" id="input_jenis_kelamin" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                        <option value="">-- Pilih Jenis Kelamin --</option>
                                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Nomor WhatsApp / HP Aktif <span class="text-red-500">*</span></label>
                                    <input type="tel" name="no_hp" id="input_no_hp" value="{{ old('no_hp') }}" required placeholder="Contoh: 081234567890" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Email Pemohon <span class="text-red-500">*</span></label>
                                    <input type="email" name="email" id="input_email" value="{{ old('email', $user->email) }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>
                            </div>
                        </div>

                        <!-- Section B: Domisili Kota Batam -->
                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <div class="border-b border-gray-100 pb-4">
                                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#166534]"></span>
                                    2. Alamat Domisili KTP di Kota Batam
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">Digunakan untuk validasi kependudukan SIAK Disdukcapil Kota Batam</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Kecamatan <span class="text-red-500">*</span></label>
                                    <select name="kecamatan" id="input_kecamatan" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                        <option value="">-- Pilih Kecamatan di Batam --</option>
                                        @php
                                            $kecamatans = ['Batam Kota', 'Batu Ampar', 'Bengkong', 'Nongsa', 'Sekupang', 'Lubuk Baja', 'Sagulung', 'Batu Aji', 'Belakang Padang', 'Bulang', 'Galang', 'Sei Beduk'];
                                        @endphp
                                        @foreach($kecamatans as $kec)
                                            <option value="{{ $kec }}" {{ old('kecamatan') == $kec ? 'selected' : '' }}>{{ $kec }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Kelurahan <span class="text-red-500">*</span></label>
                                    <input type="text" name="kelurahan" id="input_kelurahan" value="{{ old('kelurahan') }}" required placeholder="Contoh: Belian / Baloi Permai" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div class="sm:col-span-2">
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Alamat Lengkap (RT/RW, No Rumah, Nama Jalan) <span class="text-red-500">*</span></label>
                                    <textarea name="alamat_lengkap" id="input_alamat_lengkap" rows="3" required placeholder="Contoh: Perumahan Graha Batam Blok C No. 12, RT 02 / RW 05" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-4 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">{{ old('alamat_lengkap') }}</textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section C: Data Pendidikan & Akademik -->
                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <div class="border-b border-gray-100 pb-4">
                                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#166534]"></span>
                                    3. Data Pendidikan & Akademik
                                </h3>
                                <p class="text-xs text-gray-500 mt-1">Data perguruan tinggi atau jenjang pendidikan yang sedang ditempuh</p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Perguruan Tinggi (PTN/PTS) <span class="text-red-500">*</span></label>
                                    <input type="text" name="nama_kampus" id="input_nama_kampus" value="{{ old('nama_kampus') }}" required placeholder="Contoh: Politeknik Negeri Batam / Universitas Riau" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Program Studi / Jurusan <span class="text-red-500">*</span></label>
                                    <input type="text" name="program_studi" id="input_program_studi" value="{{ old('program_studi') }}" required placeholder="Contoh: Teknik Informatika / Manajemen" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Nomor Induk Mahasiswa (NIM) <span class="text-red-500">*</span></label>
                                    <input type="text" name="nim" id="input_nim" value="{{ old('nim') }}" required placeholder="Contoh: 3312311045" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Semester <span class="text-red-500">*</span></label>
                                        <input type="number" name="semester" id="input_semester" min="1" max="14" value="{{ old('semester', 1) }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                    </div>

                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="block text-xs font-bold text-gray-700 uppercase">IPK / Nilai Rata-rata</label>
                                            <button type="button" onclick="document.getElementById('ocr_rapor_quick_input').click()" class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 hover:text-emerald-800 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 px-2 py-0.5 rounded-lg transition-colors cursor-pointer" title="Scan foto rapor/transkrip untuk auto-fill nilai">
                                                <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/></svg>
                                                <span>⚡ Scan Nilai OCR</span>
                                            </button>
                                            <input type="file" id="ocr_rapor_quick_input" accept="image/png, image/jpeg, image/jpg" class="hidden" onchange="handleQuickAcademicOcr(this)">
                                        </div>
                                        <input type="number" step="0.01" min="0" max="999.99" name="ipk_nilai" id="input_ipk_nilai" value="{{ old('ipk_nilai') }}" placeholder="Contoh: 88.50 atau 625.50" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#166534] focus:border-[#166534] focus:bg-white outline-none transition-all">
                                        <div id="quick_academic_ocr_status" class="hidden mt-2 text-xs"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @php
                            $fileBtnClass = $jalurKey === 'snbt'
                                ? 'file:bg-gray-900 file:text-white hover:file:bg-black'
                                : 'file:bg-[#166534] file:text-white hover:file:bg-green-800';
                            $hoverBgClass = $jalurKey === 'snbt'
                                ? 'hover:bg-blue-50/20'
                                : ($jalurKey === 'hinterland' ? 'hover:bg-amber-50/20' : 'hover:bg-green-50/20');
                        @endphp

                        <!-- Section D / Bagian 1: Upload Dokumen Biodata -->
                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <div class="border-b border-gray-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                        <span class="w-2.5 h-2.5 rounded-full bg-[#166534]"></span>
                                        4. Upload Dokumen Biodata
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1">Bagian 1: Dokumen identitas diri dan kependudukan sesuai jalur {{ $currentJalur['title'] }} (e-KTP menggunakan hasil unggahan Scan OCR di paling atas).</p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-green-50 text-[#166534] border border-green-200 w-fit">
                                    {{ count($documentSchema['biodata']) }} Dokumen
                                </span>
                            </div>

                            <!-- Input tersembunyi untuk menerima sinkronisasi file e-KTP dari Scan OCR di atas (JANGAN UBAH ID/NAME) -->
                            <div class="hidden">
                                <input type="file" name="file_ktp" id="file_ktp" accept=".pdf,.jpg,.jpeg,.png" onchange="handleFilePreview('file_ktp', 'preview_ktp')">
                                <div id="preview_ktp" class="hidden"></div>
                            </div>

                            <div class="space-y-5">
                                @foreach($documentSchema['biodata'] as $doc)
                                    <x-document-upload-card
                                        :doc="$doc"
                                        :file-btn-class="$fileBtnClass"
                                        :hover-bg-class="$hoverBgClass"
                                        icon-color-class="text-[#166534]"
                                    />
                                @endforeach
                            </div>
                        </div>

                        <!-- Next Navigation Button -->
                        <div class="flex items-center justify-between pt-4">
                            <a href="{{ route('pengajuan.index') }}" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-bold transition-all">
                                Batal & Pilih Jalur Lain
                            </a>

                            <button type="button" onclick="validateAndGoToStep2()" class="px-8 py-3.5 rounded-xl bg-[#166534] hover:bg-green-800 text-white text-sm font-bold shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                                <span>Lanjut ke Upload Dokumen</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </button>
                        </div>

                    </div>

                    <!-- ====================================================== -->
                    <!-- STEP 2 CONTAINER: UPLOAD DOKUMEN BERKAS                -->
                    <!-- ====================================================== -->
                    <div id="container-step-2" class="hidden space-y-8">

                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <div class="border-b border-gray-100 pb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                <div>
                                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 text-blue-700 font-bold text-xs mb-2">
                                        BAGIAN 2: UPLOAD DOKUMEN BERKAS
                                    </div>
                                    <h3 class="text-xl font-bold text-gray-900">
                                        Unggah Dokumen Berkas ({{ $currentJalur['title'] }})
                                    </h3>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Dokumen akademik, kelulusan, dan persyaratan khusus sesuai ketentuan {{ $currentJalur['title'] }}.
                                    </p>
                                </div>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold bg-blue-50 text-blue-700 border border-blue-200 w-fit">
                                    {{ count($documentSchema['berkas']) }} Dokumen
                                </span>
                            </div>

                            <!-- BAGIAN 2: UPLOAD DOKUMEN BERKAS -->
                            <div class="space-y-5">
                                @foreach($documentSchema['berkas'] as $doc)
                                    <x-document-upload-card
                                        :doc="$doc"
                                        :file-btn-class="$fileBtnClass"
                                        :hover-bg-class="$hoverBgClass"
                                        icon-color-class="text-emerald-700"
                                    />
                                @endforeach
                            </div>
                        </div>

                        <!-- Pernyataan & Tombol Submit -->
                        <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 space-y-6 shadow-sm">
                            <label class="flex items-start gap-3 cursor-pointer">
                                <input type="checkbox" required class="w-4 h-4 rounded text-[#166534] focus:ring-[#166534] mt-0.5">
                                <span class="text-xs text-gray-600 leading-relaxed">
                                    Saya menyatakan dengan sesungguhnya bahwa seluruh data biodata dan berkas dokumen yang saya lampirkan adalah benar, sah, dan dapat dipertanggungjawabkan di hadapan hukum dan Dinas Pendidikan Kota Batam.
                                </span>
                            </label>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <button type="button" onclick="goToStep(1)" class="px-6 py-3 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-100 text-sm font-bold transition-all flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                                    <span>Kembali ke Biodata</span>
                                </button>

                                <button type="submit" class="px-8 py-3.5 rounded-xl bg-[#166534] hover:bg-green-800 text-white text-sm font-bold shadow-md hover:shadow-lg transition-all flex items-center gap-2">
                                    <span>Kirim Pengajuan Beasiswa</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </button>
                            </div>
                        </div>

                    </div>

                </form>

            </main>

            <!-- Reusable Footer Component -->
            <x-footer />

        </div>
    </div>

    <!-- Modal Profile Info -->
    <div id="modal-profile" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-gray-200 max-w-md w-full p-6 space-y-5 shadow-2xl relative">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-lg font-bold text-gray-900">Profil Calon Penerima</h3>
                <button type="button" onclick="closeProfileModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-900 flex items-center justify-center transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="space-y-4">
                <div class="flex items-center gap-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                    @if(Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" alt="Avatar" class="w-14 h-14 rounded-full object-cover ring-2 ring-green-600/30">
                    @else
                        <div class="w-14 h-14 rounded-full bg-[#166534] text-white flex items-center justify-center text-xl font-bold shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    @endif
                    <div class="min-w-0">
                        <h4 class="text-base font-bold text-gray-900 truncate">{{ Auth::user()->name }}</h4>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        <span class="inline-block mt-1 text-[10px] font-bold text-green-800 bg-green-100 px-2 py-0.5 rounded-full">
                            Masyarakat Terverifikasi
                        </span>
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-red-600 hover:bg-red-50 border border-red-200 transition-colors">
                        Keluar Akun
                    </button>
                </form>
                <button type="button" onclick="closeProfileModal()" class="px-5 py-2 rounded-xl bg-gray-900 hover:bg-black text-white text-xs font-bold transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <x-document-preview-modal />

    <!-- PDF.js CDN (untuk navigasi halaman & zoom PDF) -->
    <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
    <script>
        if (typeof pdfjsLib !== 'undefined') {
            pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
        }
    </script>

    <!-- Scripts -->
    <script>
        function toggleSidebarMenu() {
            const nav = document.getElementById('sidebar-nav');
            const footer = document.getElementById('sidebar-footer');
            if (nav.classList.contains('hidden')) {
                nav.classList.remove('hidden');
                footer.classList.remove('hidden');
            } else {
                nav.classList.add('hidden');
                footer.classList.add('hidden');
            }
        }

        function openProfileModal() {
            document.getElementById('modal-profile').classList.remove('hidden');
        }

        function closeProfileModal() {
            document.getElementById('modal-profile').classList.add('hidden');
        }

        function goToStep(step) {
            const step1Container = document.getElementById('container-step-1');
            const step2Container = document.getElementById('container-step-2');
            const tab1 = document.getElementById('tab-step-1');
            const tab2 = document.getElementById('tab-step-2');
            const badge1 = document.getElementById('badge-step-1');
            const badge2 = document.getElementById('badge-step-2');
            const title2 = document.getElementById('title-step-2');

            if (step === 1) {
                step1Container.classList.remove('hidden');
                step2Container.classList.add('hidden');

                tab1.className = 'p-4 rounded-2xl border-2 border-[#166534] bg-green-50/50 flex items-center gap-3 text-left transition-all';
                badge1.className = 'w-9 h-9 rounded-xl bg-[#166534] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm';

                tab2.className = 'p-4 rounded-2xl border-2 border-gray-200 bg-white hover:border-gray-300 flex items-center gap-3 text-left transition-all';
                badge2.className = 'w-9 h-9 rounded-xl bg-gray-100 text-gray-500 flex items-center justify-center font-bold text-sm shrink-0';
                title2.className = 'text-sm font-bold text-gray-500';
            } else if (step === 2) {
                step1Container.classList.add('hidden');
                step2Container.classList.remove('hidden');

                tab1.className = 'p-4 rounded-2xl border-2 border-gray-200 bg-white hover:border-gray-300 flex items-center gap-3 text-left transition-all';
                badge1.className = 'w-9 h-9 rounded-xl bg-green-100 text-[#166534] flex items-center justify-center font-bold text-sm shrink-0';

                tab2.className = 'p-4 rounded-2xl border-2 border-[#166534] bg-green-50/50 flex items-center gap-3 text-left transition-all';
                badge2.className = 'w-9 h-9 rounded-xl bg-[#166534] text-white flex items-center justify-center font-bold text-sm shrink-0 shadow-sm';
                title2.className = 'text-sm font-extrabold text-gray-900';

                window.scrollTo({ top: 150, behavior: 'smooth' });
            }
        }

        function validateAndGoToStep2() {
            const requiredFields = [
                'input_nama_lengkap',
                'input_nik',
                'input_tempat_lahir',
                'input_tanggal_lahir',
                'input_jenis_kelamin',
                'input_no_hp',
                'input_email',
                'input_kecamatan',
                'input_kelurahan',
                'input_alamat_lengkap',
                'input_nama_kampus',
                'input_program_studi',
                'input_nim',
                'input_semester'
            ];

            let firstInvalid = null;
            for (const id of requiredFields) {
                const el = document.getElementById(id);
                if (el && !el.value.trim()) {
                    firstInvalid = el;
                    el.classList.add('border-red-500', 'bg-red-50/50');
                } else if (el) {
                    el.classList.remove('border-red-500', 'bg-red-50/50');
                }
            }

            const nikEl = document.getElementById('input_nik');
            if (nikEl && (nikEl.value.trim().length < 12 || nikEl.value.trim().length > 16 || isNaN(nikEl.value.trim()))) {
                alert('NIK e-KTP harus berupa angka (12 - 16 digit).');
                nikEl.focus();
                return;
            }

            if (firstInvalid) {
                alert('Silakan lengkapi seluruh data bertanda bintang (*) pada Biodata sebelum melanjutkan ke tahap upload berkas.');
                firstInvalid.focus();
                return;
            }

            // Pastikan foto e-KTP dari Scan OCR di paling atas sudah terisi
            const ktpInput = document.getElementById('file_ktp');
            const ocrKtpInput = document.getElementById('ocr_ktp_input');
            if (ktpInput && (!ktpInput.files || !ktpInput.files[0])) {
                if (ocrKtpInput && ocrKtpInput.files && ocrKtpInput.files[0]) {
                    syncFileToStep2(ocrKtpInput.files[0]);
                } else {
                    const ocrDropzone = document.getElementById('ocr_dropzone');
                    alert('Silakan unggah foto e-KTP pada bagian Scan e-KTP di paling atas terlebih dahulu.');
                    if (ocrDropzone) {
                        ocrDropzone.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                    return;
                }
            }

            const requiredBiodataFiles = [
                @foreach($documentSchema['biodata'] as $doc)
                    @if($doc['required'])
                        '{{ $doc['name'] }}',
                    @endif
                @endforeach
            ];

            let firstMissingFile = null;
            for (const fileId of requiredBiodataFiles) {
                const fileInput = document.getElementById(fileId);
                const card = fileInput ? fileInput.closest('.border-dashed') : null;
                if (fileInput && (!fileInput.files || !fileInput.files[0])) {
                    if (!firstMissingFile) firstMissingFile = fileInput;
                    if (card) card.classList.add('border-red-500', 'bg-red-50/40');
                } else if (card) {
                    card.classList.remove('border-red-500', 'bg-red-50/40');
                }
            }

            if (firstMissingFile) {
                alert('Silakan unggah seluruh Dokumen Biodata yang wajib (*) sebelum melanjutkan ke tahap Unggah Dokumen Berkas.');
                firstMissingFile.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstMissingFile.focus();
                return;
            }

            goToStep(2);
        }

        function handleFilePreview(inputId, previewId) {
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            if (input && input.files && input.files[0]) {
                const file = input.files[0];
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                if (preview) {
                    preview.innerHTML = `✓ Terpilih: <span class="font-bold">${file.name}</span> (${fileSize} MB) - Terlampir`;
                    preview.classList.remove('hidden');
                }
                if (inputId === 'file_ktp') {
                    updateKtpStatusDisplay(file);
                }
                setDocumentActionState(inputId, true);
            } else {
                if (preview) {
                    preview.classList.add('hidden');
                }
                if (inputId === 'file_ktp') {
                    updateKtpStatusDisplay(null);
                }
                setDocumentActionState(inputId, false);
            }
        }

        function setDocumentActionState(inputId, hasFile) {
            const viewBtn = document.getElementById(`btn_view_${inputId}`);
            const deleteBtn = document.getElementById(`btn_delete_${inputId}`);

            [viewBtn, deleteBtn].forEach(btn => {
                if (!btn) return;
                btn.disabled = !hasFile;
                if (hasFile) {
                    btn.classList.remove('opacity-50', 'cursor-not-allowed', 'disabled:pointer-events-none');
                    btn.classList.add('cursor-pointer');
                } else {
                    btn.classList.add('opacity-50', 'cursor-not-allowed', 'disabled:pointer-events-none');
                    btn.classList.remove('cursor-pointer');
                }
            });
        }

        function updateKtpStatusDisplay(file) {
            const statusBar = document.getElementById('ktp_status_bar');
            if (!statusBar) return;

            if (file) {
                const fileSize = (file.size / (1024 * 1024)).toFixed(2);
                statusBar.innerHTML = `✓ File KTP siap: <span class="font-bold text-white">${escapeHtml(file.name)}</span> (${fileSize} MB)`;
                statusBar.classList.remove('hidden');
            } else {
                statusBar.textContent = '';
                statusBar.classList.add('hidden');
            }
        }

        function escapeHtml(str) {
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function triggerDocumentReplace(event, inputId) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const input = document.getElementById(inputId);
            if (input) input.click();
        }

        function removeDocumentFile(event, inputId, previewId) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const input = document.getElementById(inputId);
            const preview = document.getElementById(previewId);

            if (input) {
                input.value = '';
                const card = input.closest('.border-dashed');
                if (card) {
                    card.classList.remove('border-red-500', 'bg-red-50/40');
                }
            }
            if (preview) {
                preview.innerHTML = '';
                preview.classList.add('hidden');
            }

            setDocumentActionState(inputId, false);
        }

        function triggerKtpReplace(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const ocrInput = document.getElementById('ocr_ktp_input');
            if (ocrInput) ocrInput.click();
        }

        function removeKtpFile(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const ocrInput = document.getElementById('ocr_ktp_input');
            const ktpInput = document.getElementById('file_ktp');
            const ocrDataInput = document.getElementById('input_ocr_data');
            const ocrPreviewImg = document.getElementById('ocr_preview_img');

            if (ocrInput) ocrInput.value = '';
            if (ktpInput) ktpInput.value = '';
            if (ocrDataInput) ocrDataInput.value = '';
            if (ocrPreviewImg) ocrPreviewImg.src = '';
            if (typeof selectedKtpFile !== 'undefined') selectedKtpFile = null;

            resetOcrScan(event);
            updateKtpStatusDisplay(null);
            setDocumentActionState('file_ktp', false);
        }

        // ==============================================================
        // MODAL PREVIEW DOKUMEN (JPG/JPEG, PNG, PDF + ZOOM & NAVIGASI)
        // ==============================================================
        const docPreviewState = {
            objectUrl: null,
            mode: null, // 'image' | 'pdf' | 'iframe' | 'unsupported'
            zoom: 1.0,
            imgNaturalWidth: 0,
            pdfDoc: null,
            pdfPage: 1,
            pdfTotalPages: 1,
            pdfRendering: false,
            pdfPendingPage: null,
        };

        async function openDocumentPreview(event, inputId, docTitle) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }

            const input = document.getElementById(inputId);
            let file = (input && input.files && input.files[0]) ? input.files[0] : null;
            if (!file && inputId === 'file_ktp' && typeof selectedKtpFile !== 'undefined' && selectedKtpFile) {
                file = selectedKtpFile;
            }

            if (!file) {
                alert('Silakan pilih atau unggah dokumen terlebih dahulu sebelum melihat preview.');
                return;
            }

            const modal = document.getElementById('modal-document-preview');
            const titleEl = document.getElementById('doc_preview_title');
            const metaEl = document.getElementById('doc_preview_meta');
            const extBadgeEl = document.getElementById('doc_preview_ext_badge');

            const ext = (file.name.split('.').pop() || '').toLowerCase();
            const sizeMb = (file.size / (1024 * 1024)).toFixed(2);

            if (titleEl) titleEl.textContent = docTitle || 'Preview Dokumen';
            if (metaEl) metaEl.textContent = `${file.name} • ${sizeMb} MB`;
            if (extBadgeEl) extBadgeEl.textContent = ext ? `.${ext}` : 'FILE';

            resetPreviewModalViewport();

            if (docPreviewState.objectUrl) {
                URL.revokeObjectURL(docPreviewState.objectUrl);
                docPreviewState.objectUrl = null;
            }
            docPreviewState.objectUrl = URL.createObjectURL(file);
            docPreviewState.zoom = 1.0;
            updatePreviewZoomLabel();

            modal.classList.remove('hidden');

            const isImage = ['jpg', 'jpeg', 'png'].includes(ext) || (file.type && ['image/jpeg', 'image/png', 'image/jpg'].includes(file.type));
            const isPdf = ext === 'pdf' || file.type === 'application/pdf';

            if (isImage) {
                showImagePreview(docPreviewState.objectUrl);
            } else if (isPdf) {
                await showPdfPreview(file, docPreviewState.objectUrl);
            } else {
                showUnsupportedPreview(file.name, ext);
            }
        }

        function resetPreviewModalViewport() {
            const idsToHide = [
                'doc_preview_toolbar',
                'doc_preview_pdf_nav',
                'doc_preview_loading',
                'doc_preview_image_wrap',
                'doc_preview_pdf_wrap',
                'doc_preview_iframe_wrap',
                'doc_preview_unsupported',
            ];
            idsToHide.forEach(id => {
                const el = document.getElementById(id);
                if (el) el.classList.add('hidden');
            });

            const img = document.getElementById('doc_preview_image');
            if (img) {
                img.src = '';
                img.style.width = '';
                img.style.maxWidth = '';
                img.style.maxHeight = '';
            }
            const iframe = document.getElementById('doc_preview_pdf_iframe');
            if (iframe) iframe.src = '';

            docPreviewState.pdfDoc = null;
            docPreviewState.pdfPage = 1;
            docPreviewState.pdfTotalPages = 1;
            docPreviewState.pdfRendering = false;
            docPreviewState.pdfPendingPage = null;
            docPreviewState.imgNaturalWidth = 0;
        }

        function showImagePreview(objectUrl) {
            docPreviewState.mode = 'image';
            const toolbar = document.getElementById('doc_preview_toolbar');
            const zoomControls = document.getElementById('doc_preview_zoom_controls');
            const imgWrap = document.getElementById('doc_preview_image_wrap');
            const img = document.getElementById('doc_preview_image');

            if (toolbar) toolbar.classList.remove('hidden');
            if (zoomControls) zoomControls.classList.remove('hidden');
            if (imgWrap) imgWrap.classList.remove('hidden');

            if (img) {
                img.onload = function () {
                    docPreviewState.imgNaturalWidth = img.clientWidth || img.naturalWidth || 600;
                    applyImageZoom();
                };
                img.src = objectUrl;
            }
        }

        function applyImageZoom() {
            const img = document.getElementById('doc_preview_image');
            if (!img) return;
            if (Math.abs(docPreviewState.zoom - 1.0) < 0.01) {
                img.style.width = 'auto';
                img.style.maxWidth = '100%';
                img.style.maxHeight = '68vh';
            } else {
                const base = docPreviewState.imgNaturalWidth || 600;
                img.style.maxWidth = 'none';
                img.style.maxHeight = 'none';
                img.style.width = `${Math.round(base * docPreviewState.zoom)}px`;
            }
        }

        async function showPdfPreview(file, objectUrl) {
            const loading = document.getElementById('doc_preview_loading');
            if (loading) loading.classList.remove('hidden');

            if (typeof pdfjsLib !== 'undefined') {
                try {
                    const arrayBuffer = await file.arrayBuffer();
                    const pdfDoc = await pdfjsLib.getDocument({ data: arrayBuffer }).promise;

                    docPreviewState.mode = 'pdf';
                    docPreviewState.pdfDoc = pdfDoc;
                    docPreviewState.pdfPage = 1;
                    docPreviewState.pdfTotalPages = pdfDoc.numPages;

                    const toolbar = document.getElementById('doc_preview_toolbar');
                    const pdfNav = document.getElementById('doc_preview_pdf_nav');
                    const zoomControls = document.getElementById('doc_preview_zoom_controls');
                    const pdfWrap = document.getElementById('doc_preview_pdf_wrap');
                    const countEl = document.getElementById('pdf_page_count');

                    if (loading) loading.classList.add('hidden');
                    if (toolbar) toolbar.classList.remove('hidden');
                    if (pdfNav) pdfNav.classList.remove('hidden');
                    if (zoomControls) zoomControls.classList.remove('hidden');
                    if (pdfWrap) pdfWrap.classList.remove('hidden');
                    if (countEl) countEl.textContent = pdfDoc.numPages;

                    await renderPdfPage(1);
                    return;
                } catch (err) {
                    console.warn('PDF.js render fallback ke iframe:', err);
                }
            }

            // Fallback ke native browser PDF iframe viewer
            if (loading) loading.classList.add('hidden');
            docPreviewState.mode = 'iframe';
            const iframeWrap = document.getElementById('doc_preview_iframe_wrap');
            const iframe = document.getElementById('doc_preview_pdf_iframe');
            if (iframeWrap) iframeWrap.classList.remove('hidden');
            if (iframe) iframe.src = objectUrl;
        }

        async function renderPdfPage(pageNum) {
            if (!docPreviewState.pdfDoc) return;

            if (docPreviewState.pdfRendering) {
                docPreviewState.pdfPendingPage = pageNum;
                return;
            }

            docPreviewState.pdfRendering = true;
            try {
                const page = await docPreviewState.pdfDoc.getPage(pageNum);
                const canvas = document.getElementById('doc_preview_pdf_canvas');
                const ctx = canvas.getContext('2d');
                const scale = 1.25 * docPreviewState.zoom;
                const viewport = page.getViewport({ scale });

                canvas.height = viewport.height;
                canvas.width = viewport.width;

                await page.render({ canvasContext: ctx, viewport }).promise;

                docPreviewState.pdfPage = pageNum;
                const numEl = document.getElementById('pdf_page_num');
                const prevBtn = document.getElementById('pdf_prev_btn');
                const nextBtn = document.getElementById('pdf_next_btn');

                if (numEl) numEl.textContent = pageNum;
                if (prevBtn) prevBtn.disabled = pageNum <= 1;
                if (nextBtn) nextBtn.disabled = pageNum >= docPreviewState.pdfTotalPages;
            } finally {
                docPreviewState.pdfRendering = false;
                if (docPreviewState.pdfPendingPage !== null) {
                    const next = docPreviewState.pdfPendingPage;
                    docPreviewState.pdfPendingPage = null;
                    await renderPdfPage(next);
                }
            }
        }

        function changePdfPage(delta) {
            if (docPreviewState.mode !== 'pdf' || !docPreviewState.pdfDoc) return;
            const target = docPreviewState.pdfPage + delta;
            if (target < 1 || target > docPreviewState.pdfTotalPages) return;
            renderPdfPage(target);
        }

        function adjustPreviewZoom(delta) {
            const next = Math.min(2.6, Math.max(0.4, +(docPreviewState.zoom + delta).toFixed(2)));
            docPreviewState.zoom = next;
            updatePreviewZoomLabel();

            if (docPreviewState.mode === 'image') {
                applyImageZoom();
            } else if (docPreviewState.mode === 'pdf') {
                renderPdfPage(docPreviewState.pdfPage);
            }
        }

        function resetPreviewZoom() {
            docPreviewState.zoom = 1.0;
            updatePreviewZoomLabel();

            if (docPreviewState.mode === 'image') {
                applyImageZoom();
            } else if (docPreviewState.mode === 'pdf') {
                renderPdfPage(docPreviewState.pdfPage);
            }
        }

        function updatePreviewZoomLabel() {
            const label = document.getElementById('doc_preview_zoom_label');
            if (label) {
                label.textContent = `${Math.round(docPreviewState.zoom * 100)}%`;
            }
        }

        function showUnsupportedPreview(fileName, ext) {
            docPreviewState.mode = 'unsupported';
            const box = document.getElementById('doc_preview_unsupported');
            const msg = document.getElementById('doc_preview_unsupported_msg');
            if (msg) {
                msg.textContent = `Berkas "${fileName}" (${ext ? '.' + ext.toUpperCase() : 'format tidak dikenal'}) tidak dapat dipreview. Format yang didukung untuk preview adalah JPG, JPEG, PNG, dan PDF.`;
            }
            if (box) box.classList.remove('hidden');
        }

        function closeDocumentPreview() {
            const modal = document.getElementById('modal-document-preview');
            if (modal) modal.classList.add('hidden');
            resetPreviewModalViewport();
            if (docPreviewState.objectUrl) {
                URL.revokeObjectURL(docPreviewState.objectUrl);
                docPreviewState.objectUrl = null;
            }
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const modal = document.getElementById('modal-document-preview');
                if (modal && !modal.classList.contains('hidden')) {
                    closeDocumentPreview();
                }
            }
        });

        function handleDocumentFileChange(input, previewId, allowedMimesCsv, maxMb, academicType) {
            const preview = document.getElementById(previewId);

            if (!input || !input.files || !input.files[0]) {
                if (preview) preview.classList.add('hidden');
                if (input && input.id) setDocumentActionState(input.id, false);
                return;
            }

            const file = input.files[0];
            const ext = (file.name.split('.').pop() || '').toLowerCase();
            const allowedExts = allowedMimesCsv.split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
            const maxBytes = maxMb * 1024 * 1024;

            if (!allowedExts.includes(ext)) {
                input.value = '';
                setDocumentActionState(input.id, false);
                if (preview) {
                    preview.className = 'text-xs font-semibold text-red-700 bg-red-50 p-2 rounded-lg border border-red-200 text-center';
                    preview.textContent = `Format berkas tidak valid (.${ext || '?'}). Harap unggah format: ${allowedExts.map(e => e.toUpperCase()).join('/')}.`;
                    preview.classList.remove('hidden');
                }
                alert(`Format berkas tidak sesuai. Format yang diizinkan: ${allowedExts.map(e => e.toUpperCase()).join('/')}.`);
                return;
            }

            if (file.size > maxBytes) {
                input.value = '';
                setDocumentActionState(input.id, false);
                if (preview) {
                    preview.className = 'text-xs font-semibold text-red-700 bg-red-50 p-2 rounded-lg border border-red-200 text-center';
                    preview.textContent = `Ukuran berkas melebihi batas maksimal ${maxMb}MB.`;
                    preview.classList.remove('hidden');
                }
                alert(`Ukuran berkas terlalu besar. Maksimal ${maxMb}MB.`);
                return;
            }

            if (preview) {
                preview.className = 'hidden text-xs font-semibold text-green-700 bg-green-50 p-2 rounded-lg border border-green-200 text-center';
            }

            const card = input.closest('.border-dashed');
            if (card) {
                card.classList.remove('border-red-500', 'bg-red-50/40');
            }

            if (academicType) {
                handleAcademicFileInput(input, previewId, academicType);
            } else {
                handleFilePreview(input.id, previewId);
            }
        }
    </script>

    <!-- Tesseract.js v5 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

    <!-- Script Logika AI OCR e-KTP Auto-Fill -->
    <script>
        const batamKecamatans = [
            'Batam Kota', 'Batu Ampar', 'Bengkong', 'Nongsa', 'Sekupang', 
            'Lubuk Baja', 'Sagulung', 'Batu Aji', 'Belakang Padang', 'Bulang', 'Galang', 'Sei Beduk'
        ];

        let selectedKtpFile = null;

        function handleOcrFileInput(input) {
            if (input.files && input.files[0]) {
                const file = input.files[0];
                selectedKtpFile = file;

                // Validate file type & size (5MB)
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
                if (!validTypes.includes(file.type)) {
                    alert('Harap unggah berkas gambar dengan format JPG, JPEG, atau PNG.');
                    input.value = '';
                    return;
                }
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran berkas e-KTP maksimal 5MB.');
                    input.value = '';
                    return;
                }

                // Show preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgPreview = document.getElementById('ocr_preview_img');
                    if (imgPreview) imgPreview.src = e.target.result;
                };
                reader.readAsDataURL(file);

                // Run OCR Extraction
                runOcrKtp(file);
            }
        }

        // Preprocessing gambar e-KTP di HTML5 Canvas (Blue channel + 2x upscale + background normalization)
        function loadImageFromFile(file) {
            return new Promise((resolve, reject) => {
                const url = URL.createObjectURL(file);
                const img = new Image();
                img.onload = () => { URL.revokeObjectURL(url); resolve(img); };
                img.onerror = (e) => { URL.revokeObjectURL(url); reject(e); };
                img.src = url;
            });
        }

        function buildNormalizedKtpCanvas(img, cropRatio, scale, cutoff) {
            const cw = Math.max(1, Math.floor(img.naturalWidth * (cropRatio.x2 - cropRatio.x1)));
            const ch = Math.max(1, Math.floor(img.naturalHeight * (cropRatio.y2 - cropRatio.y1)));
            const sx = Math.floor(img.naturalWidth * cropRatio.x1);
            const sy = Math.floor(img.naturalHeight * cropRatio.y1);

            const targetW = Math.min(2200, Math.max(1, Math.floor(cw * scale)));
            const targetH = Math.min(1800, Math.max(1, Math.floor(ch * scale)));

            const canvas = document.createElement('canvas');
            canvas.width = targetW;
            canvas.height = targetH;
            const ctx = canvas.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(img, sx, sy, cw, ch, 0, 0, targetW, targetH);

            const imgData = ctx.getImageData(0, 0, targetW, targetH);
            const d = imgData.data;
            const n = targetW * targetH;
            const blue = new Float32Array(n);
            for (let i = 0; i < n; i++) {
                blue[i] = d[i * 4 + 2]; // Blue channel meredam garis guilloche biru e-KTP
            }

            // Integral image untuk fast box-blur background illumination
            const stride = targetW + 1;
            const integ = new Float64Array((targetW + 1) * (targetH + 1));
            for (let y = 0; y < targetH; y++) {
                let rowSum = 0;
                const rowOffset = y * targetW;
                const intRow = (y + 1) * stride;
                const prevRow = y * stride;
                for (let x = 0; x < targetW; x++) {
                    rowSum += blue[rowOffset + x];
                    integ[intRow + x + 1] = integ[prevRow + x + 1] + rowSum;
                }
            }

            const r = Math.max(14, Math.floor(Math.min(targetW, targetH) * 0.028));
            const lowFloor = 55.0;
            const span = Math.max(1.0, cutoff - lowFloor);

            for (let y = 0; y < targetH; y++) {
                const y1 = Math.max(0, y - r);
                const y2 = Math.min(targetH - 1, y + r);
                for (let x = 0; x < targetW; x++) {
                    const x1 = Math.max(0, x - r);
                    const x2 = Math.min(targetW - 1, x + r);
                    const area = (x2 - x1 + 1) * (y2 - y1 + 1);
                    const sum = integ[(y2 + 1) * stride + (x2 + 1)]
                              - integ[y1 * stride + (x2 + 1)]
                              - integ[(y2 + 1) * stride + x1]
                              + integ[y1 * stride + x1];
                    const bg = (sum / area) + 0.001;
                    const norm = Math.min(255.0, Math.max(0.0, (blue[y * targetW + x] / bg) * 235.0));
                    const v = norm > cutoff ? 255 : Math.min(255, Math.max(0, Math.round((norm - lowFloor) * (255.0 / span))));
                    const p = (y * targetW + x) * 4;
                    d[p] = v; d[p + 1] = v; d[p + 2] = v; d[p + 3] = 255;
                }
            }
            ctx.putImageData(imgData, 0, 0);
            return canvas;
        }

        async function runOcrKtp(file) {
            const promptArea = document.getElementById('ocr_prompt_area');
            const loadingArea = document.getElementById('ocr_loading_area');
            const successArea = document.getElementById('ocr_success_area');
            const statusLabel = document.getElementById('ocr_status_label');
            const detailLabel = document.getElementById('ocr_detail_label');
            const progressBar = document.getElementById('ocr_progress_bar');
            const percentage = document.getElementById('ocr_percentage');

            // Switch to loading UI
            promptArea.classList.add('hidden');
            successArea.classList.add('hidden');
            loadingArea.classList.remove('hidden');

            statusLabel.textContent = 'Preprocessing citra e-KTP (Reduksi watermark biru)...';
            detailLabel.textContent = 'Memisahkan kanal warna & menajamkan kontras teks';
            progressBar.style.width = '10%';
            percentage.textContent = '10%';

            try {
                const img = await loadImageFromFile(file);
                const bodyCanvas = buildNormalizedKtpCanvas(img, { x1: 0.0, y1: 0.0, x2: 0.74, y2: 1.0 }, 2.0, 202);
                const nikCanvas = buildNormalizedKtpCanvas(img, { x1: 0.14, y1: 0.10, x2: 0.74, y2: 0.25 }, 3.0, 182);

                // Initialize Tesseract recognition
                const worker = await Tesseract.createWorker(['ind', 'eng'], 1, {
                    logger: m => {
                        if (m.status === 'recognizing text') {
                            const progress = Math.round(m.progress * 100);
                            progressBar.style.width = `${Math.max(15, progress)}%`;
                            percentage.textContent = `${Math.max(15, progress)}%`;
                            statusLabel.textContent = 'Membaca karakter e-KTP...';
                            detailLabel.textContent = `Progress analisis OCR: ${progress}%`;
                        } else if (m.status === 'loading tesseract core' || m.status === 'loading language traineddata') {
                            statusLabel.textContent = 'Mengunduh model data bahasa...';
                            detailLabel.textContent = m.status;
                        }
                    }
                });

                await worker.setParameters({ tessedit_pageseg_mode: '6' });
                const retBody = await worker.recognize(bodyCanvas);

                // Pass 2 khusus pita NIK (digits only)
                let nikStripDigits = '';
                try {
                    await worker.setParameters({
                        tessedit_pageseg_mode: '7',
                        tessedit_char_whitelist: '0123456789'
                    });
                    const retNik = await worker.recognize(nikCanvas);
                    nikStripDigits = (retNik.data.text || '').replace(/[^0-9]/g, '');
                } catch (nikErr) {
                    console.warn('Pass 2 NIK warning:', nikErr);
                }

                await worker.terminate();

                const rawText = (nikStripDigits.length >= 12 ? `NIK_STRIP : ${nikStripDigits}\n` : '') + (retBody.data.text || '');

                // Parse extracted text
                const parsed = parseKtpText(rawText);

                // Apply to form
                applyOcrDataToForm(parsed, rawText, file);

            } catch (err) {
                console.error('Tesseract OCR error:', err);
                try {
                    statusLabel.textContent = 'Mencoba mode pengenalan alternatif...';
                    const retFallback = await Tesseract.recognize(file, 'eng');
                    const rawText = retFallback.data.text;
                    const parsed = parseKtpText(rawText);
                    applyOcrDataToForm(parsed, rawText, file);
                } catch (fallbackErr) {
                    console.error('Fallback OCR error:', fallbackErr);
                    alert('Gagal mengekstrak teks dari foto e-KTP. Pastikan gambar jelas dan coba kembali.');
                    resetOcrScan();
                }
            }
        }

        function parseKtpText(text) {
            console.log('Raw OCR Text:', text);
            const lines = text.split('\n').map(l => l.trim()).filter(Boolean);

            let result = {
                nik: null,
                nama: null,
                tempat_lahir: null,
                tanggal_lahir: null,
                jenis_kelamin: null,
                alamat: null,
                rt_rw: null,
                kelurahan: null,
                kecamatan: null,
                alamat_lengkap: null
            };

            // 1. Ekstraksi NIK (prioritaskan hasil strip NIK 16 digit dari Pass 2)
            const stripNikMatch = text.match(/NIK_STRIP\s*[:\.\-]?\s*(\d{12,16})/i);
            if (stripNikMatch) {
                result.nik = stripNikMatch[1];
            }
            const nikMatch = text.match(/NIK\s*[:\.\-=\s]?\s*([0-9\sIlOoBb]{10,20})/i);
            if (!result.nik && nikMatch) {
                let cleanedNik = nikMatch[1]
                    .replace(/\s+/g, '')
                    .replace(/[Oo]/g, '0')
                    .replace(/[Il]/g, '1')
                    .replace(/[Bb]/g, '8')
                    .replace(/[^0-9]/g, '');
                if (cleanedNik.length >= 10 && cleanedNik.length <= 16) {
                    result.nik = cleanedNik;
                }
            }
            if (!result.nik) {
                const batamNikMatch = text.match(/\b(2171\d{8,12}|\d{16}|\d{12})\b/);
                if (batamNikMatch) {
                    result.nik = batamNikMatch[1];
                }
            }

            // 2. Ekstraksi Nama (toleran terhadap noise label Nama/Nara/Nera)
            const namaMatch = text.match(/(?:Nama|Nara|Nera|Neme)\s*[:\.\-=\s]*([A-Za-z][A-Za-z\s\.\,\'\-]{2,})/i);
            if (namaMatch) {
                let rawName = namaMatch[1].split('\n')[0].trim();
                rawName = rawName.replace(/(Tempat|Tgl|Tempal|Lahir|Jenis|Kelamin|Gol|Darah).*/i, '').trim();
                rawName = rawName.replace(/^[\W_]+|[\W_]+$/g, '').trim();
                if (rawName.length >= 3) {
                    result.nama = toTitleCase(rawName);
                }
            }

            // 3. Ekstraksi Tempat & Tanggal Lahir
            const ttlMatch = text.match(/(?:Tempat\/?Tgl\s*Lahir|Tempat\/?Tanggal\s*Lahir|Tempal\s*Tgi?\s*lahir|Tempat\s*Lahir)\s*[:\.\-=\s]*(.+)/i);
            if (ttlMatch) {
                const ttlLine = ttlMatch[1].split('\n')[0].trim();
                const dateMatch = ttlLine.match(/(\d{1,2})[-/\. ](\d{1,2}|[A-Za-z]+)[-/\. ](\d{4})/);
                if (dateMatch) {
                    const day = dateMatch[1].padStart(2, '0');
                    let month = dateMatch[2];
                    const year = dateMatch[3];

                    const monthsMap = {
                        'januari': '01', 'februari': '02', 'maret': '03', 'april': '04',
                        'mei': '05', 'juni': '06', 'juli': '07', 'agustus': '08',
                        'september': '09', 'oktober': '10', 'november': '11', 'desember': '12',
                        'jan': '01', 'feb': '02', 'mar': '03', 'apr': '04', 'may': '05',
                        'jun': '06', 'jul': '07', 'aug': '08', 'sep': '09', 'oct': '10', 'nov': '11', 'dec': '12'
                    };

                    if (isNaN(month)) {
                        month = monthsMap[month.toLowerCase()] || '01';
                    } else {
                        month = month.padStart(2, '0');
                    }

                    result.tanggal_lahir = `${year}-${month}-${day}`;

                    let rawPlace = ttlLine.substring(0, ttlLine.indexOf(dateMatch[0])).replace(/[:\,\.\-=]/g, '').trim();
                    if (rawPlace) {
                        result.tempat_lahir = toTitleCase(rawPlace);
                    }
                } else {
                    result.tempat_lahir = toTitleCase(ttlLine.replace(/[:\,\.\-=]/g, '').trim());
                }
            }

            if (!result.tempat_lahir && /BATAM/i.test(text)) {
                result.tempat_lahir = 'Batam';
            }

            // 4. Ekstraksi Jenis Kelamin
            const jkMatch = text.match(/(?:Jenis|Jeris)\s*ke?lamin\s*[:\.\-=\s]*(.+)/i);
            if (jkMatch) {
                const jkLine = jkMatch[1].toUpperCase();
                if (jkLine.includes('LAKI') || jkLine.includes('LAKH') || jkLine.includes('PRIA')) {
                    result.jenis_kelamin = 'Laki-laki';
                } else if (jkLine.includes('PEREMPUAN') || jkLine.includes('WANITA')) {
                    result.jenis_kelamin = 'Perempuan';
                }
            } else {
                if (/\bLAKI[\s\-]*LAKI\b|\bLAKHAKI\b/i.test(text)) result.jenis_kelamin = 'Laki-laki';
                else if (/\bPEREMPUAN\b/i.test(text)) result.jenis_kelamin = 'Perempuan';
            }

            // 5. Ekstraksi Kecamatan (toleran spasi hilang seperti BATAMKOTA)
            const kecMatch = text.match(/Kecamatan\s*[:\.\-=\s]*(.+)/i);
            if (kecMatch) {
                const kecLine = kecMatch[1].split('\n')[0].trim().toUpperCase().replace(/\s+/g, '');
                for (const kec of batamKecamatans) {
                    if (kecLine.includes(kec.toUpperCase().replace(/\s+/g, ''))) {
                        result.kecamatan = kec;
                        break;
                    }
                }
            }
            if (!result.kecamatan) {
                const flatText = text.toUpperCase().replace(/\s+/g, '');
                for (const kec of batamKecamatans) {
                    if (flatText.includes(kec.toUpperCase().replace(/\s+/g, ''))) {
                        result.kecamatan = kec;
                        break;
                    }
                }
            }

            // 6. Ekstraksi Kelurahan / Desa
            const kelMatch = text.match(/(?:Kel\/?Desa|Kelurahan|Desa)\s*[:\.\-=\s]*(.+)/i);
            if (kelMatch) {
                let rawKel = kelMatch[1].split('\n')[0].trim().replace(/[:\.\-=_—\d]+/g, ' ').trim();
                rawKel = rawKel.replace(/(Kecamatan|Agama|Status).*/i, '').trim();
                if (rawKel.length >= 3) {
                    result.kelurahan = toTitleCase(rawKel);
                }
            }

            // 7. Ekstraksi Alamat & RT/RW
            const almtMatch = text.match(/Alamat\s*[:\.\-=\s]*(.+)/i);
            const rtrwMatch = text.match(/RT\/?RW\s*[:\.\-=\s]*([0-9\/\s\-]+)/i);

            let rawAlamat = almtMatch ? almtMatch[1].split('\n')[0].trim() : '';
            rawAlamat = rawAlamat.replace(/(RT|RW|Kel|Desa|Kecamatan|Agama).*/i, '').replace(/[_=—]+/g, ' ').trim();
            let rtrw = rtrwMatch ? rtrwMatch[1].replace(/[^0-9\/]/g, '').trim() : '';

            let parts = [];
            if (rawAlamat && rawAlamat.length > 2) parts.push(toTitleCase(rawAlamat));
            if (rtrw && rtrw.length >= 3) parts.push(`RT/RW ${rtrw}`);
            if (result.kelurahan && !rawAlamat.toLowerCase().includes(result.kelurahan.toLowerCase())) {
                parts.push(`Kel. ${result.kelurahan}`);
            }

            if (parts.length > 0) {
                result.alamat_lengkap = parts.join(', ');
            }

            return result;
        }

        function applyOcrDataToForm(data, rawText, file) {
            const promptArea = document.getElementById('ocr_prompt_area');
            const loadingArea = document.getElementById('ocr_loading_area');
            const successArea = document.getElementById('ocr_success_area');
            const chipsContainer = document.getElementById('ocr_extracted_chips');
            const summaryText = document.getElementById('ocr_summary_text');
            const rawTextEl = document.getElementById('ocr_raw_text');

            loadingArea.classList.add('hidden');
            successArea.classList.remove('hidden');

            // Set raw OCR text
            if (rawTextEl) rawTextEl.textContent = rawText;

            // Save JSON to hidden input
            const inputOcrData = document.getElementById('input_ocr_data');
            if (inputOcrData) {
                inputOcrData.value = JSON.stringify({
                    extracted: data,
                    raw: rawText.substring(0, 500),
                    processed_at: new Date().toISOString()
                });
            }

            // Auto-fill form fields and build chips
            chipsContainer.innerHTML = '';
            let filledCount = 0;

            function fillField(id, val, labelName) {
                const el = document.getElementById(id);
                if (el && val) {
                    el.value = val;
                    el.classList.add('ring-2', 'ring-emerald-500', 'bg-emerald-50/40');
                    el.classList.remove('border-red-500');

                    // Add badge to label if not exists
                    const parent = el.closest('div');
                    if (parent) {
                        const lbl = parent.querySelector('label');
                        if (lbl && !lbl.querySelector('.ocr-tag')) {
                            const badge = document.createElement('span');
                            badge.className = 'ocr-tag text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-full ml-1.5 inline-block';
                            badge.textContent = '✓ Terisi via OCR';
                            lbl.appendChild(badge);
                        }
                    }

                    // Add chip
                    const chip = document.createElement('div');
                    chip.className = 'flex items-center gap-1.5 p-1.5 px-2 bg-neutral-900/90 rounded-lg border border-neutral-700 text-gray-200';
                    chip.innerHTML = `<span class="text-emerald-400 font-bold shrink-0">✓ ${labelName}:</span> <span class="truncate font-semibold">${val}</span>`;
                    chipsContainer.appendChild(chip);

                    filledCount++;
                }
            }

            if (data.nik) fillField('input_nik', data.nik, 'NIK');
            if (data.nama) fillField('input_nama_lengkap', data.nama, 'Nama');
            if (data.tempat_lahir) fillField('input_tempat_lahir', data.tempat_lahir, 'Tempat Lahir');
            if (data.tanggal_lahir) fillField('input_tanggal_lahir', data.tanggal_lahir, 'Tanggal Lahir');
            if (data.jenis_kelamin) fillField('input_jenis_kelamin', data.jenis_kelamin, 'Jenis Kelamin');
            if (data.kecamatan) fillField('input_kecamatan', data.kecamatan, 'Kecamatan');
            if (data.kelurahan) fillField('input_kelurahan', data.kelurahan, 'Kelurahan');
            if (data.alamat_lengkap) fillField('input_alamat_lengkap', data.alamat_lengkap, 'Alamat');

            summaryText.textContent = `Berhasil mengekstrak ${filledCount} informasi dari e-KTP Anda dan disalin ke formulir.`;

            // Sync file to Step 2 input
            syncFileToStep2(file);
        }

        function syncFileToStep2(file) {
            const fileKtpInput = document.getElementById('file_ktp');
            if (fileKtpInput) {
                try {
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    fileKtpInput.files = dt.files;
                    handleFilePreview('file_ktp', 'preview_ktp');
                } catch (e) {
                    console.warn('DataTransfer sync warning:', e);
                }
            }
        }

        function resetOcrScan(event) {
            if (event) event.stopPropagation();
            const input = document.getElementById('ocr_ktp_input');
            if (input) input.value = '';

            document.getElementById('ocr_loading_area').classList.add('hidden');
            document.getElementById('ocr_success_area').classList.add('hidden');
            document.getElementById('ocr_prompt_area').classList.remove('hidden');
            document.getElementById('ocr_debug_box').classList.add('hidden');
        }

        function toggleOcrDebug(event) {
            if (event) event.stopPropagation();
            const box = document.getElementById('ocr_debug_box');
            if (box) box.classList.toggle('hidden');
        }

        function toTitleCase(str) {
            if (!str) return '';
            return str.toLowerCase().replace(/(?:^|\s|\/|\-)\w/g, function(match) {
                return match.toUpperCase();
            });
        }

        // ==============================================================
        // OCR EKSTRAKSI NILAI RAPOR / TRANSKRIP / UTBK
        // ==============================================================

        function parseAcademicScore(text) {
            console.log('Raw Academic OCR Text:', text);
            if (!text) return null;

            // 1. Cek pola berlabel eksplisit (Rata-rata / IPK / Skor UTBK)
            const labeledMatch = text.match(/(?:Nilai\s*Rata[\s\-]*rata|Rata[\s\-]*rata\s*Nilai|Rata[\s\-]*rata|Rata2|Rerata|Indeks\s*Prestasi\s*Kumulatif|Indeks\s*Prestasi|IPK|Skor\s*UTBK|Nilai\s*Akhir|Nilai\s*Ujian|Skor\s*Total|Nilai\s*Total)\s*[:=\.\-]?\s*([0-9]{1,3}(?:[\.,][0-9]{1,2})?)/i);
            if (labeledMatch && labeledMatch[1]) {
                let score = parseFloat(labeledMatch[1].replace(',', '.'));
                if (!isNaN(score) && score > 0 && score <= 999.99) {
                    return score.toFixed(2);
                }
            }

            // 2. Cek pola skor UTBK-SNBT (350.00 - 900.00)
            const utbkMatch = text.match(/\b([3-8][0-9]{2}(?:[\.,][0-9]{1,2})?)\b/);
            if (utbkMatch && utbkMatch[1]) {
                let score = parseFloat(utbkMatch[1].replace(',', '.'));
                if (!isNaN(score) && score >= 350 && score <= 900) {
                    return score.toFixed(2);
                }
            }

            // 2. Cek pola angka IPK perguruan tinggi (2.00 - 4.00)
            const ipkMatch = text.match(/\b([23][\.,][0-9]{2}|4[\.,]00)\b/);
            if (ipkMatch && ipkMatch[1]) {
                let score = parseFloat(ipkMatch[1].replace(',', '.'));
                if (!isNaN(score) && score >= 2.0 && score <= 4.0) {
                    return score.toFixed(2);
                }
            }

            // 3. Cek pola nilai rapor SMA skala 100 (70.00 - 99.99 atau puluhan bulat)
            const raporMatch = text.match(/\b(8[0-9][\.,][0-9]{1,2}|9[0-9][\.,][0-9]{1,2}|7[5-9][\.,][0-9]{1,2}|8[0-9]|9[0-9]|7[5-9])\b/);
            if (raporMatch && raporMatch[1]) {
                let score = parseFloat(raporMatch[1].replace(',', '.'));
                if (!isNaN(score) && score >= 70 && score <= 100) {
                    return score.toFixed(2);
                }
            }

            return null;
        }

        async function runOcrAcademic(file, onProgress, onSuccess, onError) {
            try {
                if (typeof Tesseract === 'undefined') {
                    throw new Error('Engine Tesseract.js belum siap.');
                }

                if (onProgress) onProgress('Menyiapkan engine OCR untuk berkas nilai...');

                const worker = await Tesseract.createWorker(['ind', 'eng'], 1, {
                    logger: m => {
                        if (m.status === 'recognizing text' && onProgress) {
                            const p = Math.round(m.progress * 100);
                            onProgress(`Menganalisis tabel nilai rapor (${p}%)...`);
                        }
                    }
                });

                const ret = await worker.recognize(file);
                await worker.terminate();

                const score = parseAcademicScore(ret.data.text);
                if (onSuccess) onSuccess(score, ret.data.text);
            } catch (err) {
                console.error('Academic OCR error:', err);
                if (onError) onError(err);
            }
        }

        // Quick Scan dari Step 1
        function handleQuickAcademicOcr(input) {
            if (!input.files || !input.files[0]) return;
            const file = input.files[0];
            const statusEl = document.getElementById('quick_academic_ocr_status');
            const ipkInput = document.getElementById('input_ipk_nilai');

            statusEl.classList.remove('hidden');
            statusEl.innerHTML = `
                <div class="inline-flex items-center gap-2 p-2 bg-emerald-50 border border-emerald-300 rounded-xl text-emerald-800 font-medium">
                    <svg class="w-4 h-4 animate-spin text-emerald-600 shrink-0" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span id="quick_ocr_text">Sedang memproses OCR rapor/transkrip...</span>
                </div>
            `;

            runOcrAcademic(file,
                (msg) => {
                    const txt = document.getElementById('quick_ocr_text');
                    if (txt) txt.textContent = msg;
                },
                (score, rawText) => {
                    if (score) {
                        ipkInput.value = score;
                        ipkInput.classList.add('ring-2', 'ring-emerald-500', 'bg-emerald-50/50');
                        statusEl.innerHTML = `
                            <div class="p-2 bg-emerald-100/80 border border-emerald-400 rounded-xl text-emerald-900 font-bold flex items-center justify-between gap-2">
                                <span>✓ Berhasil mendeteksi nilai rapor: <strong class="text-emerald-700 text-sm">${score}</strong></span>
                                <span class="text-[10px] text-emerald-700 font-normal">Tersinkron ke dokumen</span>
                            </div>
                        `;
                    } else {
                        statusEl.innerHTML = `
                            <div class="p-2 bg-amber-50 border border-amber-300 rounded-xl text-amber-900 text-[11px]">
                                ⚠️ Dokumen berhasil dibaca namun nilai rata-rata tidak ditemukan dengan tegas. Silakan isi angka nilai secara manual.
                            </div>
                        `;
                    }

                    // Sinkronkan berkas ke input step 2 jika formatnya sesuai dengan accept input tujuan
                    const fileRaportInput = document.getElementById('file_raport');
                    const fileUtbkInput = document.getElementById('file_utbk');
                    const targetInput = fileRaportInput || fileUtbkInput;
                    if (targetInput) {
                        const fileExt = '.' + (file.name.split('.').pop() || '').toLowerCase();
                        const acceptList = (targetInput.getAttribute('accept') || '').toLowerCase().split(',').map(s => s.trim()).filter(Boolean);
                        if (acceptList.length === 0 || acceptList.includes(fileExt)) {
                            try {
                                const dt = new DataTransfer();
                                dt.items.add(file);
                                targetInput.files = dt.files;
                                const previewId = targetInput.id === 'file_raport' ? 'preview_raport' : 'preview_utbk';
                                handleFilePreview(targetInput.id, previewId);
                            } catch (e) {
                                console.warn('Sync academic file warning:', e);
                            }
                        }
                    }
                },
                (err) => {
                    statusEl.innerHTML = `
                        <div class="p-2 bg-red-50 border border-red-300 rounded-xl text-red-800 text-[11px]">
                            Gagal mengekstrak teks rapor. Pastikan foto jelas dan terang.
                        </div>
                    `;
                }
            );
        }

        // Upload Berkas Akademik pada Step 2
        function handleAcademicFileInput(input, previewId, type) {
            handleFilePreview(input.id, previewId);

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const preview = document.getElementById(previewId);

                // Jika format gambar, otomatis jalankan ekstraksi nilai OCR
                if (file.type && file.type.startsWith('image/')) {
                    const originalHtml = preview.innerHTML;
                    const ocrBadge = document.createElement('div');
                    ocrBadge.id = `${input.id}_ocr_indicator`;
                    ocrBadge.className = 'mt-2 inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-100 border border-emerald-300 text-emerald-900 text-xs font-semibold';
                    ocrBadge.innerHTML = `
                        <svg class="w-3.5 h-3.5 animate-spin text-emerald-700 shrink-0" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span id="${input.id}_ocr_text">AI OCR sedang menganalisis nilai pada scan...</span>
                    `;
                    preview.appendChild(ocrBadge);

                    runOcrAcademic(file,
                        (msg) => {
                            const txt = document.getElementById(`${input.id}_ocr_text`);
                            if (txt) txt.textContent = msg;
                        },
                        (score) => {
                            const badge = document.getElementById(`${input.id}_ocr_indicator`);
                            if (score) {
                                const ipkInput = document.getElementById('input_ipk_nilai');
                                if (ipkInput) {
                                    ipkInput.value = score;
                                    ipkInput.classList.add('ring-2', 'ring-emerald-500', 'bg-emerald-50/50');
                                }
                                if (badge) {
                                    badge.className = 'mt-2 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-emerald-700 text-white text-xs font-extrabold shadow-sm';
                                    badge.innerHTML = `<span>✓ Nilai Terdeteksi AI OCR: <strong class="underline">${score}</strong> (Disinkronkan otomatis)</span>`;
                                }
                            } else if (badge) {
                                badge.className = 'mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-gray-200 text-gray-700 text-[11px] font-medium';
                                badge.innerHTML = `<span>Scan terbaca (Nilai dapat diisi manual jika belum terdeteksi)</span>`;
                            }
                        },
                        () => {
                            const badge = document.getElementById(`${input.id}_ocr_indicator`);
                            if (badge) badge.remove();
                        }
                    );
                }
            }
        }
    </script>
</body>
</html>
