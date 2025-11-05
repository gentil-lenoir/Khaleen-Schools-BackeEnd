<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CheckRegistration;

Route::get('/', function () {
    return view('welcome');
});

