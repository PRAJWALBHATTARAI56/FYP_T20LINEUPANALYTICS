<?php

use App\Http\Controllers\ComparisonController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ComparisonController::class, 'index']);
