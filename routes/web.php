<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AttendeeController;
use App\Http\Controllers\Organiser\EventController as OrganiserEventController;
use App\Http\Controllers\WaitlistController;
// Public routes
Route::get('/', [EventController::class, 'index'])->name('home');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventController::class, 'show'])->name('events.show');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
    
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [LoginController::class, 'logout'])->name('logout');
});

// Attendee routes
Route::middleware(['auth'])->group(function () {
    Route::post('/events/{event}/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [AttendeeController::class, 'myBookings'])->name('attendee.bookings');
    
});

// Organiser routes
Route::middleware('auth')->prefix('organiser')->name('organiser.')->group(function () {
    Route::get('/dashboard', [OrganiserEventController::class, 'dashboard'])->name('dashboard');
    Route::get('/events/create', [OrganiserEventController::class, 'create'])->name('events.create');
    Route::post('/events', [OrganiserEventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [OrganiserEventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [OrganiserEventController::class, 'update'])->name('events.update');
    Route::delete('/events/{event}', [OrganiserEventController::class, 'destroy'])->name('events.destroy');
    Route::delete('/events/{event}/my-booking', [BookingController::class, 'destroyByEvent'])->name('bookings.destroy-by-event');
});

// Booking routes (protected)
Route::middleware(['auth'])->group(function () {
    Route::post('/events/{event}/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::delete('/bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
     Route::delete('/events/{event}/bookings', [BookingController::class, 'destroyByEvent'])->name('bookings.destroy-by-event');
});

// Waitlist routes
Route::middleware(['auth'])->group(function () {
    Route::post('/events/{event}/waitlist', [WaitlistController::class, 'join'])->name('waitlist.join');
    Route::delete('/events/{event}/waitlist', [WaitlistController::class, 'leave'])->name('waitlist.leave');
    Route::get('/my-waitlists', [WaitlistController::class, 'index'])->name('waitlist.index');
});

// Organiser waitlist management
Route::middleware('auth')->group(function () {
    Route::get('/organiser/events/{event}/waitlist', [WaitlistController::class, 'manage'])->name('organiser.waitlist.manage');
});
// Waitlist management route
    Route::get('/events/{event}/waitlist', [WaitlistController::class, 'manage'])->name('waitlist.manage');


// Waitlist routes (for attendees)
Route::middleware(['auth'])->group(function () {
    Route::post('/events/{event}/waitlist', [WaitlistController::class, 'join'])->name('waitlist.join');
    Route::delete('/events/{event}/waitlist', [WaitlistController::class, 'leave'])->name('waitlist.leave');
    Route::get('/my-waitlists', [WaitlistController::class, 'index'])->name('waitlist.index');
});    
