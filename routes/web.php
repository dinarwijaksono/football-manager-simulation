<?php

use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomePageController::class, 'index']);
Route::get('/setting', [HomePageController::class, 'setting']);
Route::get('/select-club', [HomePageController::class, 'selectClub']);
