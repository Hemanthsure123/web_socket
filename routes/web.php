<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;

Route::post('/send-message', [MessageController::class, 'send']);

Route::get('/', function () {
    return view('welcome');
});


Route::get('/', [MessageController::class, 'index']);