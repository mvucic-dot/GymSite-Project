<?php
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/programs', [HomeController::class, 'programs'])->name('programs');
Route::get('/pricing', [HomeController::class, 'pricing'])->name('pricing');
Route::get('/trainers', [HomeController::class, 'trainers'])->name('trainers');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');