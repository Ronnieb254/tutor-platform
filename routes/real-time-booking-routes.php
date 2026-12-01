<?php

use App\Http\Controllers\RealTimeBookingController;
use Illuminate\Support\Facades\Route;

// ─── Real-Time Booking Routes ────────────────────────────────────────────────

Route::middleware('auth')->group(function () {
    
    // ─── Tutor Routes ────────────────────────────────────────────────────────
    Route::middleware('role:tutor')->prefix('tutor')->name('tutor.')->group(function () {
        // Go online/offline
        Route::post('/go-online', [RealTimeBookingController::class, 'goOnline'])->name('go-online');
        Route::post('/go-offline', [RealTimeBookingController::class, 'goOffline'])->name('go-offline');
        Route::post('/extend-online', [RealTimeBookingController::class, 'extendOnlineTime'])->name('extend-online');
        
        // Check if needs extension prompt (AJAX)
        Route::get('/check-extension', [RealTimeBookingController::class, 'checkExtensionNeeded'])->name('check-extension');
        Route::get('/online-status', [RealTimeBookingController::class, 'getTutorOnlineStatus'])->name('online-status');
        
        // Accept/decline booking requests
        Route::post('/bookings/{booking}/accept', [RealTimeBookingController::class, 'acceptBooking'])->name('bookings.accept');
        Route::post('/bookings/{booking}/decline', [RealTimeBookingController::class, 'declineBooking'])->name('bookings.decline');
    });

    // ─── Student Routes ──────────────────────────────────────────────────────
    Route::middleware('role:student,parent')->group(function () {
        // View online tutors
        Route::get('/online-tutors', [RealTimeBookingController::class, 'viewOnlineTutors'])->name('online-tutors');
        
        // Request instant booking
        Route::post('/instant-booking/request', [RealTimeBookingController::class, 'requestInstantBooking'])->name('instant-booking.request');
        
        // Waiting for tutor response
        Route::get('/bookings/{booking}/waiting', [RealTimeBookingController::class, 'waitingForResponse'])->name('bookings.waiting');
        Route::get('/bookings/{booking}/status', [RealTimeBookingController::class, 'checkBookingStatus'])->name('bookings.status');
    });
});
