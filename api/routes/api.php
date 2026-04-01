<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PostController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\AdController;

Route::apiResource('posts', PostController::class)->only(['index', 'show']);

Route::post('/login', [UserController::class, 'login']);

Route::get('/ads', [AdController::class, 'index']);
Route::get('/ads/{id}', [AdController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [UserController::class, 'logout']);
    Route::get('/user', [UserController::class, 'show']);
    Route::put('/user', [UserController::class, 'update']);
    Route::put('/user/password', [UserController::class, 'updatePassword']);
    Route::post('/user/avatar', [UserController::class, 'updateAvatar']);
    Route::get('/user/posts', [PostController::class, 'indexUser']);
    Route::get('/user/posts/{id}', [PostController::class, 'showUser']);
    Route::post('/user/posts', [PostController::class, 'store']);
    Route::put('/user/posts/{id}', [PostController::class, 'update']);
    Route::delete('/user/posts/{id}', [PostController::class, 'destroy']);
    Route::get('/user/ads', [AdController::class, 'indexUser']);
    Route::post('/user/ads', [AdController::class, 'store']);
    Route::put('/user/ads/{id}', [AdController::class, 'update']);
    Route::delete('/user/ads/{id}', [AdController::class, 'destroy']);
});

Route::get('/ping', function () {
  return response()->json([
      'message' => 'API OK',
      'time' => now()
  ]);
});
