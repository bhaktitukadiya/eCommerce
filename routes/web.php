<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StateController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('states', StateController::class);

