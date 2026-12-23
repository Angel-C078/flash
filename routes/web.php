<?php

use App\Http\Controllers\InstaController;
use Illuminate\Support\Facades\Route;

Route::get('/',[InstaController::class,'index'])->name('index');

Route::post('/',[InstaController::class,'store'])->name('store');

