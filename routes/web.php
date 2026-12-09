<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\PengajuanController;
use App\Models\BeasiswaProgram;
use App\Models\Pengajuan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ─── Public Routes ────────────────────────────────────────────────────
Route::get('/', function () {
    BeasiswaProgram::ensureDefaults();
    $programs = BeasiswaProgram::orderBy('id')->get();
    $totalKuota = $programs->sum('kuota');
    return view('welcome', compact('programs', 'totalKuota'));
})->name('home');

Route::get('/lacak', function (Request $request) {
    $q = trim((string) $request->query('q', ''));
    if ($q === '') {
        return response()->json(['found' => false, 'message' => 'Masukkan nomor registrasi atau NIK terlebih dahulu.'], 422);
    }

    $pengajuan = Pengajuan::with('program')
        ->where('nomor_registrasi', $q)
        ->orWhere('nik', preg_replace('/[^0-9]/', '', $q))
        ->latest()
        ->first();

    if (!$pengajuan) {
        return response()->json(['found' => false, 'message' => 'Data pengajuan tidak ditemukan. Periksa kembali nomor registrasi atau NIK Anda.'], 404);
    }

    return response()->json([
        'found'            => true,
        'nomor_registrasi' => $pengajuan->nomor_registrasi,
        'program'          => $pengajuan->programLabel(),
        'jalur'            => $pengajuan->jalur,
        'status'           => $pengajuan->status,
        'status_label'     => $pengajuan->statusLabel(),
        'catatan'          => $pengajuan->catatan,
        'updated_at'       => $pengajuan->updated_at?->format('d M Y, H:i') . ' WIB',
    ]);
})->name('lacak.berkas');

Route::get('/bantuan', function () {
    BeasiswaProgram::ensureDefaults();
    $programs = BeasiswaProgram::orderBy('id')->get();
    return view('bantuan', compact('programs'));
})->name('bantuan');

// ─── Auth Routes (hanya untuk guest) ─────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);

    Route::get('/pegawai/login', [AuthController::class, 'showPegawaiLogin'])->name('pegawai.login');
    Route::post('/pegawai/login', [AuthController::class, 'pegawaiLogin'])->middleware('throttle:6,1')->name('pegawai.login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);

    // Google OAuth
    Route::get('/auth/google',          [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});

// ─── Protected Routes (Pemohon / Masyarakat) ─────────────────────────
Route::middleware(['auth', 'role:pemohon'])->group(function () {
    Route::get('/dashboard', function () {
        BeasiswaProgram::ensureDefaults();
        $programs = BeasiswaProgram::orderBy('id')->get();
        $latestPengajuan = auth()->user()->latestPengajuan;
        $riwayatPengajuans = auth()->user()->pengajuans()->with('program')->latest()->get();
        return view('dashboard', compact('latestPengajuan', 'riwayatPengajuans', 'programs'));
    })->name('dashboard');

    Route::get('/pengajuan', [PengajuanController::class, 'index'])->name('pengajuan.index');
    Route::get('/pengajuan/{jalur}', [PengajuanController::class, 'form'])->name('pengajuan.form');
    Route::post('/pengajuan/{jalur}', [PengajuanController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}/sukses', [PengajuanController::class, 'sukses'])->name('pengajuan.sukses');
    Route::get('/pengajuan/{id}/perbaikan', [PengajuanController::class, 'editPerbaikan'])->name('pengajuan.perbaikan');
    Route::post('/pengajuan/{id}/perbaikan', [PengajuanController::class, 'updatePerbaikan'])->name('pengajuan.perbaikan.update');
});

// ─── Pegawai Routes (Pemisahan Hak Akses Ketat per Role) ─────────────
Route::middleware(['auth', 'role:admin,verifikator,pimpinan'])->prefix('pegawai')->name('pegawai.')->group(function () {
    Route::get('/dashboard', [PegawaiController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengajuan/{id}', [PegawaiController::class, 'show'])->name('pengajuan.show');
    Route::get('/data-eksternal', [PegawaiController::class, 'dataEksternal'])->name('data-eksternal');

    // Khusus VERIFIKATOR: Verifikasi berkas, kembalikan revisi, atau tolak
    Route::middleware('role:verifikator')->group(function () {
        Route::post('/pengajuan/{id}/teruskan', [PegawaiController::class, 'teruskan'])->name('pengajuan.teruskan');
        Route::post('/pengajuan/{id}/kembalikan', [PegawaiController::class, 'kembalikan'])->name('pengajuan.kembalikan');
        Route::post('/pengajuan/{id}/tolak', [PegawaiController::class, 'tolak'])->name('pengajuan.tolak');
    });

    // Khusus PIMPINAN (Pengambil Keputusan): ACC / Tolak Final
    Route::middleware('role:pimpinan')->group(function () {
        Route::post('/pengajuan/{id}/putuskan', [PegawaiController::class, 'putuskan'])->name('pengajuan.putuskan');
    });

    // Khusus ADMIN: Kelola Data Eksternal, Program Beasiswa, dan Akun Pengguna
    Route::middleware('role:admin')->group(function () {
        Route::post('/data-eksternal/import', [PegawaiController::class, 'importDataEksternal'])->name('data-eksternal.import');
        Route::post('/data-eksternal/store', [PegawaiController::class, 'storeDataEksternal'])->name('data-eksternal.store');
        Route::put('/data-eksternal/{type}/{id}', [PegawaiController::class, 'updateDataEksternal'])->name('data-eksternal.update');
        Route::delete('/data-eksternal/{type}/{id}', [PegawaiController::class, 'deleteDataEksternal'])->name('data-eksternal.delete');
        Route::get('/data-eksternal/template/{type}', [PegawaiController::class, 'downloadTemplate'])->name('data-eksternal.template');

        Route::get('/beasiswa', [PegawaiController::class, 'beasiswaIndex'])->name('beasiswa.index');
        Route::put('/beasiswa/{id}', [PegawaiController::class, 'beasiswaUpdate'])->name('beasiswa.update');

        Route::get('/users', [PegawaiController::class, 'usersIndex'])->name('users.index');
        Route::post('/users', [PegawaiController::class, 'usersStore'])->name('users.store');
        Route::put('/users/{id}', [PegawaiController::class, 'usersUpdate'])->name('users.update');
        Route::post('/users/{id}/toggle', [PegawaiController::class, 'usersToggle'])->name('users.toggle');
        Route::delete('/users/{id}', [PegawaiController::class, 'usersDelete'])->name('users.delete');
    });
});

Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Protected File Serving (dokumen dari storage, bukan public) ───────
Route::middleware('auth')->get('/file/{path}', function (string $path) {
    $fullPath = storage_path('app/' . $path);
    if (!file_exists($fullPath)) {
        $fullPath = public_path($path);
        if (!file_exists($fullPath)) {
            abort(404);
        }
    }

    $user = auth()->user();
    if ($user->role === 'pemohon') {
        $ownsFile = Pengajuan::where('user_id', $user->id)
            ->get()
            ->contains(fn ($p) => $p->ownsFilePath($path));

        if (!$ownsFile) {
            abort(403);
        }
    }

    return response()->file($fullPath);
})->where('path', '.*')->name('file.serve');
