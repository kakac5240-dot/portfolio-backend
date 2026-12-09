<?php

use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/portfolio', [PortfolioController::class, 'index']);

// 5 envois par minute maximum (anti-spam)
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1');
