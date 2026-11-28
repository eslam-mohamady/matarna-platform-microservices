<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class ProductRepository
{
    public function all(): Collection
    {
        return Product::with('category')->get();
    }

    public function find(int $id): ?Product
    {
        return Product::with('category')->find($id);
    }

    public function byCategory(int $categoryId): Collection
    {
        return Product::with('category')->where('category_id', $categoryId)->get();
    }

    public function search(string $term): Collection
    {
        return Product::with('category')->where('name', 'like', "%{$term}%")->get();
    }
}
