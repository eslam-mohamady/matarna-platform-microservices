<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer',
            'type' => 'required|string',
            'payload' => 'required|array',
        ]);

        $notification = Notification::create($data);

        // send the actual notification (email/SMS). For now: log it.
        Log::info("Email sent to user {$notification->user_id}: {$notification->type}");

        $notification->update(['sent_at' => now()]);

        return response()->json($notification, 201);
    }

    public function index()
    {
        return Notification::latest()->get();
    }
}
