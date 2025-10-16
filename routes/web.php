<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\RuangController as AdminRuangController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Pegawai\PegawaiController;
use App\Http\Controllers\Pegawai\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Superadmin\SuperadminController;
use App\Http\Controllers\SuperAdmin\GedungController;
use App\Http\Controllers\SuperAdmin\RuangController;
use App\Http\Controllers\SuperAdmin\UserController;
use App\Http\Controllers\Superadmin\LaporanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        if ($user->usertype == 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->usertype == 'pegawai') {
            return redirect()->route('dashboard');
        } elseif ($user->usertype == 'superadmin') {
            return redirect()->route('superadmin.dashboard');
        }
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


Route::middleware(['auth','pegawaiMiddleware'])->group(function(){

    Route::get('dashboard',[PegawaiController::class, 'index'])->name('dashboard');
    
    // New booking flow routes
    Route::get('pegawai/booking/buildings', [BookingController::class, 'selectBuilding'])
         ->name('pegawai.booking.buildings');
    Route::get('pegawai/booking/building/{gedung}/rooms', [BookingController::class, 'selectRoom'])
         ->name('pegawai.booking.rooms');
    Route::get('pegawai/booking/room/{ruang}', [BookingController::class, 'roomDetail'])
         ->name('pegawai.booking.room-detail');
         
    // Original booking routes
    Route::resource('pegawai/bookings', BookingController::class, [
        'names' => [
            'index' => 'pegawai.bookings.index',
            'create' => 'pegawai.bookings.create',
            'store' => 'pegawai.bookings.store',
            'show' => 'pegawai.bookings.show',
            'edit' => 'pegawai.bookings.edit',
            'update' => 'pegawai.bookings.update',
            'destroy' => 'pegawai.bookings.destroy',
        ]
    ]);
    
    // Check availability route
    Route::post('pegawai/bookings/check-availability', [BookingController::class, 'checkAvailability'])
         ->name('pegawai.bookings.check-availability');
    
    // Booking availability view route
    Route::get('pegawai/availability', [PegawaiController::class, 'availability'])
         ->name('pegawai.availability');
    
    // Room status page route
    Route::get('pegawai/room-status', [PegawaiController::class, 'roomStatus'])
         ->name('pegawai.room-status');
         
    // API route for room availability
    Route::get('/api/room-availability', [PegawaiController::class, 'getRoomAvailability']);
});

Route::middleware(['auth','adminMiddleware'])->group(function(){

    Route::get('/admin/dashboard',[AdminController::class, 'index'])->name('admin.dashboard');
    
    // Admin Booking routes
    Route::resource('admin/bookings', AdminBookingController::class, [
        'names' => [
            'index' => 'admin.bookings.index',
            'show' => 'admin.bookings.show',
        ]
    ])->only(['index', 'show']);
    
    // Booking approval routes
    Route::patch('admin/bookings/{booking}/approve', [AdminBookingController::class, 'approve'])
         ->name('admin.bookings.approve');
    Route::patch('admin/bookings/{booking}/reject', [AdminBookingController::class, 'reject'])
         ->name('admin.bookings.reject');
    Route::post('admin/bookings/bulk-action', [AdminBookingController::class, 'bulkAction'])
         ->name('admin.bookings.bulk-action');

    // Admin Ruangan routes
    Route::get('admin/ruang', [AdminRuangController::class, 'index'])->name('admin.ruang.index');
    Route::get('admin/ruang/{ruang}', [AdminRuangController::class, 'show'])->name('admin.ruang.show');
    Route::patch('admin/ruang/{ruang}/status', [AdminRuangController::class, 'updateStatus'])->name('admin.ruang.update-status');
    Route::get('admin/ruang-availability', [AdminRuangController::class, 'availability'])->name('admin.ruang.availability');

    // Admin Laporan & Statistik routes
    Route::get('admin/laporan', [AdminLaporanController::class, 'index'])->name('admin.laporan.index');
    Route::get('admin/laporan/export', [AdminLaporanController::class, 'export'])->name('admin.laporan.export');
    Route::get('admin/statistik', [AdminLaporanController::class, 'statistik'])->name('admin.statistik.index');
});

Route::middleware(['auth','superadminMiddleware'])->group(function(){

    Route::get('/superadmin/dashboard',[SuperadminController::class, 'index'])->name('superadmin.dashboard');
    Route::get('/superadmin/activity-logs',[SuperadminController::class, 'activityLogs'])->name('superadmin.activity-logs');
    Route::get('/superadmin/laporan',[LaporanController::class, 'index'])->name('superadmin.laporan.index');
    Route::get('/superadmin/laporan/export',[LaporanController::class, 'export'])->name('superadmin.laporan.export');
    Route::get('/superadmin/laporan/export-data',[LaporanController::class, 'exportData'])->name('superadmin.laporan.export-data');
    
    // Monitor Booking routes
    Route::get('/superadmin/bookings', [App\Http\Controllers\Superadmin\BookingController::class, 'index'])->name('superadmin.bookings.index');
    Route::get('/superadmin/bookings/{booking}', [App\Http\Controllers\Superadmin\BookingController::class, 'show'])->name('superadmin.bookings.show');
    Route::patch('/superadmin/bookings/{booking}/approve', [App\Http\Controllers\Superadmin\BookingController::class, 'approve'])->name('superadmin.bookings.approve');
    Route::patch('/superadmin/bookings/{booking}/reject', [App\Http\Controllers\Superadmin\BookingController::class, 'reject'])->name('superadmin.bookings.reject');
    Route::patch('/superadmin/bookings/{booking}/cancel', [App\Http\Controllers\Superadmin\BookingController::class, 'cancel'])->name('superadmin.bookings.cancel');
    Route::delete('/superadmin/bookings/{booking}', [App\Http\Controllers\Superadmin\BookingController::class, 'destroy'])->name('superadmin.bookings.destroy');
    Route::get('/superadmin/bookings-export', [App\Http\Controllers\Superadmin\BookingController::class, 'export'])->name('superadmin.bookings.export');
    
    // Gedung routes
    Route::resource('superadmin/gedung', GedungController::class, [
        'names' => [
            'index' => 'superadmin.gedung.index',
            'create' => 'superadmin.gedung.create',
            'store' => 'superadmin.gedung.store',
            'show' => 'superadmin.gedung.show',
            'edit' => 'superadmin.gedung.edit',
            'update' => 'superadmin.gedung.update',
            'destroy' => 'superadmin.gedung.destroy',
        ]
    ]);
    
    // Ruang routes
    Route::resource('superadmin/ruang', RuangController::class, [
        'names' => [
            'index' => 'superadmin.ruang.index',
            'create' => 'superadmin.ruang.create',
            'store' => 'superadmin.ruang.store',
            'show' => 'superadmin.ruang.show',
            'edit' => 'superadmin.ruang.edit',
            'update' => 'superadmin.ruang.update',
            'destroy' => 'superadmin.ruang.destroy',
        ]
    ]);
    Route::get('superadmin/ruang-availability', [RuangController::class, 'availability'])->name('superadmin.ruang.availability');
    
    // User routes
    Route::resource('superadmin/users', UserController::class, [
        'names' => [
            'index' => 'superadmin.users.index',
            'create' => 'superadmin.users.create',
            'store' => 'superadmin.users.store',
            'show' => 'superadmin.users.show',
            'edit' => 'superadmin.users.edit',
            'update' => 'superadmin.users.update',
            'destroy' => 'superadmin.users.destroy',
        ]
    ]);
    
    // Reset password route
    Route::patch('superadmin/users/{user}/reset-password', [UserController::class, 'resetPassword'])
         ->name('superadmin.users.reset-password');
});
