<?php

use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TrainingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::apiResource('trainings', TrainingController::class);
Route::get('trainings/{training}/registrations', [TrainingController::class, 'registrationsOfTraining']);
Route::apiResource('registrations', RegistrationController::class);
