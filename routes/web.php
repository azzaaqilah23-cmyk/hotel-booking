<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\WeatherController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservationController;


Route::get('/', [RoomController::class, 'home'])->name('home');

Route::get('/rooms-page', [RoomController::class, 'guestRooms'])
    ->name('rooms.page');

Route::get('/booking', function () {return view('booking');})
   ->name('booking');

Route::post('/booking', [ReservationController::class, 'store'])
    ->name('booking.store');

Route::get('/blog', [BlogController::class, 'index'])
    ->name('blog.index');

Route::get('/weather', [WeatherController::class, 'index'])
    ->name('weather');

Route::get('/contact', function () {return view('contact');})
   ->name('contact');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/admin/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');
    
    Route::get('/user/dashboard', [DashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/admin/rooms', [RoomController::class, 'index'])
        ->name('admin.rooms');

    Route::get('/admin/rooms/create', [RoomController::class, 'create'])
        ->name('rooms.create');

    Route::post('/admin/rooms', [RoomController::class, 'store'])
        ->name('rooms.store');

    Route::get('/admin/rooms/{id}/edit', [RoomController::class, 'edit'])
        ->name('rooms.edit');

    Route::put('/admin/rooms/{id}', [RoomController::class, 'update'])
        ->name('rooms.update');

    Route::delete('/admin/rooms/{id}', [RoomController::class, 'destroy'])
        ->name('rooms.destroy');

    Route::get('/reservations', [ReservationController::class, 'index'])
        ->name('reservations.index');

    Route::put('/reservations/{id}/status', [ReservationController::class, 'updateStatus'])
        ->name('reservations.status');

    Route::get('/admin/blog', [AdminBlogController::class, 'index'])
       ->name('admin.blog');

    Route::get('/admin/blog/create', [AdminBlogController::class, 'create'])
      ->name('admin.blog.create');

    Route::post('/admin/blog', [AdminBlogController::class, 'store'])
      ->name('admin.blog.store');

    Route::get('/admin/blog/{id}/edit', [AdminBlogController::class, 'edit'])
      ->name('admin.blog.edit');

    Route::put('/admin/blog/{id}', [AdminBlogController::class, 'update'])
      ->name('admin.blog.update');

    Route::delete('/admin/blog/{id}', [AdminBlogController::class, 'destroy'])
      ->name('admin.blog.destroy');

});

