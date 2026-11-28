<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

Route::post('/orders', [OrderController::class, 'store']);
Route::get('/orders/{id}', [OrderController::class, 'show']);
Route::post('/orders/{id}/mark-paid', [OrderController::class, 'markPaid']);
Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);

Route::get('/demo/catalog/{id}', function (int $id) {
    $catalog = app(\App\Services\CatalogClient::class);

    try {
        $product = $catalog->getProduct($id);
    } catch (\App\Exceptions\CircuitOpenException $e) {
        return response()->json([
            'source' => 'fallback',
            'message' => 'catalog unavailable, circuit open',
        ], 503);
    } catch (\Throwable $e) {
        return response()->json([
            'source' => 'catalog',
            'error' => 'request failed',
        ], 502);
    }

    return response()->json(['source' => 'catalog', 'product' => $product]);
});

Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $db = 'up';
    } catch (\Throwable $e) {
        $db = 'down';
    }

    return response()->json(['service' => 'orders', 'status' => 'ok', 'db' => $db]);
});
