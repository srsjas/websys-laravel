<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    
    if(session()->has('user'))
    {
        return redirect('/dashboard');
    }
    return view('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


