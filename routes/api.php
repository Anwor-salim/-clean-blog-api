<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\CommentController;
Route::prefix('auth')->group(function () {

    // Public Routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // Protected Routes
    Route::middleware('auth:sanctum')->group(function () {

        Route::get('profile', [AuthController::class, 'profile']);
        Route::put('profile', [AuthController::class, 'update']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::apiResource('categories', CategoryController::class);
        Route::apiResource('tags', TagController::class);
        Route::apiResource('posts', PostController::class);
         Route::patch(
        'posts/{id}/publish',
        [PostController::class,'publish']
    );

Route::apiResource('comments', CommentController::class);

Route::patch('comments/{comment}/approve', [CommentController::class,'approve']);

Route::get('comments/pending', [CommentController::class,'pending']);

Route::get('posts/{post}/comments', [CommentController::class,'commentsByPost']);
    });
});

