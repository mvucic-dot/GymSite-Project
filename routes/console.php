<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index']);
Route::get('/programs', [HomeController::class, 'programs']);
Route::get('/pricing', [HomeController::class, 'pricing']);
Route::get('/trainers', [HomeController::class, 'trainers']);
Route::get('/contact', [HomeController::class, 'contact']);