<?php
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StaffQueueController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {

    // ── Admin-only routes ──────────────────────────────────────────────────
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/dashboard/reset', [DashboardController::class, 'resetAll'])->name('dashboard.reset');

        Route::resource('staff', StaffController::class)->except(['show']);

        Route::get('/qr-codes', [QrCodeController::class, 'index'])->name('qr.index');
        Route::get('/report', [ReportController::class, 'index'])->name('report.index');

        Route::get('/archive', [ArchiveController::class, 'index'])->name('archive.index');
        Route::post('/archive/delete', [ArchiveController::class, 'destroy'])->name('archive.destroy');
        Route::post('/archive/delete-all', [ArchiveController::class, 'destroyAll'])->name('archive.destroyAll');
    });

    // ── Staff routes ───────────────────────────────────────────────────────
    Route::get('/staff/queue', [StaffQueueController::class, 'index'])->name('staff.queue');
    Route::post('/patients/next', [PatientController::class, 'next'])->name('patients.next');
    Route::post('/patients/{patient}/skip', [PatientController::class, 'skip'])->name('patients.skip');

    Route::resource('patients', PatientController::class)->except(['show']);
    Route::patch('patients/{patient}/status', [PatientController::class, 'updateStatus'])->name('patients.status');

    // ── Profile (Admin & Staff) ────────────────────────────────────────────
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ── Public QR kiosk routes (no auth required) ─────────────────────────────
Route::get('/register-queue/{token}', [QrCodeController::class, 'showRegistration'])->name('qr.register');
Route::post('/register-queue/{token}', [QrCodeController::class, 'storeRegistration'])->name('qr.register.store');
Route::get('/queue-status/{id}', [QrCodeController::class, 'patientView'])->name('qr.patient_view');
