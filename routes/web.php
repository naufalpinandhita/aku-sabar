<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\QueueController;

Route::get('/', [QueueController::class, 'index'])->name('home');
Route::get('/api/queues', [QueueController::class, 'getQueues']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/admin', [QueueController::class, 'admin'])->name('admin.dashboard');
    Route::post('/admin/next', [QueueController::class, 'next'])->name('admin.next');
    Route::post('/admin/prev', [QueueController::class, 'prev'])->name('admin.prev');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/admin/queues', [QueueController::class, 'store'])->name('admin.store');
});