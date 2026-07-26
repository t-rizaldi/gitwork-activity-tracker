<?php

use App\Http\Controllers\ExportController;
use App\Livewire\Admin\ActivityManager;
use App\Livewire\Admin\RepositoryManager;
use App\Livewire\Admin\Settings;
use App\Livewire\Auth\Login;
use Illuminate\Support\Facades\Route;

Route::get('/export/excel', [ExportController::class, 'excel'])->name('export.excel');
Route::get('/export/pdf', [ExportController::class, 'pdf'])->name('export.pdf');

Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', ActivityManager::class)->name('dashboard');
    Route::get('/repositories', RepositoryManager::class)->name('repositories');
    Route::get('/settings', Settings::class)->name('settings');
    Route::post('/logout', function () {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect('/');
    })->name('logout');
});
