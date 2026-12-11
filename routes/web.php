<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomestayController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomestayController as AdminHomestayController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\RoomController;
use Illuminate\Http\Request;
/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// Authentication
Route::middleware('guest')->group(function() {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Profile
Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password');

// Bookings
Route::prefix('bookings')->name('bookings.')->group(function() {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::get('/create', [BookingController::class, 'create'])->name('create');
    Route::post('/', [BookingController::class, 'store'])->name('store');
    Route::get('/{id}', [BookingController::class, 'show'])->name('show');
    Route::put('/{id}/cancel', [BookingController::class, 'cancel'])->name('cancel');
    Route::get('/{id}/qr', [BookingController::class, 'showQR'])->name('qr');
    Route::get('/{id}/payment', [BookingController::class, 'payment'])->name('payment');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Homestays (Public)
Route::get('/homestays', [HomestayController::class, 'index'])->name('homestays.index');
Route::get('/homestays/{id}', [HomestayController::class, 'show'])->name('homestays.show');
Route::get('/homestays/{id}/reviews', [HomestayController::class, 'reviews'])->name('homestays.reviews');



     Route::prefix('payments')->name('payments.')->group(function() {
        Route::get('/create/{booking}', function($bookingId) {
            $booking = \App\Models\Booking::with(['room.homestay', 'user'])
                ->where('user_id', auth()->id())
                ->findOrFail($bookingId);
            
            return view('payments.create', compact('booking'));
        })->name('create');
        
        Route::post('/process', [App\Http\Controllers\PaymentController::class, 'createPayment'])
            ->name('process');
                Route::post('/store', [PaymentController::class, 'createPayment'])->name('store'); // ⭐ THAY ĐỔI

        Route::get('/vnpay/return', [App\Http\Controllers\PaymentController::class, 'vnpayReturn'])
            ->name('vnpay.return');
    });
    

    // Reviews
    Route::prefix('reviews')->name('reviews.')->group(function() {
        Route::get('/', [ReviewController::class, 'index'])->name('index');
        Route::post('/', [ReviewController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [ReviewController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ReviewController::class, 'update'])->name('update');
        Route::delete('/{id}', [ReviewController::class, 'destroy'])->name('destroy');

    });
Route::get('/rooms/{id}/details', [App\Http\Controllers\RoomController::class, 'getDetails'])->name('rooms.details');



Route::prefix('admin')->name('admin.')->middleware([ 'admin'])->group(function() {
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Homestays Management
    Route::resource('homestays', AdminHomestayController::class);
    Route::post('homestays/{id}/images', [AdminHomestayController::class, 'uploadImages'])->name('homestays.images.upload');
    Route::delete('homestays/images/{imageId}', [AdminHomestayController::class, 'deleteImage'])->name('homestays.images.delete');
    
    // Rooms Management
    Route::prefix('homestays/{homestayId}/rooms')->name('rooms.')->group(function() {
        Route::get('/', [AdminHomestayController::class, 'rooms'])->name('index');
        Route::get('/create', [AdminHomestayController::class, 'createRoom'])->name('create');
        Route::post('/', [AdminHomestayController::class, 'storeRoom'])->name('store');
        Route::get('/{roomId}/edit', [AdminHomestayController::class, 'editRoom'])->name('edit');
        Route::put('/{roomId}', [AdminHomestayController::class, 'updateRoom'])->name('update');
        Route::delete('/{roomId}', [AdminHomestayController::class, 'destroyRoom'])->name('destroy');
    });
    
    // Bookings Management
    Route::resource('bookings', AdminBookingController::class)->only(['index', 'show']);
    Route::put('bookings/{id}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::put('bookings/{id}/check-in', [AdminBookingController::class, 'checkIn'])->name('bookings.checkin');
    Route::put('bookings/{id}/check-out', [AdminBookingController::class, 'checkOut'])->name('bookings.checkout');
    Route::put('bookings/{id}/confirm', [AdminBookingController::class, 'confirm'])
    ->name('bookings.confirm');
    Route::put('bookings/{id}/cancel', [AdminBookingController::class, 'cancel'])
    ->name('bookings.cancel');

    // Users Management
    Route::resource('users', AdminUserController::class);
    // Tags Management
    Route::resource('tags', AdminTagController::class)->except(['show']);

    // Reports
    Route::prefix('reports')->name('reports.')->group(function() {
        Route::get('/', [AdminReportController::class, 'index'])->name('index');
        Route::get('/revenue', [AdminReportController::class, 'revenue'])->name('revenue');
        Route::get('/bookings', [AdminReportController::class, 'bookings'])->name('bookings');
        Route::get('/occupancy', [AdminReportController::class, 'occupancy'])->name('occupancy');
        Route::get('/export/revenue', [AdminReportController::class, 'exportRevenue'])->name('export.revenue');
        Route::get('/export/bookings', [AdminReportController::class, 'exportBookings'])->name('export.bookings');
    });
}); 


