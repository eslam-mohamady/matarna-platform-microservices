<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer'],
            'user_id' => ['required', 'integer'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Http::timeout(3)->get("http://127.0.0.1:8001/api/products/{$data['product_id']}");

        if ($product->failed()) {
            return response()->json(['message' => 'Product not found'], 422);
        }

        $review = Review::create($data);

        return response()->json($review, 201);
    }

    public function forProduct(int $productId)
    {
        return response()->json(
            Review::where('product_id', $productId)->latest()->get()
        );
    }

    public function average(int $productId)
    {
        $reviews = Review::where('product_id', $productId);

        return response()->json([
            'product_id' => $productId,
            'count' => $reviews->count(),
            'average' => round((float) $reviews->avg('rating'), 2),
        ]);
    }
}
