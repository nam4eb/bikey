<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function booted(): void
    {
        static::saving(function (OrderItem $item) {
            // Autofill product_name, sku, unit_price from variant/product if not provided
            if ($item->variant && (empty($item->product_name) || empty($item->sku) || $item->unit_price === null)) {
                $product = $item->variant->product;
                $item->product_name = $item->product_name ?: ($product->name ?? $item->product_name);
                $item->sku = $item->sku ?: $item->variant->sku;
                if ($item->unit_price === null) {
                    $item->unit_price = $item->variant->price_override ?? $product->price ?? 0;
                }
                // Default tax based on product VAT if not set
                if ($item->tax_total === null && isset($product)) {
                    $vat = (float) ($product->vat ?? 0);
                    $qty = (int) ($item->quantity ?? 1);
                    $item->tax_total = round(($item->unit_price * $qty) * ($vat / 100), 2);
                }
            }
            // Default line_total if not set
            if ($item->line_total === null) {
                $qty = (int) ($item->quantity ?? 1);
                $discount = (float) ($item->discount_total ?? 0);
                $tax = (float) ($item->tax_total ?? 0);
                $item->line_total = ($item->unit_price * $qty) + $tax - $discount;
            }
        });

        static::saved(function (OrderItem $item) {
            $item->order?->recalcTotals();
        });

        static::deleted(function (OrderItem $item) {
            $item->order?->recalcTotals();
        });
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function variant()
    {
        return $this->belongsTo(Variant::class);
    }
}
