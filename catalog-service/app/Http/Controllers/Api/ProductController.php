<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ProductController extends Controller
{
    public function __construct(private ProductRepository $products)
    {
    }

    public function index()
    {
        return response()->json($this->products->all());
    }

    public function show(int $id)
    {
        $product = Cache::remember("product:$id", 300, function () use ($id) {
            return $this->products->find($id)?->toArray();
        });

        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json($product);
    }

    public function update(Request $request, int $id)
    {
        $product = \App\Models\Product::find($id);

        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        $product->update($request->validate([
            'name' => ['sometimes', 'string'],
            'price' => ['sometimes', 'numeric', 'min:0'],
            'stock' => ['sometimes', 'integer', 'min:0'],
        ]));

        Cache::forget("product:$id");

        return response()->json($product->fresh('category')->toArray());
    }

    public function byCategory(int $categoryId)
    {
        return response()->json($this->products->byCategory($categoryId));
    }

    public function search(Request $request)
    {
        $term = $request->query('q', '');

        return response()->json($this->products->search($term));
    }

    public function reserve(int $id, \Illuminate\Http\Request $request)
    {
        $product = \App\Models\Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        $qty = (int) $request->input('quantity', 1);
        if ($product->stock < $qty) {
            return response()->json(['message' => 'Not enough stock'], 422);
        }
        $product->decrement('stock', $qty);
        Cache::forget("product:$id");
        return response()->json($product->fresh());
    }

    public function restore(int $id, \Illuminate\Http\Request $request)
    {
        $product = \App\Models\Product::find($id);
        if (! $product) {
            return response()->json(['message' => 'Product not found'], 404);
        }
        $qty = (int) $request->input('quantity', 1);
        $product->increment('stock', $qty);
        Cache::forget("product:$id");
        return response()->json($product->fresh());
    }
}
