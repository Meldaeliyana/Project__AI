<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BeautyChatController;
use Illuminate\Support\Facades\Route;

// Halaman Awal (Menampilkan tombol Log in & Register)
Route::get('/', function () {
    return view('welcome');
});

// Halaman Dashboard setelah Login
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Rute Wajib Login
Route::middleware(['auth'])->group(function () {
    // Pengaturan Profil Akun
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Menu Beauty Chat (Bisa diakses oleh semua Customer & Admin)
    Route::get('/beauty-chat', [BeautyChatController::class, 'index'])->name('beauty.chat.view');
    Route::post('/beauty-chat/send', [BeautyChatController::class, 'sendMessage'])->name('beauty.chat.send');
    Route::post('/beauty-chat/escalate', [BeautyChatController::class, 'escalate'])->name('beauty.chat.escalate');
    Route::post('/beauty-chat/feedback', [BeautyChatController::class, 'submitFeedback'])->name('beauty.chat.feedback');

    // Halaman Khusus Admin Helpdesk (Hanya untuk User dengan role 'admin')
    Route::middleware(['admin'])->group(function () {
        Route::get('/beauty-admin', [BeautyChatController::class, 'adminIndex'])->name('beauty.admin');
        Route::post('/beauty-admin/suggest', [BeautyChatController::class, 'suggestReply'])->name('beauty.admin.suggest');
        Route::post('/beauty-admin/reply', [BeautyChatController::class, 'adminReply'])->name('beauty.admin.reply');
        Route::post('/beauty-admin/order-status', [BeautyChatController::class, 'updateOrderStatus'])->name('beauty.admin.order');
        Route::post('/beauty-admin/product', [BeautyChatController::class, 'storeProduct'])->name('beauty.admin.product');
        Route::put('/beauty-admin/product/{id}', [BeautyChatController::class, 'updateProduct'])->name('beauty.admin.product.update');
        Route::delete('/beauty-admin/product/{id}', [BeautyChatController::class, 'destroyProduct'])->name('beauty.admin.product.destroy');
        Route::post('/beauty-admin/products', [BeautyChatController::class, 'storeProduct'])->name('beauty.admin.products.store');
        Route::post('/beauty-admin/skin-guides', [BeautyChatController::class, 'storeSkinGuide'])->name('beauty.admin.skin-guides.store');
        Route::post('/beauty-admin/ingredients', [BeautyChatController::class, 'storeIngredient'])->name('beauty.admin.ingredients.store');
        Route::post('/beauty-admin/faqs', [BeautyChatController::class, 'storeFaq'])->name('beauty.admin.faqs.store');
    });
});

// Mengaktifkan rute bawaan Breeze (/login, /register, dan /logout)
require __DIR__.'/auth.php';
