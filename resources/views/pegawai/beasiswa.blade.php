<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Program Beasiswa - BATAM EDU-GOV AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css')
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="min-h-screen bg-[#F8F9FA] text-gray-900 antialiased flex flex-col">

    <x-pegawai-header />

    <main class="mx-auto max-w-7xl w-full px-6 py-8 flex-1 space-y-6">
        @if (session('success'))
            <div class="rounded-2xl border border-green-200 bg-green-50 p-4 text-xs font-semibold text-green-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="rounded-3xl bg-gradient-to-r from-slate-900 via-neutral-900 to-black p-6 sm:p-8 text-white shadow-xl border border-neutral-800 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="space-y-1.5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-purple-500/20 text-purple-300 border border-purple-500/30">
                    Modul Administrator &bull; Perwako Batam No. 5 & 6 Tahun 2026
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Manajemen 3 Program Beasiswa Pendidikan Tinggi</h1>
                <p class="text-xs text-gray-300 max-w-2xl">Atur nama program, pagu nominal, kuota/slot penerima, jadwal tanggal buka-tutup pengajuan, persyaratan, serta daftar dokumen wajib/opsional untuk masing-masing jenis bantuan.</p>
            </div>
            <div class="p-4 rounded-2xl bg-white/5 border border-white/10 text-center shrink-0">
                <p class="text-2xl font-black text-emerald-400 font-mono">{{ $programs->sum(fn($p) => $p->sisaSlot()) }} / {{ $programs->sum('kuota') }}</p>
                <p class="text-[10px] text-gray-400 uppercase font-bold">Total Sisa Slot Tersedia</p>
            </div>
        </div>

        <div class="space-y-6">
            @foreach($programs as $program)
                @php
                    $terpakai = $program->slotTerpakai();
                    $sisa = $program->sisaSlot();
                    $schemaGroups = $program->getDocumentSchemaGroups();
                    $allDocs = array_merge($schemaGroups['biodata'], $schemaGroups['berkas']);
                @endphp
                <div class="bg-white rounded-3xl border border-gray-200 p-6 sm:p-8 shadow-sm">
                    <form action="{{ route('pegawai.beasiswa.update', $program->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="update_doc_flags" value="1">

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-100 pb-4">
                            <div class="flex items-center gap-3">
                                <span class="px-3 py-1 rounded-xl text-xs font-black uppercase border
                                    @if($program->warna === 'green') bg-green-50 text-green-800 border-green-200
                                    @elseif($program->warna === 'blue') bg-blue-50 text-blue-800 border-blue-200
                                    @else bg-amber-50 text-amber-800 border-amber-200 @endif">
                                    {{ $program->kode }}
                                </span>
                                <div>
                                    <h2 class="text-lg font-extrabold text-gray-900">{{ $program->nama_program }}</h2>
                                    <p class="text-xs text-gray-500">Status Pendaftaran: <strong class="{{ $program->isOpen() ? 'text-emerald-700' : 'text-red-600' }}">{{ $program->statusPendaftaranLabel() }}</strong> &bull; Slot Terpakai: <strong>{{ $terpakai }}</strong> &bull; Sisa Slot: <strong>{{ $sisa }}</strong></p>
                                </div>
                            </div>

                            <label class="inline-flex items-center gap-2 cursor-pointer bg-gray-50 border border-gray-200 px-3.5 py-2 rounded-xl">
                                <input type="checkbox" name="is_active" value="1" @checked($program->is_active) class="w-4 h-4 text-[#166534] rounded">
                                <span class="text-xs font-bold text-gray-700">Program Aktif Dibuka</span>
                            </label>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-xs">
                            <div class="md:col-span-2">
                                <label class="block font-bold text-gray-700 uppercase mb-1">Nama Program Beasiswa</label>
                                <input type="text" name="nama_program" value="{{ $program->nama_program }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Nominal Bantuan</label>
                                <input type="text" name="nominal_bantuan" value="{{ $program->nominal_bantuan }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm font-semibold outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Kuota / Slot Total</label>
                                <input type="number" name="kuota" min="0" value="{{ $program->kuota }}" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-sm font-mono font-bold outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>

                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Subjudul / Jalur</label>
                                <input type="text" name="subjudul" value="{{ $program->subjudul }}" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Badge Kategori</label>
                                <input type="text" name="kategori_badge" value="{{ $program->kategori_badge }}" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Tanggal Buka Pengajuan</label>
                                <input type="date" name="tanggal_buka" value="{{ $program->tanggal_buka?->format('Y-m-d') }}" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                            <div>
                                <label class="block font-bold text-gray-700 uppercase mb-1">Tanggal Tutup Pengajuan</label>
                                <input type="date" name="tanggal_tutup" value="{{ $program->tanggal_tutup?->format('Y-m-d') }}" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:ring-2 focus:ring-[#166534]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-xs">
                            <div class="space-y-3">
                                <div>
                                    <label class="block font-bold text-gray-700 uppercase mb-1">Deskripsi Program</label>
                                    <textarea name="deskripsi" rows="3" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-xs outline-none focus:ring-2 focus:ring-[#166534]">{{ $program->deskripsi }}</textarea>
                                </div>
                                <div>
                                    <label class="block font-bold text-gray-700 uppercase mb-1">Daftar Persyaratan (1 baris = 1 poin)</label>
                                    <textarea name="persyaratan_text" rows="4" class="w-full bg-gray-50 border border-gray-300 rounded-xl p-3 text-xs outline-none focus:ring-2 focus:ring-[#166534]">{{ implode("\n", $program->persyaratan ?? []) }}</textarea>
                                </div>
                            </div>

                            <div class="space-y-2">
                                <label class="block font-bold text-gray-700 uppercase">Dokumen Persyaratan (Centang = Wajib diunggah)</label>
                                <div class="bg-gray-50 border border-gray-200 rounded-2xl p-4 space-y-2 max-h-64 overflow-y-auto">
                                    @foreach($allDocs as $doc)
                                        <label class="flex items-start gap-2.5 p-2 rounded-xl bg-white border border-gray-100 cursor-pointer hover:border-emerald-300">
                                            <input type="checkbox" name="required_docs[]" value="{{ $doc['name'] }}" @checked(!empty($doc['required'])) class="mt-0.5 w-4 h-4 text-[#166534] rounded">
                                            <div class="flex-1 min-w-0">
                                                <span class="font-bold text-gray-900 block">{{ $doc['label'] }}</span>
                                                <span class="text-[11px] text-gray-500">{{ $doc['format_label'] }} &bull; Maks {{ $doc['max_mb'] }}MB</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end pt-2 border-t border-gray-100">
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#166534] hover:bg-green-800 text-white font-extrabold text-xs shadow-sm transition-colors">
                                Simpan Pengaturan {{ $program->kode }}
                            </button>
                        </div>
                    </form>
                </div>
            @endforeach
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
        <p>&copy; 2026 Pemerintah Kota Batam &bull; Dinas Pendidikan &bull; Manajemen Program Beasiswa</p>
    </footer>
</body>
</html>
