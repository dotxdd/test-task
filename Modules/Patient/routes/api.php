<?php

use Illuminate\Support\Facades\Route;
use Modules\Patient\App\Http\Controllers\Api\AuthController;
use Modules\Patient\App\Http\Controllers\Api\ResultsController;
Route::post('login', [AuthController::class, 'login']);
Route::get('results', [ResultsController::class, 'index']);