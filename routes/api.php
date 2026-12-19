<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\User;
use App\Http\Controllers\Api\Admin;

/*
|--------------------------------------------------------------------------
| USER APIs  →  /api/user/...
|--------------------------------------------------------------------------
*/
Route::prefix('user')->group(function () {

    // Public (no token needed)
    Route::post('/register', [User\AuthController::class, 'register']);
    Route::post('/login',    [User\AuthController::class, 'login']);

    // Protected (token required)
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [User\AuthController::class, 'logout']);

        // Articles CRUD
        Route::get('/articles',          [User\ArticleController::class, 'index']);
        Route::post('/articles',         [User\ArticleController::class, 'store']);
        Route::get('/articles/{id}',     [User\ArticleController::class, 'show']);
        Route::put('/articles/{id}',     [User\ArticleController::class, 'update']);
        Route::delete('/articles/{id}',  [User\ArticleController::class, 'destroy']);
    });
});

/*
|--------------------------------------------------------------------------
| ADMIN APIs  →  /api/admin/...
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->group(function () {

    // Public (no token needed)
    Route::post('/login', [Admin\AuthController::class, 'login']);

    // Protected (admin token required)
    Route::middleware('admin.api')->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout']);

        // User management
        Route::get('/users',          [Admin\UserController::class, 'index']);
        Route::post('/users',         [Admin\UserController::class, 'store']);
        Route::get('/users/{id}',     [Admin\UserController::class, 'show']);
        Route::put('/users/{id}',     [Admin\UserController::class, 'update']);
        Route::delete('/users/{id}',  [Admin\UserController::class, 'destroy']);

        // Article moderation
        Route::get('/articles',                   [Admin\ArticleController::class, 'index']);
        Route::get('/articles/pending',           [Admin\ArticleController::class, 'pending']);
        Route::post('/articles/{id}/approve',     [Admin\ArticleController::class, 'approve']);
        Route::post('/articles/{id}/reject',      [Admin\ArticleController::class, 'reject']);
        Route::delete('/articles/{id}',           [Admin\ArticleController::class, 'destroy']);
    });
});
