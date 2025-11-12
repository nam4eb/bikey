<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;


use App\Models\Cart;
use App\Models\Variant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CartController extends Controller
{
    private function getCart(Request $request)
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        // Ensure a session store exists on the request (in case StartSession middleware didn't run)
        if (!method_exists($request, 'hasSession') || !$request->hasSession()) {
            $request->setLaravelSession(app('session')->driver());
        }

        $sessionId = $request->session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }

    public function show(Request $request)
    {
        $cart = $this->getCart($request);
        $cart->load('items.variant.product.images'); // Eager load relationships

        return response()->json($cart);
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart($request);
        $variant = Variant::findOrFail($request->variant_id);

        // Check available stock (do not oversell in cart)
        $existingQty = (int) ($cart->items()->where('variant_id', $variant->id)->value('quantity') ?? 0);
        $requested = (int) $request->quantity;
        if ($variant->stock < ($existingQty + $requested)) {
            return response()->json(['message' => 'Sản phẩm đã hết hàng hoặc không đủ số lượng.'], 422);
        }

        $cartItem = $cart->items()->where('variant_id', $variant->id)->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $requested);
        } else {
            $cartItem = $cart->items()->create([
                'variant_id' => $variant->id,
                'quantity' => $requested,
            ]);
        }

        $cart->load('items.variant.product.images');
        return response()->json($cart, 201);
    }

    public function update(Request $request, $itemId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = $this->getCart($request);
        $cartItem = $cart->items()->findOrFail($itemId);

        // Ensure stock is sufficient for requested quantity
        $variant = $cartItem->variant;
        if ($variant && $request->quantity > $variant->stock) {
            return response()->json(['message' => 'Số lượng vượt quá tồn kho hiện có.'], 422);
        }

        $cartItem->update(['quantity' => $request->quantity]);

        $cart->load('items.variant.product.images');
        return response()->json($cart);
    }

    public function remove(Request $request, $itemId)
    {
        $cart = $this->getCart($request);
        $cart->items()->findOrFail($itemId)->delete();

        $cart->load('items.variant.product.images');
        return response()->json($cart);
    }
}
