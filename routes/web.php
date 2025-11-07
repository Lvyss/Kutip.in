<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\SourceController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuoteController as AdminQuoteController;
use App\Http\Controllers\Admin\SourceController as AdminSourceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/explore', [QuoteController::class, 'explore'])->name('explore');
Route::get('/sources/{source}', [SourceController::class, 'show'])->name('sources.show');

Route::get('/dashboard', function () {
    // Admin tetap redirect ke admin dashboard
    if (auth()->check() && auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    
    // User biasa tampilkan dashboard user
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Breeze Default (JANGAN DIHAPUS)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Our Custom Routes (TAMBAHIN)
    Route::get('/my-profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/quotes/create', [QuoteController::class, 'create'])->name('quotes.create');
    Route::post('/quotes', [QuoteController::class, 'store'])->name('quotes.store');
    Route::post('/sources', [SourceController::class, 'store'])->name('sources.store');
    Route::post('/quotes/{quote}/like', [QuoteController::class, 'like'])->name('quotes.like');
    Route::post('/quotes/{quote}/favorite', [QuoteController::class, 'favorite'])->name('quotes.favorite');
});

// Admin routes (bisa diakses admin & superadmin)
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
// Quotes Management
Route::get('/quotes/pending', [AdminQuoteController::class, 'pending'])->name('quotes.pending');
Route::get('/quotes/approved', [AdminQuoteController::class, 'approved'])->name('quotes.approved');
Route::get('/quotes/rejected', [AdminQuoteController::class, 'rejected'])->name('quotes.rejected');

// Route approve/reject dulu (spesifik)
Route::put('/quotes/{quote}/approve', [AdminQuoteController::class, 'approve'])->name('quotes.approve');
Route::put('/quotes/{quote}/reject', [AdminQuoteController::class, 'reject'])->name('quotes.reject');

// Route edit/update/destroy setelahnya (general)
Route::get('/quotes/{quote}/edit', [AdminQuoteController::class, 'edit'])->name('quotes.edit');
Route::put('/quotes/{quote}', [AdminQuoteController::class, 'update'])->name('quotes.update');
Route::delete('/quotes/{quote}', [AdminQuoteController::class, 'destroy'])->name('quotes.destroy');

Route::post('/quotes/bulk-action', [AdminQuoteController::class, 'bulkAction'])->name('quotes.bulk-action');
    
    // Sources Management
    Route::get('/sources', [AdminSourceController::class, 'index'])->name('sources.index');
    Route::get('/sources/create', [AdminSourceController::class, 'create'])->name('sources.create');
    Route::post('/sources', [AdminSourceController::class, 'store'])->name('sources.store');
    Route::get('/sources/{source}/edit', [AdminSourceController::class, 'edit'])->name('sources.edit');
    Route::put('/sources/{source}', [AdminSourceController::class, 'update'])->name('sources.update');
    Route::delete('/sources/{source}', [AdminSourceController::class, 'destroy'])->name('sources.destroy');
    
    // routes/web.php - di dalam admin group

// Categories Management
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Users Management
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::post('/users/{user}/ban', [AdminUserController::class, 'ban'])->name('users.ban');
    Route::post('/users/{user}/unban', [AdminUserController::class, 'unban'])->name('users.unban');
    
    // SuperAdmin Features (bisa diakses semua admin, tapi di controller kita restrict)
    Route::get('/admins', [AdminController::class, 'manageAdmins'])->name('admins');
    Route::post('/admins/{user}/promote', [AdminController::class, 'promoteToAdmin'])->name('admins.promote');
    Route::post('/admins/{user}/demote', [AdminController::class, 'demoteAdmin'])->name('admins.demote');
});

// JANGAN LUPA INI!
require __DIR__.'/auth.php';
?>