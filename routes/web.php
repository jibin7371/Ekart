<?php

use App\Http\Controllers\user\HomepageController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomepageController::class,'home'])->name('home');
