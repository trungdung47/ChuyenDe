<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdmnController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\DoctorController;
// Trang chủ (ai cũng vào được)
// Trang chủ (ai cũng vào được)
Route::get('/', [UserController::class, 'Index'])->name('index');

Route::get('/dashboard', [UserController::class, 'Dashboard'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// === CÁC ROUTE CỦA ADMIN/BÁC SĨ NÊN NẰM Ở ĐÂY ===
Route::middleware('auth','admin')->group(function () {
    Route::get('/doctor/dashboard', [DoctorController::class, 'index'])->name('doctor.dashboard');
    Route::post('/doctor/schedule', [DoctorController::class, 'storeSchedule'])->name('doctor.schedule.store');
    Route::post('/doctor/appointment/{id}', [DoctorController::class, 'updateAppointmentStatus'])->name('doctor.appointment.update');
});


// === CÁC ROUTE CHUNG CHO NGƯỜI DÙNG ĐÃ ĐĂNG NHẬP ===
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Route đặt lịch của bệnh nhân
    Route::get('/booking', [AppointmentController::class, 'index'])->name('booking');
    Route::post('/booking', [AppointmentController::class, 'store'])->name('booking.store');
});

require __DIR__.'/auth.php';
