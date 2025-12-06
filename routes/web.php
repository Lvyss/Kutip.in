<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SuperAdmin\DashboardController as AdminDashboardController;
use App\Http\Controllers\SuperAdmin\RequestController as AdminRequestController;
use App\Http\Controllers\SuperAdmin\UserController as AdminUserController;

use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\SubmitController;
use Illuminate\Support\Facades\Auth;

Route::get('/', [UserController::class, 'welcome'])
    ->name('welcome')
    ->middleware('guest');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

// POST routes tetap pakai middleware guest
Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes by role
// superadmin routes
Route::middleware(['auth', 'check.banned', 'role:super_admin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // Requests dari user
    Route::get('/requests', [AdminRequestController::class, 'requests'])->name('requests');
    Route::post('/requests/{type}/{id}/approve', [AdminRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{type}/{id}/reject', [AdminRequestController::class, 'reject'])->name('requests.reject');
    
    // CRUD (simpel tanpa resource routing)
    Route::get('/quotes', [AdminRequestController::class, 'quotes'])->name('quotes');
    Route::post('/quotes', [AdminRequestController::class, 'storeQuote'])->name('quotes.store');
    // Di dalam group superadmin
Route::get('/quotes/{id}/edit', [AdminRequestController::class, 'editQuote'])->name('quotes.edit');
Route::put('/quotes/{id}', [AdminRequestController::class, 'updateQuote'])->name('quotes.update');
    Route::delete('/quotes/{id}', [AdminRequestController::class, 'deleteQuote'])->name('quotes.delete');
    
    Route::get('/sources', [AdminRequestController::class, 'sources'])->name('sources');
    Route::post('/sources', [AdminRequestController::class, 'storeSource'])->name('sources.store');
    // Tambahkan di routes
Route::get('/sources/{id}/edit', [AdminRequestController::class, 'editSource'])->name('sources.edit');
Route::put('/sources/{id}', [AdminRequestController::class, 'updateSource'])->name('sources.update');
    Route::delete('/sources/{id}', [AdminRequestController::class, 'deleteSource'])->name('sources.delete');
    
    Route::get('/categories', [AdminRequestController::class, 'categories'])->name('categories');
    Route::post('/categories', [AdminRequestController::class, 'storeCategory'])->name('categories.store');
        Route::get('/categories/edit/{id}', [AdminRequestController::class, 'editCategory'])->name('categories.edit');
        Route::put('/categories/update/{id}', [AdminRequestController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [AdminRequestController::class, 'deleteCategory'])->name('categories.delete');
    
    // Users management
// Users management
Route::get('/users', [AdminUserController::class, 'index'])->name('users');
Route::post('/users/{id}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
Route::post('/users/{id}/ban', [AdminUserController::class, 'banUser'])->name('users.ban');
Route::post('/users/{id}/unban', [AdminUserController::class, 'unbanUser'])->name('users.unban');
Route::delete('/users/{id}', [AdminUserController::class, 'deleteUser'])->name('users.delete');
});

// Admin routes
// Admin routes - PAKAI CONTROLLER YANG SAMA DENGAN SUPER ADMIN
Route::middleware(['auth', 'check.banned', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [\App\Http\Controllers\SuperAdmin\DashboardController::class, 'index'])->name('dashboard');
    
    // Requests dari user
    Route::get('/requests', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'requests'])->name('requests');
    Route::post('/requests/{type}/{id}/approve', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'approve'])->name('requests.approve');
    Route::post('/requests/{type}/{id}/reject', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'reject'])->name('requests.reject');
    
    // CRUD (simpel tanpa resource routing)
    Route::get('/quotes', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'quotes'])->name('quotes');
    Route::post('/quotes', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'storeQuote'])->name('quotes.store');
    Route::get('/quotes/{id}/edit', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'editQuote'])->name('quotes.edit');
    Route::put('/quotes/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'updateQuote'])->name('quotes.update');
    Route::delete('/quotes/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'deleteQuote'])->name('quotes.delete');
    
    Route::get('/sources', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'sources'])->name('sources');
    Route::post('/sources', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'storeSource'])->name('sources.store');
    Route::get('/sources/{id}/edit', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'editSource'])->name('sources.edit');
    Route::put('/sources/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'updateSource'])->name('sources.update');
    Route::delete('/sources/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'deleteSource'])->name('sources.delete');
    
    Route::get('/categories', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'categories'])->name('categories');
    Route::post('/categories', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/edit/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/update/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{id}', [\App\Http\Controllers\SuperAdmin\RequestController::class, 'deleteCategory'])->name('categories.delete');
});

// User routes
Route::middleware(['auth', 'check.banned', 'role:user'])->prefix('user')->name('user.')->group(function () {
    // Dashboard & Navigation
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/explore', [UserController::class, 'explore'])->name('explore');
    Route::get('/explore/type/{type}', [UserController::class, 'exploreByType'])->name('explore.type');
    Route::get('/explore/category/{slug}', [UserController::class, 'exploreByCategory'])->name('explore.category');
    Route::get('/submit', [UserController::class, 'submit'])->name('submit');
    
    // Profile
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [UserController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile/{id}', [UserController::class, 'showProfile'])->name('profile.show');
    
    // Detail Pages
    Route::get('/source/{id}', [UserController::class, 'sourceDetail'])->name('source.detail');
    
    // Submit Actions
    Route::post('/submit/quote', [SubmitController::class, 'submitQuote'])->name('submit.quote');
    Route::post('/submit/source', [SubmitController::class, 'submitSource'])->name('submit.source');
    Route::post('/submit/category', [SubmitController::class, 'submitCategory'])->name('submit.category');
    
    // Quote Management
    Route::get('/quote/{id}/edit', [UserController::class, 'editQuote'])->name('quote.edit');
    Route::put('/quote/{id}/update', [UserController::class, 'updateQuote'])->name('quote.update');
    Route::delete('/quote/{id}/delete', [UserController::class, 'deleteQuote'])->name('quote.delete');
});

// Fallback route
Route::get('/home', function() {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->role === 'super_admin') {
            return redirect()->route('superadmin.dashboard');
        } elseif ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
    return redirect()->route('welcome');
})->name('home');