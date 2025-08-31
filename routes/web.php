<?php

use Illuminate\Support\Facades\Route;

// import usercontroller
use App\Http\Controllers\Backend\HomeController;


Route::get('/', [HomeController::class, 'index'])->name('home');
