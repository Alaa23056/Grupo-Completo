<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ActividadController;

Route::get('/', [ActividadController::class, 'index']);