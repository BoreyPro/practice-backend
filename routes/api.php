<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\StudentController;
use App\Http\Controllers\API\SubjectController;
use App\Http\Controllers\API\StudyController;

Route::apiResource('students', StudentController::class);
Route::apiResource('subjects', SubjectController::class);
Route::apiResource('studies', StudyController::class);
