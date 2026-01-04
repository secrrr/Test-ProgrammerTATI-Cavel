<?php

use App\Livewire\Dashboard;
use App\Livewire\LogHarian\Index;
use Illuminate\Support\Facades\Route;
use App\Livewire\LogHarian\VerifikasiLog;

// Route::view('/', 'welcome');

Route::redirect('/', '/login');

Route::get('dashboard', Dashboard::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware('auth')->group(function () {
    Route::get('/log-harian', Index::class)->name('log-harian.index');
    Route::get('/verifikasi-log', VerifikasiLog::class)->name('verifikasi-log.index');
});




require __DIR__.'/auth.php';
