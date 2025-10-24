<?php
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReviewController;

Route::middleware('auth:sanctum')->group(function () {
    // CRUD Usuarios
    Route::get('/users',        [UserController::class, 'index']);
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users',       [UserController::class, 'store']);
    Route::match(['put','patch'],'/users/{user}', [UserController::class, 'update']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);

    // Estadísticas
    Route::get('/users/stats', [UserController::class, 'stats']);
 // Productos CRUD
    Route::get('/products',        [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::post('/products',       [ProductController::class, 'store']);
    Route::match(['put','patch'],'/products/{product}', [ProductController::class, 'update']);
    Route::delete('/products/{product}', [ProductController::class, 'destroy']);

    // Reviews
    Route::get('/products/{product}/reviews', [ReviewController::class, 'index']);
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store']);
    Route::delete('/products/{product}/reviews', [ReviewController::class, 'destroy']);

    // Promedio por producto
    Route::get('/products/{product}/rating', [ReviewController::class, 'average']);

    // Top rated product
    Route::get('/products/top-rated', [ProductController::class, 'topRated']);

});
