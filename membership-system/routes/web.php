<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MemberController;

// Root redirect
Route::get('/', fn() => redirect()->route('register'));

// ================= AUTH =================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ================= AUTHENTICATED =================
Route::middleware('auth')->group(function () {

    // ================= MEMBER =================
    Route::prefix('member')->group(function () {
        Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('member.dashboard');
        Route::get('/profile/edit', [MemberController::class, 'editProfile'])->name('member.profile.edit');
        Route::post('/profile/update', [MemberController::class, 'updateProfile'])->name('member.profile.update');
    });

    // ================= ADMIN =================
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

        // Users
        Route::prefix('users')->group(function () {
            Route::get('/', [AdminController::class, 'users'])->name('admin.users');
            Route::get('/create', [AdminController::class, 'createUser'])->name('admin.users.create');
            Route::post('/store', [AdminController::class, 'storeUser'])->name('admin.users.store');
            Route::get('/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
            Route::post('/{id}/update', [AdminController::class, 'updateUser'])->name('admin.users.update');
            Route::delete('/{id}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
        });

        // Membership
        Route::prefix('membership')->group(function () {
            Route::get('/', [AdminController::class, 'membershipPlans'])->name('admin.membership');
            Route::get('/create', [AdminController::class, 'createPlan'])->name('admin.membership.create');
            Route::post('/store', [AdminController::class, 'storePlan'])->name('admin.membership.store');
            Route::get('/{id}/edit', [AdminController::class, 'editPlan'])->name('admin.membership.edit');
            Route::post('/{id}/update', [AdminController::class, 'updatePlan'])->name('admin.membership.update');
            Route::delete('/{id}/delete', [AdminController::class, 'deletePlan'])->name('admin.membership.delete');
        });

        // Admin Profile
        Route::get('/profile', [AdminController::class, 'profile'])->name('admin.profile');
        Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.updateProfile');
        Route::post('/profile/change-password', [AdminController::class, 'changePassword'])->name('admin.changePassword');
    });
});
