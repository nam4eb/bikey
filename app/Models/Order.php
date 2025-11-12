<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'shipping_address' => 'array',
        'billing_address' => 'array',
        'meta' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . now()->format('Ymd') . '-' . str_pad((string)random_int(1, 9999), 4, '0', STR_PAD_LEFT);
            }
        });
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories()
    {
        return $this->hasMany(OrderHistory::class)->latest();
    }

    public function recalcTotals(): void
    {
        $subtotal = (float) $this->items()->sum(\Illuminate\Support\Facades\DB::raw('unit_price * quantity'));
        $discount = (float) $this->items()->sum('discount_total');
        $tax = (float) $this->items()->sum('tax_total');
        $shipping = (float) ($this->shipping_total ?? 0);
        $grand = $subtotal + $tax + $shipping - $discount;

        $this->update([
            'subtotal' => $subtotal,
            'discount_total' => $discount,
            'tax_total' => $tax,
            'grand_total' => $grand,
        ]);
    }

    public function addHistory(string $event, array $data = [], ?string $actorType = null, ?int $actorId = null, ?string $note = null): void
    {
        try {
            $this->histories()->create([
                'event' => $event,
                'data' => $data,
                'actor_type' => $actorType,
                'actor_id' => $actorId,
                'note' => $note,
            ]);
        } catch (\Throwable $e) {
            \Log::warning('Failed to add order history: ' . $e->getMessage());
        }
    }
}
