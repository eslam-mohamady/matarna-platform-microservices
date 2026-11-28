<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
    return response()->json(['service' => 'gateway', 'status' => 'ok']);
});

function forward(string $base, Request $request, string $path)
{
    $forward = Http::withHeaders([
        'Authorization' => $request->header('Authorization'),
        'X-Correlation-ID' => app('correlation_id'),
        'Accept' => 'application/json',
    ])->timeout(10);

    $url = $base.'/api/'.$path.($request->getQueryString() ? '?'.$request->getQueryString() : '');

    $response = match (strtolower($request->method())) {
        'get' => $forward->get($url),
        'post' => $forward->post($url, $request->all()),
        'put' => $forward->put($url, $request->all()),
        'delete' => $forward->delete($url),
        default => $forward->get($url),
    };

    return response($response->body(), $response->status())
        ->header('Content-Type', 'application/json');
}

Route::middleware(\App\Http\Middleware\CheckToken::class)->group(function () {
    Route::any('/products/{path?}', fn (Request $r, $path = '') => forward('http://127.0.0.1:8001', $r, 'products'.($path ? '/'.$path : '')))->where('path', '.*');
    Route::any('/categories/{path?}', fn (Request $r, $path = '') => forward('http://127.0.0.1:8001', $r, 'categories'.($path ? '/'.$path : '')))->where('path', '.*');
    Route::any('/reviews/{path?}', fn (Request $r, $path = '') => forward('http://127.0.0.1:8006', $r, 'reviews'.($path ? '/'.$path : '')))->where('path', '.*');
    Route::any('/payments/{path?}', fn (Request $r, $path = '') => forward('http://127.0.0.1:8005', $r, 'payments'.($path ? '/'.$path : '')))->where('path', '.*');
    Route::any('/orders/{path?}', fn (Request $r, $path = '') => forward('http://127.0.0.1:8003', $r, 'orders'.($path ? '/'.$path : '')))->where('path', '.*');
});
