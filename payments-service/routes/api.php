<?php

use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::post('/payments', [PaymentController::class, 'store']);
Route::get('/payments', [PaymentController::class, 'index']);

Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $db = 'up';
    } catch (\Throwable $e) {
        $db = 'down';
    }

    return response()->json(['service' => 'payments', 'status' => 'ok', 'db' => $db]);
});
