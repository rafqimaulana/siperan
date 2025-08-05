<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GPSController;

Route::post('/gps/store', [GPSController::class, 'store']);
Route::get('/latest-locations', [GPSController::class, 'latest']);
