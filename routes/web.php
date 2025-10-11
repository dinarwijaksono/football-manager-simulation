<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomePageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomePageController::class, 'index']);
Route::get('/setting', [HomePageController::class, 'setting']);
Route::get('/create-profile', [HomePageController::class, 'createProfile']);
Route::get('/select-club', [HomePageController::class, 'selectClub']);

Route::get('/dashboard', [DashboardController::class, 'index']);
