<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InsightController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/generate-insight', [InsightController::class, 'generate'])->name('generate-insight');
