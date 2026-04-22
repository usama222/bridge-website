<?php

use App\Http\Controllers\Auth\BridgeAuthController;
use App\Http\Controllers\LandingController;
use Illuminate\Support\Facades\Route;

Route::get('/', LandingController::class)->name('landing');

Route::get('/login', function () {
    return redirect()->route('landing')->with('open_modal', 'login');
})->name('bridge.login.page');

Route::get('/signup', function () {
    return redirect()->route('landing')->with('open_modal', 'signup');
})->name('bridge.signup.page');

Route::post('/signup', [BridgeAuthController::class, 'register'])->name('bridge.signup');
Route::post('/login', [BridgeAuthController::class, 'login'])->name('bridge.login');