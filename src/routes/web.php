<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterStep1Controller;
use App\Http\Controllers\Auth\RegisterStep2Controller;
use App\Http\Controllers\Auth\WeightController;


Route::middleware('guest')->group(function(){
    Route::get('/register/step1', [RegisterStep1Controller::class, 'create'])->name('register.step1');
    Route::post('/register/step1', [RegisterStep1Controller::class, 'store'])->name('register.step1.store');
    Route::get('/register/step2', [RegisterStep2Controller::class, 'create'])->name('register.step2');
    Route::post('/register/step2', [RegisterStep2Controller::class, 'store'])->name('register.step2.store');
    });

Route::middleware('auth')->group(function () {
    Route::get('/weight_logs', [WeightController::class, 'index']);
    Route::get('/weight_logs/search', [WeightController::class, 'getSearch']);
    Route::get('/weight_logs/{weightLogId}', [WeightController::class, 'getDetail']);
    Route::post('/weight_logs/create', [WeightController::class, 'create'])->name('weightlogs.create');
    Route::post('/weight_logs/{:weightLogId}/update', [WeightController::class, 'update']);
    Route::post('/weight_logs/{:weightLogId}/delete', [WeightController::class, 'destroy']);
    Route::post('/weight_logs/goal_setting', [WeightController::class, 'setting']);
});