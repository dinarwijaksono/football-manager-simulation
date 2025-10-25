<?php

use App\Http\Controllers\ClubController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TimetableController;
use App\Http\Middleware\OnlyFirstCurrentDateMiddleware;
use App\Http\Middleware\OnlyGuest;
use App\Http\Middleware\OnlySelectProfile;
use Illuminate\Support\Facades\Route;

// HomePage
Route::get('/', [HomePageController::class, 'index'])->middleware(OnlyGuest::class);
Route::get('/setting', [HomePageController::class, 'setting'])->middleware(OnlyGuest::class);
Route::get('/create-profile', [HomePageController::class, 'createProfile'])->middleware(OnlyGuest::class);
Route::post('/store-profile', [HomePageController::class, 'storeProfile'])->middleware(OnlyGuest::class);
Route::delete('/delete-session', [HomePageController::class, 'deleteSession'])->middleware(OnlySelectProfile::class);
Route::get('/select-club', [HomePageController::class, 'selectClub'])->middleware([OnlySelectProfile::class, OnlyFirstCurrentDateMiddleware::class]);
Route::get('/list-profile', [HomePageController::class, 'listProfile'])->middleware(OnlyGuest::class);
Route::post('/continue-game/{profileId}', [HomePageController::class, 'continueGame'])->middleware(OnlyGuest::class);
Route::delete('/delete-profile/{profileId}', [HomePageController::class, 'deleteProfile'])->middleware(OnlyGuest::class);

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(OnlySelectProfile::class);

// timetable
Route::get('/timetable', [TimetableController::class, 'index'])->middleware(OnlySelectProfile::class);
Route::get('/timetable/match-result/{id}', [TimetableController::class, 'matchResult'])->middleware(OnlySelectProfile::class);

// profile
Route::get('/profile', [ProfileController::class, 'profileDetail'])->middleware(OnlySelectProfile::class);

// Club
Route::get('/club/info/{clubId}', [ClubController::class, 'info'])->middleware(OnlySelectProfile::class);
Route::get('/club/detail-club/{clubId}/timetable', [ClubController::class, 'timetable'])->middleware(OnlySelectProfile::class);
Route::get('/club/history/{clubId}', [ClubController::class, 'history'])->middleware(OnlySelectProfile::class);

// Competition
Route::get('/competition', [CompetitionController::class, 'competition'])->middleware(OnlySelectProfile::class);
Route::get('/competition/info/{competitionId}', [CompetitionController::class, 'competitionInfo'])->middleware(OnlySelectProfile::class);
Route::get('/competition/standing/{competitionId}', [CompetitionController::class, 'standing'])->middleware(OnlySelectProfile::class);
Route::get('/competition/timetable/{competitionId}', [CompetitionController::class, 'timetable'])->middleware(OnlySelectProfile::class);
