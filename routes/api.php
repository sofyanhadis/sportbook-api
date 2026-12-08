<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CourtController;
use Illuminate\Support\Facades\Route;

Route::apiResource('courts', CourtController::class);
Route::apiResource('bookings', BookingController::class);