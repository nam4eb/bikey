<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // List current user's orders (by email association)
    public function index(Request $request)
    {
        $user = $request->user();
        $orders = Order::query()
            ->where('customer_email', $user->email)
            ->latest()
            ->paginate(10);
        return $orders;
    }

    // Show a specific order owned by current user
    public function show(Request $request, Order $order)
    {
        abort_if($order->customer_email !== $request->user()->email, 403);
        return $order->load('items.variant.product');
    }
}

