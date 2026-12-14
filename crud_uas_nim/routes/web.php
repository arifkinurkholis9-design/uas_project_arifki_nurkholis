<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ModulPembelajaranController;
use App\Models\ModulPembelajaran;

Route::get('/', function () {
    $moduls = ModulPembelajaran::latest('id_modul')->take(6)->get();
    return view('public.home', compact('moduls'));
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/modul/export-pdf', [ModulPembelajaranController::class, 'exportPdf'])->name('modul.export-pdf');
    Route::resource('modul', ModulPembelajaranController::class)->parameters(['modul' => 'modulPembelajaran']);
});
