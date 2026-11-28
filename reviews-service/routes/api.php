<?php

use App\Http\Controllers\Api\ReviewController;
use Illuminate\Support\Facades\Route;

Route::post('/reviews', [ReviewController::class, 'store']);
Route::get('/reviews/product/{id}', [ReviewController::class, 'forProduct']);
Route::get('/reviews/product/{id}/average', [ReviewController::class, 'average']);

Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $db = 'up';
    } catch (\Throwable $e) {
        $db = 'down';
    }

    return response()->json(['service' => 'reviews', 'status' => 'ok', 'db' => $db]);
});
