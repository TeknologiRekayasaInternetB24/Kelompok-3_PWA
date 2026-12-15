<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicCatalogController;
use App\Http\Controllers\PasswordResetController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PublicCatalogController::class, 'index'])->name('etalase');
Route::get('/produk/{slug}', [PublicCatalogController::class, 'showProduct'])->name('produk.detail');
Route::get('/rekomendasi-ai', [PublicCatalogController::class, 'aiBudget'])->name('rekomendasi.ai');
Route::post('/ai/recommendation-advice', [AiAssistantController::class, 'generateAdvice'])->name('ai.advice');
Route::get('/promo', [PublicCatalogController::class, 'promos'])->name('promo.public');
Route::get('/promo-alias', fn() => redirect()->route('promo.public'))->name('promo');

// Auth Routes (Guest Only for login & forgot password)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Reset password via the existing email link flow.
    Route::get('/lupa-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');

    // Lupa Password via OTP Email
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.otp.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.otp.email');
    Route::get('/reset-password-otp', [AuthController::class, 'showResetPassword'])->name('password.otp.reset');
    Route::post('/reset-password-otp', [AuthController::class, 'resetPassword'])->name('password.otp.update');
    Route::post('/forgot-password/resend', [AuthController::class, 'resendResetOtp'])->name('password.otp.resend');
});
Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'prevent.back'])->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Orders
    Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::put('/pesanan/{id}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/pesanan/{id}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/pesanan/{id}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');

    // Products
    Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
    Route::get('/produk/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/produk', [ProductController::class, 'store'])->name('products.store');
    Route::get('/produk/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/produk/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::post('/produk/{id}/toggle-favorite', [ProductController::class, 'toggleFavorite'])->name('products.toggle_favorite');
    Route::delete('/produk/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/ai/generate-description', [AiAssistantController::class, 'generateProductDescription'])->name('ai.generate_description');

    // Categories
    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{id}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/kategori/{id}/toggle', [CategoryController::class, 'toggleActive'])->name('categories.toggle');
    Route::delete('/kategori/{id}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Tags / Momen Buket
    Route::resource('/tags', TagController::class)->names('tags');

    // Materials / Stok Bahan Baku
    Route::get('/stok-bahan', [MaterialController::class, 'index'])->name('materials.index');
    Route::post('/stok-bahan', [MaterialController::class, 'store'])->name('materials.store');
    Route::put('/stok-bahan/{id}', [MaterialController::class, 'update'])->name('materials.update');
    Route::post('/stok-bahan/{id}/adjust', [MaterialController::class, 'adjustStock'])->name('materials.adjust');
    Route::delete('/stok-bahan/{id}', [MaterialController::class, 'destroy'])->name('materials.destroy');

    // Material Options (Categories & Units)
    Route::post('/stok-bahan/kategori', [MaterialController::class, 'storeCategory'])->name('materials.category.store');
    Route::put('/stok-bahan/kategori/{id}', [MaterialController::class, 'updateCategory'])->name('materials.category.update');
    Route::delete('/stok-bahan/kategori/{id}', [MaterialController::class, 'destroyCategory'])->name('materials.category.destroy');

    Route::post('/stok-bahan/satuan', [MaterialController::class, 'storeUnit'])->name('materials.unit.store');
    Route::put('/stok-bahan/satuan/{id}', [MaterialController::class, 'updateUnit'])->name('materials.unit.update');
    Route::delete('/stok-bahan/satuan/{id}', [MaterialController::class, 'destroyUnit'])->name('materials.unit.destroy');

    // Pengumuman Toko (Pemberitahuan Landing Page & Status Libur)
    Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::post('/pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::put('/pengumuman/{id}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::post('/pengumuman/{id}/toggle', [AnnouncementController::class, 'toggleActive'])->name('announcements.toggle');
    Route::delete('/pengumuman/{id}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');

    // Owner Only Protected Routes (Finance, User Account Management, Diskon & Promo)
    Route::middleware('role.owner')->group(function () {
        // Diskon & Promo Management (Owner Only)
        Route::get('/diskon-promo', [PromoController::class, 'index'])->name('promos.index');
        Route::post('/diskon-promo', [PromoController::class, 'store'])->name('promos.store');
        Route::put('/diskon-promo/{id}', [PromoController::class, 'update'])->name('promos.update');
        Route::post('/diskon-promo/{id}/toggle', [PromoController::class, 'toggleActive'])->name('promos.toggle');
        Route::delete('/diskon-promo/{id}', [PromoController::class, 'destroy'])->name('promos.destroy');

        // Finance & Cash Flow
        Route::get('/keuangan', [FinanceController::class, 'index'])->name('finance.index');
        Route::post('/keuangan', [FinanceController::class, 'store'])->name('finance.store');
        Route::delete('/keuangan/{id}', [FinanceController::class, 'destroy'])->name('finance.destroy');
        Route::post('/keuangan/bank', [FinanceController::class, 'storeBank'])->name('finance.bank.store');
        Route::delete('/keuangan/bank/{id}', [FinanceController::class, 'destroyBank'])->name('finance.bank.destroy');

        // User Management
        Route::get('/pengguna', [UserController::class, 'index'])->name('users.index');
        Route::post('/pengguna', [UserController::class, 'store'])->name('users.store');
        Route::put('/pengguna/{id}', [UserController::class, 'update'])->name('users.update');
        Route::post('/pengguna/{id}/toggle', [UserController::class, 'toggleActive'])->name('users.toggle');
        Route::delete('/pengguna/{id}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/pengguna/{id}/lihat-sandi', [UserController::class, 'revealPassword'])->name('users.reveal_password');
        Route::post('/pengguna/update-pin', [UserController::class, 'updatePin'])->name('users.update_pin');
    });
});
