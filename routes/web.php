<?php

use App\Http\Controllers\BlockController;
use App\Http\Controllers\PlaceController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('blocks', [BlockController::class, 'index'])->name('blocks.index');
    Route::post('blocks', [BlockController::class, 'store'])->name('blocks.store');
    Route::delete('blocks/{block}', [BlockController::class, 'destroy'])->name('blocks.destroy');
    Route::patch('blocks/{block}/status', [BlockController::class, 'toggleStatus'])->name('blocks.toggle-status');
    Route::put('blocks/{block}', [BlockController::class, 'update'])->name('blocks.update');

    Route::resource('place', PlaceController::class)->except(['create', 'show', 'edit', 'destroy']);
    Route::delete('place-photos/{photo}', [PlaceController::class, 'destroyPhoto'])->name('place-photos.destroy');
});

require __DIR__.'/settings.php';
