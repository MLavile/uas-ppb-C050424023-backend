<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\SeminarController;
use App\Http\Controllers\Api\RegistrationController;
use App\Http\Controllers\Api\NotificationController;
use App\Http\Controllers\Api\Admin\AdminUserController;
use App\Http\Controllers\Api\Admin\AdminSeminarController;
use App\Http\Controllers\Api\Admin\AdminRegistrationController;
use App\Http\Controllers\Api\Admin\AdminStatisticController;
use App\Http\Controllers\Api\Admin\AdminReportController;
use App\Http\Controllers\Api\Panitia\PanitiaSeminarController;
use App\Http\Controllers\Api\Panitia\PanitiaRegistrationController;

/*
|--------------------------------------------------------------------------
| Public Routes (No Auth)
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Public seminar list
Route::get('/seminars',      [SeminarController::class, 'index']);
Route::get('/seminars/{id}', [SeminarController::class, 'show']);

// Storage route to bypass CORS for Flutter Web
Route::get('/storage/{folder}/{filename}', function ($folder, $filename) {
    $path = storage_path('app/public/' . $folder . '/' . $filename);
    if (!file_exists($path)) {
        abort(404);
    }
    return response()->file($path);
})->where('filename', '.*');

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Profile
    Route::get('/profile',           [ProfileController::class, 'show']);
    Route::put('/profile',           [ProfileController::class, 'update']);
    Route::put('/profile/password',  [ProfileController::class, 'updatePassword']);
    Route::post('/profile/avatar',   [ProfileController::class, 'uploadAvatar']);
    Route::delete('/profile/avatar', [ProfileController::class, 'deleteAvatar']);

    // Notifications
    Route::get('/notifications',              [NotificationController::class, 'index']);
    Route::put('/notifications/{id}/read',    [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/read-all',     [NotificationController::class, 'markAllAsRead']);
    Route::delete('/notifications/{id}',      [NotificationController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Mahasiswa Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/registrations',         [RegistrationController::class, 'index']);
        Route::post('/registrations',        [RegistrationController::class, 'store']);
        Route::get('/registrations/{id}',    [RegistrationController::class, 'show']);
        Route::delete('/registrations/{id}', [RegistrationController::class, 'cancel']);
    });

    /*
    |--------------------------------------------------------------------------
    | Panitia Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:panitia,admin')->prefix('panitia')->group(function () {
        // Seminar CRUD
        Route::get('/seminars',              [PanitiaSeminarController::class, 'index']);
        Route::post('/seminars',             [PanitiaSeminarController::class, 'store']);
        Route::get('/seminars/{id}',         [PanitiaSeminarController::class, 'show']);
        Route::post('/seminars/{id}',        [PanitiaSeminarController::class, 'update']); // POST for file upload
        Route::delete('/seminars/{id}',      [PanitiaSeminarController::class, 'destroy']);

        // Seminar registrations management
        Route::get('/seminars/{id}/registrations', [PanitiaRegistrationController::class, 'index']);
        Route::get('/registrations/{id}',          [PanitiaRegistrationController::class, 'show']);
        Route::put('/registrations/{id}/approve',  [PanitiaRegistrationController::class, 'approve']);
        Route::put('/registrations/{id}/reject',   [PanitiaRegistrationController::class, 'reject']);

        // Dashboard stats for panitia
        Route::get('/dashboard',             [PanitiaSeminarController::class, 'dashboard']);
    });

    /*
    |--------------------------------------------------------------------------
    | Admin Routes
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Users
        Route::get('/users',             [AdminUserController::class, 'index']);
        Route::post('/users',            [AdminUserController::class, 'store']);
        Route::get('/users/{id}',        [AdminUserController::class, 'show']);
        Route::put('/users/{id}',        [AdminUserController::class, 'update']);
        Route::delete('/users/{id}',     [AdminUserController::class, 'destroy']);
        Route::put('/users/{id}/toggle', [AdminUserController::class, 'toggleStatus']);

        // Seminars (view all)
        Route::get('/seminars',          [AdminSeminarController::class, 'index']);
        Route::get('/seminars/{id}',     [AdminSeminarController::class, 'show']);
        Route::put('/seminars/{id}/status', [AdminSeminarController::class, 'updateStatus']);
        Route::delete('/seminars/{id}',  [AdminSeminarController::class, 'destroy']);

        // Registrations (view all)
        Route::get('/registrations',     [AdminRegistrationController::class, 'index']);
        Route::get('/registrations/{id}',[AdminRegistrationController::class, 'show']);

        // Statistics & Reports
        Route::get('/statistics',             [AdminStatisticController::class, 'index']);
        Route::get('/statistics/seminars',    [AdminStatisticController::class, 'seminars']);
        Route::get('/statistics/registrations',[AdminStatisticController::class, 'registrations']);

        Route::get('/reports/seminars',       [AdminReportController::class, 'seminars']);
        Route::get('/reports/registrations',  [AdminReportController::class, 'registrations']);

        // Dashboard
        Route::get('/dashboard',              [AdminStatisticController::class, 'dashboard']);
    });
});
