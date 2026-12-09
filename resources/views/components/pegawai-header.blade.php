@php
    $user = Auth::user();
    $role = $user->role;
@endphp

<header class="bg-black text-white border-b border-neutral-800 sticky top-0 z-30 shadow-md">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-6 py-3.5">
        <div class="flex items-center gap-4">
            <a href="{{ route('pegawai.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('Lambang_Kota_Batam.png') }}" alt="Lambang Kota Batam" class="h-9 w-9 object-contain">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="text-[10px] font-extrabold uppercase tracking-widest text-emerald-400">Pemerintah Kota Batam</span>
                        <span class="px-2 py-0.5 rounded-full text-[9px] font-extrabold bg-neutral-800 text-gray-300 border border-neutral-700">PBLIF3-PD06</span>
                    </div>
                    <p class="font-extrabold text-sm tracking-tight text-white">BATAM EDU-GOV AI &bull; Panel Pegawai</p>
                </div>
            </a>
        </div>

        <nav class="flex flex-wrap items-center gap-2">
            <a href="{{ route('pegawai.dashboard') }}" class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors {{ request()->routeIs('pegawai.dashboard') || request()->routeIs('pegawai.pengajuan.show') ? 'border-emerald-600 bg-[#166534] text-white' : 'border-neutral-800 bg-neutral-900 hover:bg-neutral-800 text-gray-300' }}">
                Daftar Pengajuan
            </a>

            @if($role === 'admin')
                <a href="{{ route('pegawai.beasiswa.index') }}" class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors {{ request()->routeIs('pegawai.beasiswa.*') ? 'border-emerald-600 bg-[#166534] text-white' : 'border-neutral-800 bg-neutral-900 hover:bg-neutral-800 text-gray-300' }}">
                    Kelola Beasiswa
                </a>
                <a href="{{ route('pegawai.users.index') }}" class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors {{ request()->routeIs('pegawai.users.*') ? 'border-emerald-600 bg-[#166534] text-white' : 'border-neutral-800 bg-neutral-900 hover:bg-neutral-800 text-gray-300' }}">
                    Kelola Akun
                </a>
            @endif

            <a href="{{ route('pegawai.data-eksternal') }}" class="px-3 py-2 rounded-xl border text-xs font-bold transition-colors {{ request()->routeIs('pegawai.data-eksternal*') ? 'border-emerald-600 bg-[#166534] text-white' : 'border-neutral-800 bg-neutral-900 hover:bg-neutral-800 text-gray-300' }}">
                Data Eksternal
            </a>
        </nav>

        <div class="flex items-center gap-3">
            <div class="hidden sm:flex flex-col text-right">
                <span class="text-xs font-bold text-gray-200">{{ $user->name }}</span>
                <span class="text-[11px] font-medium text-emerald-400 font-mono">{{ $user->employee_id ?? $user->email }}</span>
            </div>

            <span class="px-3 py-1 rounded-xl text-xs font-extrabold uppercase tracking-wide border
                @if($role === 'admin') bg-purple-950 text-purple-300 border-purple-800/60
                @elseif($role === 'verifikator') bg-blue-950 text-blue-300 border-blue-800/60
                @else bg-emerald-950 text-emerald-300 border-emerald-800/60 @endif">
                {{ $role === 'pimpinan' ? 'Pengambil Keputusan' : ucfirst($role) }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center gap-1.5 rounded-xl border border-neutral-800 bg-neutral-900 px-3 py-2 text-xs font-bold text-gray-300 hover:text-red-400 hover:border-red-900/50 hover:bg-neutral-800 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span class="hidden sm:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</header>
