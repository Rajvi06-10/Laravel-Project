<?php

use App\Http\Controllers\BookingController;
use Illuminate\Support\Facades\Route;

// Redirect the root URL to the bookings listing
Route::get('/', function () {
    return redirect()->route('bookings.index');
});

// Full CRUD resource routes for bookings
Route::resource('bookings', BookingController::class);
