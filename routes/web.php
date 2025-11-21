<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

// Home page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Language switcher
Route::get('/locale/{locale}', [HomeController::class, 'setLocale'])->name('locale');

// Email subscription
Route::post('/subscribe', [SubscriberController::class, 'subscribe'])->name('subscribe');
