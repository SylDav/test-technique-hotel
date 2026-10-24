<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\StayController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('stays', StayController::class);

Route::resource('customers', CustomerController::class);

Route::redirect('', '/stays');