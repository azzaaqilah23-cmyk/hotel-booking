<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RoomApiController;
use App\Http\Controllers\Api\WeatherApiController;
use App\Http\Controllers\Api\ReservationApiController;

Route::get('/home', [RoomApiController::class, 'home']);

Route::get('/weather', [WeatherApiController::class, 'index']);

Route::get('/rooms', [RoomApiController::class, 'index']);

Route::get('/rooms/{id}', [RoomApiController::class, 'show']);

Route::post('/rooms', [RoomApiController::class, 'store']);

Route::put('/rooms/{id}', [RoomApiController::class, 'update']);

Route::delete('/rooms/{id}', [RoomApiController::class, 'destroy']);

Route::get('/reservations', [ReservationApiController::class, 'index']);

Route::get('/reservations/{id}', [ReservationApiController::class, 'show']);

Route::post('/reservations', [ReservationApiController::class, 'store']);

Route::put('/reservations/{id}/status', [ReservationApiController::class, 'updateStatus']);

Route::delete('/reservations/{id}', [ReservationApiController::class, 'destroy']);