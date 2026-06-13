<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WorkerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| 1. RUTE PUBLIK
|--------------------------------------------------------------------------
*/
// Cukup satu saja untuk landing page
Route::get('/', [DashboardController::class, 'index'])->name('landing');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'handleForgotPassword'])->name('password.email');

/*
|--------------------------------------------------------------------------
| 2. RUTE GUEST (Hanya untuk yang belum login)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| 3. RUTE AUTH (Terproteksi - Semua Role)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Manajemen Profil
    Route::get('/profile', function () { return view('profile.index'); })->name('profile');
    Route::post('/profile/change-password', [AuthController::class, 'changePassword'])->name('profile.change-password');

    // Orderan User
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders/{id}/payment', [AdminController::class, 'submitPayment'])->name('orders.payment.submit');
    Route::post('/orders/{id}/review', [AdminController::class, 'storeReview'])->name('orders.review.submit');
});

/*
|--------------------------------------------------------------------------
| 4. RUTE ADMIN (Terproteksi - Hanya Admin)
|--------------------------------------------------------------------------
*/
// Tambahkan middleware 'admin' jika kamu sudah membuatnya. 
// Jika belum, kamu bisa tambah pengecekan di dalam controller (seperti yang sudah kamu lakukan).
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::patch('/admin/orders/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::post('/admin/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/admin/categories/{id}', [AdminController::class, 'destroyCategory'])->name('admin.categories.destroy');
    Route::post('/admin/workers', [AdminController::class, 'storeWorker'])->name('admin.workers.store');
    Route::put('/admin/workers/{id}', [AdminController::class, 'updateWorker'])->name('admin.workers.update');
    Route::delete('/admin/workers/{id}', [AdminController::class, 'destroyWorker'])->name('admin.workers.destroy');
    Route::get('/admin/orders/{id}/invoice', [AdminController::class, 'printInvoice'])->name('admin.orders.invoice');
    Route::patch('/admin/payments/{id}/verify', [AdminController::class, 'verifyPayment'])->name('admin.payments.verify');
    Route::delete('/admin/reviews/{id}', [AdminController::class, 'destroyReview'])->name('admin.reviews.destroy');
        Route::get('/worker/dashboard', [WorkerController::class, 'index'])->name('worker.dashboard');
    Route::patch('/worker/tasks/{id}', [WorkerController::class, 'updateTaskStatus'])->name('worker.tasks.update');
});

/*
|--------------------------------------------------------------------------
| 5. RUTE WORKER (Terproteksi - Hanya Worker)
|--------------------------------------------------------------------------
*/
// Route::middleware(['auth', 'worker'])->group(function () {
//     Route::get('/worker/dashboard', [WorkerController::class, 'index'])->name('worker.dashboard');
//     Route::patch('/worker/tasks/{id}', [WorkerController::class, 'updateTaskStatus'])->name('worker.tasks.update');
// });