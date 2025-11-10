<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    private function getCart(Request $request)
    {
        if (Auth::check()) {
            return Cart::where('user_id', Auth::id())->first();
        }

        $sessionId = $request->session()->getId();
        return Cart::where('session_id', $sessionId)->first();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'shipping_address.line1' => 'required|string|max:255',
            'shipping_address.ward' => 'required|string|max:255',
            'shipping_address.district' => 'required|string|max:255',
            'shipping_address.province' => 'required|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $cart = $this->getCart($request);

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 400);
        }

        $cart->load('items.variant.product');

        $total = $cart->items->reduce(function ($carry, $item) {
            $price = $item->variant->price_override ?? $item->variant->product->price;
            return $carry + ($price * $item->quantity);
        }, 0);

        $order = null;
        DB::transaction(function () use ($cart, $validated, $total, &$order) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'],
                'shipping_address' => json_encode($validated['shipping_address']),
                'notes' => $validated['notes'] ?? null,
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'variant_id' => $item->variant_id,
                    'quantity' => $item->quantity,
                    'price' => $item->variant->price_override ?? $item->variant->product->price,
                ]);
            }

            $cart->delete();
        });

        return response()->json(['message' => 'Order placed successfully.', 'order' => $order], 201);
    }
}
