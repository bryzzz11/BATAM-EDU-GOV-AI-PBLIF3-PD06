<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Akun Pengguna - BATAM EDU-GOV AI</title>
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
        @if (session('error'))
            <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-xs font-semibold text-red-800">{{ session('error') }}</div>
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
                    Modul Administrator
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold">Manajemen Akun Pengguna & Pegawai</h1>
                <p class="text-xs text-gray-300 max-w-2xl">Kelola akun Pemohon (Masyarakat), Verifikator, Pengambil Keputusan (Pimpinan), dan Administrator Pemko Batam.</p>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center shrink-0">
                <div class="p-3 rounded-2xl bg-white/5 border border-white/10">
                    <p class="text-lg font-black text-emerald-400 font-mono">{{ $counts['pemohon'] }}</p>
                    <p class="text-[10px] text-gray-400 uppercase font-bold">Pemohon</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/5 border border-white/10">
                    <p class="text-lg font-black text-blue-400 font-mono">{{ $counts['verifikator'] }}</p>
                    <p class="text-[10px] text-gray-400 uppercase font-bold">Verifikator</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/5 border border-white/10">
                    <p class="text-lg font-black text-amber-400 font-mono">{{ $counts['pimpinan'] }}</p>
                    <p class="text-[10px] text-gray-400 uppercase font-bold">Pimpinan</p>
                </div>
                <div class="p-3 rounded-2xl bg-white/5 border border-white/10">
                    <p class="text-lg font-black text-purple-400 font-mono">{{ $counts['admin'] }}</p>
                    <p class="text-[10px] text-gray-400 uppercase font-bold">Admin</p>
                </div>
            </div>
        </div>

        <!-- Form Tambah Akun Baru -->
        <div class="bg-white rounded-3xl border border-gray-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-extrabold text-gray-900">Tambah Akun Pengguna / Pegawai Baru</h2>
            <form action="{{ route('pegawai.users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end text-xs">
                @csrf
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required placeholder="Nama lengkap" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-[#166534]">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Email *</label>
                    <input type="email" name="email" required placeholder="email@batam.go.id" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-[#166534]">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Role *</label>
                    <select name="role" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-[#166534]">
                        <option value="verifikator">Verifikator</option>
                        <option value="pimpinan">Pengambil Keputusan (Pimpinan)</option>
                        <option value="admin">Administrator</option>
                        <option value="pemohon">Pemohon / Masyarakat</option>
                    </select>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">ID ASN / Pegawai</label>
                    <input type="text" name="employee_id" placeholder="Opsional (VERIF002)" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2.5 font-mono outline-none focus:ring-2 focus:ring-[#166534]">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Kata Sandi *</label>
                    <input type="password" name="password" required minlength="8" placeholder="Min. 8 karakter" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2.5 outline-none focus:ring-2 focus:ring-[#166534]">
                </div>
                <div>
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-[#166534] hover:bg-green-800 text-white font-extrabold transition-colors">
                        + Buat Akun
                    </button>
                </div>
            </form>
        </div>

        <!-- Filter & Daftar Pengguna -->
        <div class="bg-white rounded-3xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <a href="{{ route('pegawai.users.index') }}" class="px-3 py-1.5 rounded-xl font-bold {{ !$roleFilter ? 'bg-gray-900 text-white' : 'bg-gray-100 text-gray-700' }}">Semua ({{ $counts['all'] }})</a>
                    <a href="{{ route('pegawai.users.index', ['role' => 'pemohon']) }}" class="px-3 py-1.5 rounded-xl font-bold {{ $roleFilter === 'pemohon' ? 'bg-emerald-700 text-white' : 'bg-gray-100 text-gray-700' }}">Pemohon</a>
                    <a href="{{ route('pegawai.users.index', ['role' => 'verifikator']) }}" class="px-3 py-1.5 rounded-xl font-bold {{ $roleFilter === 'verifikator' ? 'bg-blue-700 text-white' : 'bg-gray-100 text-gray-700' }}">Verifikator</a>
                    <a href="{{ route('pegawai.users.index', ['role' => 'pimpinan']) }}" class="px-3 py-1.5 rounded-xl font-bold {{ $roleFilter === 'pimpinan' ? 'bg-amber-600 text-white' : 'bg-gray-100 text-gray-700' }}">Pimpinan</a>
                    <a href="{{ route('pegawai.users.index', ['role' => 'admin']) }}" class="px-3 py-1.5 rounded-xl font-bold {{ $roleFilter === 'admin' ? 'bg-purple-700 text-white' : 'bg-gray-100 text-gray-700' }}">Admin</a>
                </div>

                <form action="{{ route('pegawai.users.index') }}" method="GET" class="flex items-center gap-2 text-xs">
                    @if($roleFilter)<input type="hidden" name="role" value="{{ $roleFilter }}">@endif
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, ID ASN..." class="bg-gray-50 border border-gray-300 rounded-xl px-3 py-2 w-56 outline-none focus:ring-2 focus:ring-[#166534]">
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-gray-900 text-white font-bold">Cari</button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 font-bold uppercase text-[10px]">
                            <th class="p-4 pl-6">Pengguna</th>
                            <th class="p-4">Role & ID ASN</th>
                            <th class="p-4">Metode Login</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 pr-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($users as $u)
                            <tr class="hover:bg-gray-50/80">
                                <td class="p-4 pl-6">
                                    <div class="font-bold text-gray-900">{{ $u->name }}</div>
                                    <div class="text-gray-500 font-mono text-[11px]">{{ $u->email }}</div>
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase
                                        @if($u->role === 'admin') bg-purple-100 text-purple-800
                                        @elseif($u->role === 'verifikator') bg-blue-100 text-blue-800
                                        @elseif($u->role === 'pimpinan') bg-amber-100 text-amber-800
                                        @else bg-emerald-100 text-emerald-800 @endif">
                                        {{ $u->role === 'pimpinan' ? 'Pimpinan' : ucfirst($u->role) }}
                                    </span>
                                    @if($u->employee_id)
                                        <span class="block font-mono text-[11px] text-gray-500 mt-1">{{ $u->employee_id }}</span>
                                    @endif
                                </td>
                                <td class="p-4 text-gray-600">
                                    {{ $u->google_id ? 'Google OAuth' : 'Email / Kata Sandi' }}
                                </td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold {{ $u->is_active !== false ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $u->is_active !== false ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="p-4 pr-6 text-right">
                                    @if($u->id !== Auth::id())
                                        <div class="inline-flex items-center gap-2">
                                            <button type="button"
                                                onclick="openEditUserModal({{ $u->id }}, @js($u->name), @js($u->email), @js($u->role), @js($u->employee_id ?? ''))"
                                                class="px-2.5 py-1.5 rounded-lg border border-gray-300 text-gray-700 hover:bg-gray-100 text-[11px] font-bold">
                                                Edit
                                            </button>
                                            <form action="{{ route('pegawai.users.toggle', $u->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg border text-[11px] font-bold {{ $u->is_active !== false ? 'border-amber-300 text-amber-800 hover:bg-amber-50' : 'border-green-300 text-green-800 hover:bg-green-50' }}">
                                                    {{ $u->is_active !== false ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                            <form action="{{ route('pegawai.users.delete', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-red-200 text-red-700 hover:bg-red-50 text-[11px] font-bold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-[11px] text-gray-400 italic">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-8 text-center text-gray-400">Tidak ada akun ditemukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($users->hasPages())
                <div class="p-4 border-t border-gray-100">{{ $users->links() }}</div>
            @endif
        </div>
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-xs text-gray-500">
        <p>&copy; 2026 Pemerintah Kota Batam &bull; Dinas Pendidikan &bull; Manajemen Akun</p>
    </footer>

    <!-- Modal Edit Akun -->
    <div id="modal-edit-user" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl border border-gray-200 max-w-md w-full p-6 space-y-4 shadow-2xl">
            <div class="flex items-center justify-between border-b border-gray-100 pb-3">
                <h3 class="text-base font-extrabold text-gray-900">Edit Akun Pengguna</h3>
                <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')" class="text-xs font-bold text-gray-500 hover:text-gray-900">Tutup</button>
            </div>
            <form id="form-edit-user" method="POST" class="space-y-3 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_user_name" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2">
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Email</label>
                    <input type="email" name="email" id="edit_user_email" required class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">Role</label>
                        <select name="role" id="edit_user_role" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2">
                            <option value="pemohon">Pemohon</option>
                            <option value="verifikator">Verifikator</option>
                            <option value="pimpinan">Pimpinan</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-bold text-gray-700 uppercase mb-1">ID ASN / Pegawai</label>
                        <input type="text" name="employee_id" id="edit_user_employee_id" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2 font-mono">
                    </div>
                </div>
                <div>
                    <label class="block font-bold text-gray-700 uppercase mb-1">Kata Sandi Baru (Kosongkan jika tidak diubah)</label>
                    <input type="password" name="password" minlength="8" placeholder="Minimal 8 karakter" class="w-full bg-gray-50 border border-gray-300 rounded-xl px-3 py-2">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="document.getElementById('modal-edit-user').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-gray-300 font-bold">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-[#166534] text-white font-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditUserModal(id, name, email, role, employeeId) {
            document.getElementById('form-edit-user').action = `{{ url('/pegawai/users') }}/${id}`;
            document.getElementById('edit_user_name').value = name;
            document.getElementById('edit_user_email').value = email;
            document.getElementById('edit_user_role').value = role;
            document.getElementById('edit_user_employee_id').value = employeeId || '';
            document.getElementById('modal-edit-user').classList.remove('hidden');
        }
    </script>
</body>
</html>
