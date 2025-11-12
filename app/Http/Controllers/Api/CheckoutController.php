<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderPlaced;

class CheckoutController extends Controller
{
    private function getCart(Request $request)
    {
        // Checkout requires authentication, so we only need to get the user's cart.
        return Cart::where('user_id', $request->user()->id)->first();
    }

    public function store(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'shipping_address.line1' => 'required|string|max:255',
            'shipping_address.ward' => 'required|string|max:255',
            'shipping_address.district' => 'required|string|max:255',
            'shipping_address.province' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'payment_method' => 'nullable|string|in:cod,vnpay,momo,zalopay',
        ]);

        $cart = $this->getCart($request);

        $items = $cart ? $cart->items()->with('variant.product')->get() : collect();
        if (!$cart || $items->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 400);
        }

        // Calculate totals
        $subtotal = $items->reduce(fn ($carry, $item) => $carry + ($item->variant->price_override ?? $item->variant->product->price) * $item->quantity, 0);
        $shipping = 0; // Free shipping for now
        $grand = $subtotal + $shipping;

        $order = null;
        DB::transaction(function () use ($cart, $items, $validated, $user, $subtotal, $shipping, $grand, &$order) {
            $order = Order::create([
                'customer_id' => $user->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone, // Assuming user model has a phone field
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
                'status' => 'pending',
                'payment_status' => 'unpaid',
                'payment_method' => $validated['payment_method'] ?? 'cod',
                'subtotal' => $subtotal,
                'shipping_total' => $shipping,
                'grand_total' => $grand,
            ]);

            foreach ($items as $item) {
                $variant = $item->variant()->lockForUpdate()->first();
                $qty = (int) $item->quantity;
                if ($variant->stock < $qty) {
                    throw new \RuntimeException("Sản phẩm {$variant->sku} đã hết hàng hoặc không đủ số lượng");
                }
                $unit = $variant->price_override ?? $variant->product->price;

                $order->items()->create([
                    'variant_id' => $variant->id,
                    'product_name' => $variant->product->name,
                    'sku' => $variant->sku,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                ]);

                $variant->decrement('stock', $qty);
            }

            $cart->delete();
        });

        if ($order) {
            $order->addHistory('created', ['by' => 'customer'], 'customer');
        }

        try {
            Mail::to($user->email)->send(new OrderPlaced($order->fresh('items')));
            if (config('mail.from.address')) {
                Mail::to(config('mail.from.address'))->send(new OrderPlaced($order));
            }
        } catch (\Throwable $e) {
            \Log::warning('OrderPlaced mail failed: ' . $e->getMessage());
        }

        return response()->json([
            'message' => 'Order placed successfully.',
            'order' => $order->load('items'),
        ], 201);
    }
}
