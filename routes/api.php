<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClickLogController;


Route::post('/click-log', [ClickLogController::class, 'store']);
Route::get('/click-log/top', [ClickLogController::class, 'topClicks']);



