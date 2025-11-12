<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Models\Variant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Seeding roles and permissions...');
        $this->call(PermissionsSeeder::class);

        $this->command->info('Creating admin user...');
        $admin = User::firstOrCreate(
            ['email' => 'admin@bikey.test'],
            [
                'name' => 'Administrator',
                'password' => 'admin12345', // hashed via cast
            ]
        );
        $admin->assignRole('admin');

        $this->command->info('Seeding brands...');
        $this->command->info('Seeding categories...');
        Category::factory(5)->create()->each(function ($parent) {
            Category::factory(rand(1, 3))->create(['parent_id' => $parent->id]);
        });

        $this->command->info('Seeding brands, products, variants, and images...');
        Brand::factory(10)->create()->each(function ($brand) {
            Product::factory(rand(3, 6))->create(['brand_id' => $brand->id])->each(function ($product) {
                ProductImage::factory(rand(2, 4))->create(['product_id' => $product->id]);
                Variant::factory(rand(1, 3))->create(['product_id' => $product->id]);
            });
        });


        $this->command->info('Seeding promotions...');
        \App\Models\Promotion::factory(3)->create();

        $this->command->info('Seeding orders...');
        DB::transaction(function () {
            $variants = Variant::with('product')->get();
            if ($variants->isEmpty()) {
                $this->command->warn('No variants found, skipping order creation.');
                return;
            }
            for ($i = 0; $i < 8; $i++) {
                /** @var Order $order */
                $order = Order::create([
                    'order_number' => 'ORD-' . now()->format('Ymd') . '-' . str_pad((string)rand(1, 9999), 4, '0', STR_PAD_LEFT),
                    'customer_id' => null,
                    'status' => 'confirmed',
                    'payment_status' => 'paid',
                    'payment_method' => 'cod',
                    'shipment_provider' => 'ghn',
                    'tracking_number' => null,
                    'customer_name' => fake()->name(),
                    'customer_phone' => fake()->phoneNumber(),
                    'customer_email' => fake()->safeEmail(),
                    'shipping_address' => [
                        'line1' => fake()->streetAddress(),
                        'ward' => fake()->citySuffix(),
                        'district' => fake()->city(),
                        'province' => fake()->state(),
                    ],
                    'billing_address' => null,
                    'subtotal' => 0,
                    'discount_total' => 0,
                    'tax_total' => 0,
                    'shipping_total' => 0,
                    'grand_total' => 0,
                    'notes' => fake()->optional()->sentence(10),
                    'meta' => null,
                ]);

                $itemsCount = rand(1, 4);
                $subtotal = 0; $discount = 0; $tax = 0; $shipping = rand(0, 1) ? 30000 : 0; // VND

                for ($j = 0; $j < $itemsCount; $j++) {
                    $variant = $variants->random();
                    $product = $variant->product;
                    $qty = rand(1, 3);
                    $unit = $variant->price_override ?? $product->price;
                    $lineDiscount = 0;
                    $lineTax = round($unit * $qty * ($product->vat / 100), 2);
                    $lineTotal = $unit * $qty + $lineTax - $lineDiscount;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'variant_id' => $variant->id,
                        'product_name' => $product->name,
                        'sku' => $variant->sku,
                        'quantity' => $qty,
                        'unit_price' => $unit,
                        'discount_total' => $lineDiscount,
                        'tax_total' => $lineTax,
                        'line_total' => $lineTotal,
                        'meta' => null,
                    ]);

                    $subtotal += $unit * $qty;
                    $discount += $lineDiscount;
                    $tax += $lineTax;
                }

                $grand = $subtotal + $tax + $shipping - $discount;
                $order->update([
                    'subtotal' => $subtotal,
                    'discount_total' => $discount,
                    'tax_total' => $tax,
                    'shipping_total' => $shipping,
                    'grand_total' => $grand,
                ]);
            }
        });

        $this->command->info('Seeding news and comments...');
        $users = User::factory(5)->create();
        \App\Models\News::factory(10)->create()->each(function ($news) use ($users) {
            $comments = \App\Models\NewsComment::factory(rand(2, 5))->make();
            foreach ($comments as $comment) {
                $comment->user_id = $users->random()->id;
                $comment->news_id = $news->id;
                $comment->save();
            }
        });

        $this->command->info('Database seeding completed successfully.');
    }
}
