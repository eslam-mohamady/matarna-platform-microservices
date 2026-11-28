<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\FakeGateway;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    public function store(Request $request, FakeGateway $gateway)
    {
        $data = $request->validate([
            'order_id' => 'required|integer',
            'amount' => 'required|numeric|min:0.01',
            'idempotency_key' => 'required|string',
        ]);

        // Idempotent Receiver: a repeated request returns the stored payment
        $existing = Payment::where('idempotency_key', $data['idempotency_key'])->first();
        if ($existing) {
            return response()->json($existing, 200);
        }

        $result = $gateway->charge($data['amount']);

        $payment = Payment::create($data + [
            'status' => $result['status'],
            'provider_ref' => $result['ref'],
        ]);

        if ($payment->status === 'succeeded') {
            Http::timeout(5)->withHeaders(['X-Correlation-ID' => app()->bound('correlation_id') ? app('correlation_id') : ''])->post(
                config('services.orders.url') . "/api/orders/{$payment->order_id}/mark-paid"
            );
        } else {
            // charge failed: tell orders to cancel (this restores the reserved stock)
            Http::timeout(5)->withHeaders(['X-Correlation-ID' => app()->bound('correlation_id') ? app('correlation_id') : ''])->post(
                config('services.orders.url') . "/api/orders/{$payment->order_id}/cancel"
            );
        }

        return response()->json($payment, 201);
    }

    public function index()
    {
        return Payment::latest()->get();
    }
}
