<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\CinemaHallController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ShowtimeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::apiResource('movies', MovieController::class)->only(['index', 'show']);

Route::apiResource('movies', MovieController::class)->except(['index','show'])->middleware('auth:sanctum');

Route::apiResource('seats', SeatController::class)->except(['store', 'index','show'])->middleware('auth:sanctum');;
Route::apiResource('cinema-halls', CinemaHallController::class)->only(['index','show']);
Route::apiResource('cinema-halls', CinemaHallController::class)->except(['index','show'])->middleware('auth:sanctum');

Route::get('/bookings/mine', [BookingController::class, 'myBookings'])->middleware('auth:sanctum');
Route::apiResource('/bookings', BookingController::class)->middleware('auth:sanctum');

Route::apiResource('showtimes', ShowtimeController::class)->only(['index','show']);
Route::apiResource('showtimes', ShowtimeController::class)->except(['index','show'])->middleware('auth:sanctum');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');


Route::get('/test', function () {
    return response()->json(['message' => 'Hello from Laravel!']);
});