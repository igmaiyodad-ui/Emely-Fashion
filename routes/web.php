<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Returns the look cards (HTML partial) for a given temperature / weather.
Route::get('/suggestions', [HomeController::class, 'suggestions'])->name('suggestions');
