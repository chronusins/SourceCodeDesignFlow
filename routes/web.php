<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\CustomDesignController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('services.index');
});

// Custom Design Form — accessible by everyone (guests can fill brief)
Route::get('/custom-design', [CustomDesignController::class, 'showForm'])->name('custom-design.form');
Route::post('/custom-design', [CustomDesignController::class, 'submit'])->name('custom-design.submit');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('services', ServiceController::class);
    
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/upload-result', [OrderController::class, 'uploadResult'])->name('orders.upload-result');
    Route::post('/orders/{order}/request-revision', [OrderController::class, 'requestRevision'])->name('orders.request-revision');
    Route::get('/orders/{order}/download-brief', [OrderController::class, 'downloadBrief'])->name('orders.download-brief');
    Route::get('/orders/{order}/download-result', [OrderController::class, 'downloadResult'])->name('orders.download-result');

    Route::get('/logs', [ActivityLogController::class, 'index'])->name('logs.index');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
