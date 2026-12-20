<?php

use App\Http\Controllers\BrowseController;
use App\Http\Controllers\ComparisonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [BrowseController::class, 'competition'])->name('competition');
Route::get('/teams', [BrowseController::class, 'teams'])->name('teams');
Route::get('/teams/{team}', [BrowseController::class, 'team'])->where('team', '.*')->name('team');
Route::get('/players', [BrowseController::class, 'players'])->name('players');
Route::get('/leaderboards', [BrowseController::class, 'leaderboards'])->name('leaderboards');
Route::get('/matchups', [ComparisonController::class, 'index'])->name('matchups');
Route::post('/matchups', [ComparisonController::class, 'index']);
