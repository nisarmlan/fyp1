<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PaymentController;
// use Illuminate\Support\Facades\Auth;


Route::get('/', function () {
    return redirect()->route('login');
});

Route::resource('admins', AdminController::class);
Route::resource('bookings', BookingController::class);
Route::resource('rooms', RoomController::class);
Route::resource('staff', StaffController::class);
Route::resource('students', StudentController::class);


Auth::routes();



Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::middleware('auth')->group(function () {

    Route::get('/profile', [UserController::class, 'showProfile'])->name('users.profile');

    //change password form
    Route::get('/change-password', [UserController::class, 'showChangePasswordForm'])->name('users.change-password');
    Route::post('/change-password', [UserController::class, 'updatePassword'])->name('users.update-password');

    Route::get('/edit-profile', [UserController::class, 'edit'])->name('users.edit-profile');
    Route::put('/edit-profile', [UserController::class, 'update'])->name('users.update-profile');

    Route::get('/confirm', [App\Http\Controllers\RoomController::class, 'confirm'])->name('rooms.confirm');
    Route::get('/results', [App\Http\Controllers\RoomController::class, 'results'])->name('rooms.results');
    Route::get('/booking/list', [App\Http\Controllers\BookingController::class, 'list'])->name('bookings.list');

    // Route::get('/payment', [App\Http\Controllers\RoomController::class, 'payment'])->name('rooms.payment');
    Route::get('/rooms/payment', [RoomController::class, 'payment'])->name('rooms.payment');
    // Route::get('/payment-page', [App\Http\Controllers\RoomController::class, 'payment'])->name('rooms.payment');
    Route::get('/get-blocks/{residencyId}', [App\Http\Controllers\RoomController::class, 'getBlocks'])->name('rooms.block');
    Route::get('/get-house/{level}/{blockId}', [App\Http\Controllers\RoomController::class, 'getHouse'])->name('rooms.getHouse');
    Route::get('/get-rooms/{level}/{blockId}', [App\Http\Controllers\RoomController::class, 'getRoomTypes'])->name('rooms.getRoomTypes');

    Route::get('/bookings/create', [BookingController::class, 'create'])->name('bookings.create');
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/get-room-option/{houseId}', [App\Http\Controllers\RoomController::class, 'getRoom'])->name('rooms.getRoom');
    Route::post('/rooms/form', [App\Http\Controllers\RoomController::class, 'form'])->name('rooms.form');
    Route::post('/rooms/formw', [App\Http\Controllers\RoomController::class, 'form2'])->name('rooms.form2');
    Route::post('/pay', [PaymentController::class, 'pay'])->name('payment.pay');
    Route::get('/payment-return', [PaymentController::class, 'handleReturn'])->name('payment.return');
    Route::post('/payment-callback', [PaymentController::class, 'handleCallback'])->name('payment.callback');

    Route::get('/rooms', [RoomController::class, 'list'])->name('rooms.list');
    Route::post('/rooms/{id}/status', [RoomController::class, 'updateStatus'])->name('rooms.updateStatus');

});

