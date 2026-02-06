<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPengaduanController;
use App\Http\Controllers\Admin\PengaduanAdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC (USER)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicPengaduanController::class, 'beranda'])->name('public.beranda');

Route::get('/pengaduan', [PublicPengaduanController::class, 'buat'])->name('public.buat');
Route::post('/pengaduan', [PublicPengaduanController::class, 'simpan'])->name('public.simpan');

Route::get('/cek-status', [PublicPengaduanController::class, 'cekStatusForm'])->name('public.status.form');
Route::post('/cek-status', [PublicPengaduanController::class, 'cekStatus'])->name('public.status.cek');

Route::get('/status/{kode}', [PublicPengaduanController::class, 'statusDetail'])->name('public.status.detail');


/*
|--------------------------------------------------------------------------
| AUTH (BREEZE DEFAULT)
|--------------------------------------------------------------------------
| Breeze sudah inject route login/register lewat auth.php
*/
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // pintu masuk admin (kalau belum login, redirect ke /login oleh middleware)
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    })->name('home');

    //laporan
    Route::get('/laporan', function () {
    return view('admin.reports');
    })->name('reports');


    // alias login admin (opsional, biar enak diingat)
    Route::get('/login', function () {
        return redirect('/login');
    })->name('login');

    // semua halaman admin wajib login
    Route::middleware('auth')->group(function () {

        Route::get('/dashboard', [PengaduanAdminController::class, 'dashboard'])->name('dashboard');

        Route::get('/pengaduan', [PengaduanAdminController::class, 'index'])->name('pengaduan.index');
        Route::get('/pengaduan/{id}', [PengaduanAdminController::class, 'show'])->name('pengaduan.show');

        Route::patch('/pengaduan/{id}/status', [PengaduanAdminController::class, 'updateStatus'])->name('pengaduan.status');

        Route::delete('/pengaduan/{id}', [PengaduanAdminController::class, 'destroy'])->name('pengaduan.destroy');
        Route::delete('/pengaduan', [PengaduanAdminController::class, 'bulkDestroy'])->name('pengaduan.bulkDestroy');  
        Route::post('/notifications/read-all', [\App\Http\Controllers\Admin\NotificationController::class, 'readAll'])
  ->name('notifications.readAll');
      
    });

    Route::get('/pengaduan/export/csv', [PengaduanAdminController::class, 'exportCsv'])
  ->name('pengaduan.export.csv');

  Route::get('/dashboard/export-pdf', [PengaduanAdminController::class, 'exportDashboardPdf'])
  ->name('dashboard.exportPdf');


});

require __DIR__.'/auth.php';
