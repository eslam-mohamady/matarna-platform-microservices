<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Events\OrderPlaced;
use App\Models\Order;
use App\Services\CatalogClient;
use App\Services\UsersClient;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        private CatalogClient $catalog,
        private UsersClient $users,
    ) {
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $user = $this->users->getUser($request->bearerToken() ?? '');

        if (! $user) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $total = 0;
        $lines = [];

        foreach ($data['items'] as $item) {
            $product = $this->catalog->getProduct($item['product_id']);

            if (! $product) {
                return response()->json(['message' => "Product {$item['product_id']} not found"], 404);
            }

            if ($product['stock'] < $item['quantity']) {
                return response()->json(['message' => "Not enough stock for {$product['name']}"], 422);
            }

            $total += $product['price'] * $item['quantity'];
            $lines[] = [
                'product_id' => $product['id'],
                'product_name' => $product['name'],
                'price' => $product['price'],
                'quantity' => $item['quantity'],
            ];
        }

        $order = Order::create(['user_id' => $user['id'], 'total' => $total]);
        $order->items()->createMany($lines);

        foreach ($lines as $line) {
            $this->catalog->reserve($line['product_id'], $line['quantity']);
        }

        OrderPlaced::dispatch($order, app()->bound('correlation_id') ? app('correlation_id') : null);

        return response()->json($order->load('items'), 201);
    }

    public function show(int $id)
    {
        $order = Order::with('items')->find($id);

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json($order);
    }

    public function markPaid(int $id)
    {
        $order = Order::find($id);

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $order->update(['status' => 'paid']);

        return response()->json($order);
    }

    public function cancel(int $id)
    {
        $order = Order::with('items')->find($id);

        if (! $order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        // Compensating Action: restore every reserved item to the catalog
        foreach ($order->items as $item) {
            $this->catalog->restore($item->product_id, $item->quantity);
        }

        $order->update(['status' => 'cancelled']);

        return response()->json($order);
    }
}
