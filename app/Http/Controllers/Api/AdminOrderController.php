<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // List orders with basic filters for admin
    public function index(Request $request)
    {
        $q = Order::query()->with('items');

        if ($status = $request->input('status')) {
            $q->where('status', $status);
        }
        if ($ps = $request->input('payment_status')) {
            $q->where('payment_status', $ps);
        }
        if ($keyword = trim((string) $request->input('keyword'))) {
            $q->where(function ($qq) use ($keyword) {
                $like = "%$keyword%";
                $qq->where('order_number', 'like', $like)
                   ->orWhere('customer_name', 'like', $like)
                   ->orWhere('customer_phone', 'like', $like)
                   ->orWhere('customer_email', 'like', $like);
            });
        }

        return $q->latest()->paginate(20);
    }

    public function show(Order $order)
    {
        return $order->load(['items.variant.product', 'histories']);
    }

    // Update order status/payment_status/notes/tracking
    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'nullable|in:pending,confirmed,packing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:unpaid,paid,refunded',
            'notes' => 'nullable|string',
            'tracking_number' => 'nullable|string|max:255',
            'shipment_provider' => 'nullable|string|max:255',
        ]);

        $actorType = 'user';
        $actorId = $request->user()->id;

        foreach ($data as $key => $value) {
            $old = $order->{$key};
            if ($old !== $value) {
                $event = match($key) {
                    'status' => 'status_changed',
                    'payment_status' => 'payment_status_changed',
                    'notes' => 'notes_updated',
                    default => 'shipping_updated',
                };
                $order->addHistory($event, ['from' => $old, 'to' => $value], $actorType, $actorId);
            }
        }

        $order->fill($data)->save();
        return $order->fresh(['items', 'histories']);
    }
}

