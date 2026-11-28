<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index']);
// مهم: /products/search لازم تيجي قبل /products/{id}
// عشان كلمة search متتفسرش كأنها id
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/categories/{id}/products', [ProductController::class, 'byCategory']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::post('/products/{id}/reserve', [ProductController::class, 'reserve']);
Route::post('/products/{id}/restore', [ProductController::class, 'restore']);

Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $db = 'up';
    } catch (\Throwable $e) {
        $db = 'down';
    }

    return response()->json(['service' => 'catalog', 'status' => 'ok', 'db' => $db]);
});
