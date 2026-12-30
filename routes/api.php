<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\SyncController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::post('/authentication', [AuthController::class, 'authentication']);
    Route::post('/verification', [AuthController::class, 'verification']);

    Route::middleware('auth:sanctum')->group(function () {

        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/sync', [SyncController::class, 'index']);
        Route::post('/learning', [SyncController::class, 'addLearning']);
        Route::post('/review', [SyncController::class, 'addReview']);

        Route::post('/userCourses/active', [UserController::class, 'setActiveCourse']);
        Route::post('/userCourses', [UserController::class, 'addToUserCourses']);
        Route::delete('/userCourses/{id}', [UserController::class, 'deleteUserCourse']);
    });
});
