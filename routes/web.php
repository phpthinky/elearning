<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReloskopController;

Route::get('/', [ReloskopController::class, 'index']);
