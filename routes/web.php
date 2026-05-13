<?php

use App\Http\Controllers\Admin\AkunDitolakController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JenisSuratController;
use App\Http\Controllers\Admin\ManajemenAkunController;
use App\Http\Controllers\Admin\PengajuanAkunController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'check.status'])->group(function () {
    /*
    |--------------------------------------------------------------------------
    | User Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->middleware('role:user')
        ->name('user.dashboard');


    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])
                ->name('dashboard');

            /*
            |--------------------------------------------------------------------------
            | Kelola User - Pengajuan Akun
            |--------------------------------------------------------------------------
            */
            Route::get('/pengajuan-akun', [PengajuanAkunController::class, 'index'])
                ->name('pengajuan-akun.index');

            Route::get('/pengajuan-akun/{user}', [PengajuanAkunController::class, 'show'])
                ->name('pengajuan-akun.show');

            Route::patch('/pengajuan-akun/{user}/setujui', [PengajuanAkunController::class, 'setujui'])
                ->name('pengajuan-akun.setujui');

            Route::patch('/pengajuan-akun/{user}/tolak', [PengajuanAkunController::class, 'tolak'])
                ->name('pengajuan-akun.tolak');

            /*
            |--------------------------------------------------------------------------
            | Kelola User - Manajemen Akun
            |--------------------------------------------------------------------------
            */
            Route::resource('/manajemen-akun', ManajemenAkunController::class)
                ->parameters(['manajemen-akun' => 'user'])
                ->except(['show']);

            /*
            |--------------------------------------------------------------------------
            | Kelola User - Akun Ditolak
            |--------------------------------------------------------------------------
            */
            Route::get('/akun-ditolak', [AkunDitolakController::class, 'index'])
                ->name('akun-ditolak.index');

            Route::get('/akun-ditolak/{user}', [AkunDitolakController::class, 'show'])
                ->name('akun-ditolak.show');

            Route::patch('/akun-ditolak/{user}/aktifkan', [AkunDitolakController::class, 'aktifkan'])
                ->name('akun-ditolak.aktifkan');

            Route::delete('/akun-ditolak/{user}/hapus', [AkunDitolakController::class, 'hapus'])
                ->name('akun-ditolak.hapus');

            /*
            |--------------------------------------------------------------------------
            | Master Data - Jenis Surat
            |--------------------------------------------------------------------------
            */
            Route::resource('/jenis-surat', JenisSuratController::class);
        });

    /*
    |--------------------------------------------------------------------------
    | Profile Routes
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__ . '/auth.php';
