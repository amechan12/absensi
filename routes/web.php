<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\LogController as AdminLogController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Member\MemberAuthController;
use App\Http\Controllers\Member\MemberController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Routes - Redirect to admin login
Route::get('/', function () {
    return redirect()->route('admin.login');
})->name('home');
Route::get('/scanner', [AttendanceController::class, 'scanner'])->name('scanner');
Route::post('/attendance/verify', [AttendanceController::class, 'verify'])->name('attendance.verify');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Auth Routes
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.post');
    });

    // Protected Admin Routes
    Route::middleware('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        // User Management
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/', [AdminUserController::class, 'index'])->name('index');
            Route::post('/', [AdminUserController::class, 'store'])->name('store');
            Route::put('/{user}', [AdminUserController::class, 'update'])->name('update');
            Route::delete('/{user}', [AdminUserController::class, 'destroy'])->name('destroy');

            // Face Registration
            Route::post('/{user}/register-face', [AdminUserController::class, 'registerFace'])->name('register-face');
            Route::delete('/{user}/delete-face', [AdminUserController::class, 'deleteFace'])->name('delete-face');
            Route::get('/{user}/face-image', [AdminUserController::class, 'getFaceImage'])->name('face-image');
        });

        // Attendance Log
        Route::prefix('log')->name('log.')->group(function () {
            Route::get('/', [AdminLogController::class, 'index'])->name('index');
            Route::get('/data', [AdminLogController::class, 'getData'])->name('data');
            Route::post('/', [AdminLogController::class, 'store'])->name('store');
            Route::delete('/{attendance}', [AdminLogController::class, 'destroy'])->name('destroy');
        });

        // Profile
        Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
        Route::put('/profile', [AdminAuthController::class, 'updateProfile'])->name('update-profile');
        Route::post('/change-password', [AdminAuthController::class, 'changePassword'])->name('change-password');

        // Logout
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/logout', [AdminAuthController::class, 'logout']); // Support GET method
    });
});

// Redirect /admin route
Route::get('/admin', function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('admin.login');
});

/*
|--------------------------------------------------------------------------
| Member Routes
|--------------------------------------------------------------------------
*/
Route::prefix('member')->name('member.')->group(function () {

    // Guest routes (untuk yang belum login)
    Route::middleware('guest')->group(function () {
        Route::get('/login', [MemberAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [MemberAuthController::class, 'login'])->name('login.post');
    });

    // Authenticated member routes
    Route::middleware('member')->group(function () {

        // Dashboard
        Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
        Route::get('/', function () {
            return redirect()->route('member.dashboard');
        });

        // Attendance Log
        Route::get('/log', [MemberController::class, 'log'])->name('log');

        Route::get('/report/download', [MemberController::class, 'downloadReport'])->name('report.download');

        // Manual Attendance (member can only input: hadir, izin, sakit)
        Route::post('/attendance/store', [MemberController::class, 'storeAttendance'])->name('attendance.store');

        // Profile
        Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
        Route::post('/profile', [MemberController::class, 'updateProfile'])->name('profile.update');
        Route::post('/profile/changepass', [MemberController::class, 'changePassword'])->name('profile.password');

        // Logout
        Route::post('/logout', [MemberAuthController::class, 'logout'])->name('logout');
        Route::get('/logout', [MemberAuthController::class, 'logout']); // Support GET method
    });
});
