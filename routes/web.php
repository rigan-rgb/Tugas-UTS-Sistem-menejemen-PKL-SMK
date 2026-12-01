<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DudiController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\PenempatanController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('landing'));

Route::middleware(['guest', 'nocache'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware(['auth', 'nocache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    // Hanya admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('siswa', SiswaController::class)->except('show')->parameters(['siswa' => 'siswa']);
        Route::resource('dudi', DudiController::class)->except('show')->parameters(['dudi' => 'dudi']);
        Route::resource('penempatan', PenempatanController::class)->except(['show', 'index'])
            ->parameters(['penempatan' => 'penempatan']);
    });
    Route::get('/penempatan', [PenempatanController::class, 'index'])
        ->name('penempatan.index')->middleware('role:admin,guru');

    // Jurnal: siswa mengisi, guru/admin memverifikasi
    Route::middleware('role:siswa')->group(function () {
        Route::resource('jurnal', JurnalController::class)->except(['show', 'index'])
            ->parameters(['jurnal' => 'jurnal']);
    });
    Route::get('/jurnal', [JurnalController::class, 'index'])->name('jurnal.index');
    Route::get('/jurnal/{jurnal}/berkas', [JurnalController::class, 'berkas'])->name('jurnal.berkas');
    Route::patch('/jurnal/{jurnal}/verifikasi', [JurnalController::class, 'verifikasi'])
        ->name('jurnal.verifikasi')->middleware('role:admin,guru');

    // Pengajuan PKL: siswa mengajukan, admin menyetujui/menolak
    Route::get('/pengajuan', [PengajuanController::class, 'index'])
        ->name('pengajuan.index')->middleware('role:admin,siswa');
    Route::middleware('role:siswa')->group(function () {
        Route::get('/pengajuan/create', [PengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [PengajuanController::class, 'store'])->name('pengajuan.store');
        Route::patch('/pengajuan/{pengajuan}/batal', [PengajuanController::class, 'batal'])->name('pengajuan.batal');
    });
    Route::middleware('role:admin')->group(function () {
        Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
        Route::patch('/pengajuan/{pengajuan}/setujui', [PengajuanController::class, 'setujui'])->name('pengajuan.setujui');
        Route::patch('/pengajuan/{pengajuan}/tolak', [PengajuanController::class, 'tolak'])->name('pengajuan.tolak');
    });
});
