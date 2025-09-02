<?php

use Illuminate\Support\Facades\Route;

// import usercontroller
use App\Http\Controllers\Backends\HomeController;


Route::get('/', [HomeController::class, 'index'])->name('home');
