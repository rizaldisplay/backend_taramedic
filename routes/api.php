<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DeviceController;
use Illuminate\Support\Facades\Route;

// Public Auth Routes
Route::prefix('auth')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Protected Routes (Harus Login)
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});

// Protected API Routes Berdasarkan Role
Route::middleware(['auth:api'])->group(function () {

    // Khusus Super Admin
    Route::middleware('role:super_admin')->prefix('admin')->group(function () {
        Route::get('/dashboard-stats', function () {
            return response()->json(['message' => 'Akses khusus Super Admin']);
        });
        // CRUD User / Setting Klinik
    });

    // Akses Dokter & Super Admin
    Route::middleware('role:super_admin,dokter')->prefix('medis')->group(function () {
        Route::get('/rekam-medis', function () {
            return response()->json(['message' => 'Akses Rekam Medis Pasien']);
        });
        // Input Diagnosa, Resep Obat, dll
    });

    // Akses Staff / Resepsionis / Admin
    Route::middleware('role:super_admin,admin,staff')->prefix('pendaftaran')->group(function () {
        Route::get('/antrean', function () {
            return response()->json(['message' => 'Akses Antrean Pasien']);
        });
        // Registrasi Pasien Baru, Cetak Kartu
    });

    // Device Management
    Route::prefix('devices')->group(function () {
        Route::get('/', [DeviceController::class, 'index']);
        Route::delete('/{id}', [DeviceController::class, 'revoke']);
    });

    // Audit Logs (Khusus Super Admin)
    Route::middleware('role:super_admin')->get('/audit-logs', function () {
        $logs = \App\Models\AuditLog::with('user:id,name,username')
            ->latest()
            ->paginate(20);

        return response()->json(['status' => true, 'data' => $logs]);
    });

});