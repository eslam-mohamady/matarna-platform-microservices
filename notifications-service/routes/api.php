<?php

use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::post('/notifications', [NotificationController::class, 'store']);
Route::get('/notifications', [NotificationController::class, 'index']);

Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::select('select 1');
        $db = 'up';
    } catch (\Throwable $e) {
        $db = 'down';
    }

    return response()->json(['service' => 'notifications', 'status' => 'ok', 'db' => $db]);
});
