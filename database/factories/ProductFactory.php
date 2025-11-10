<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = 'Xe máy điện ' . $this->faker->randomElement(['Evo200', 'Feliz S', 'Klara S', 'Vento S', 'Theon S', 'Orla', 'G5', 'Buye']) . ' ' . $this->faker->unique()->numerify('##');
        $price = $this->faker->numberBetween(15, 70) * 1000000;

        return [
            'brand_id' => Brand::query()->inRandomOrder()->first()->id ?? Brand::factory(),
            'category_id' => Category::query()->inRandomOrder()->first()->id ?? Category::factory(),
            'name' => $name,
            'slug' => Str::slug($name) . '-' . Str::random(6),
            'short_desc' => 'Trải nghiệm sự kết hợp hoàn hảo giữa thiết kế thời trang, công nghệ hiện đại và hiệu suất vượt trội. Mẫu xe này lý tưởng cho việc di chuyển trong đô thị, tiết kiệm chi phí và thân thiện với môi trường.',
            'long_desc' => "<p>Mẫu {$name} là dòng xe máy điện thế hệ mới, được trang bị những công nghệ tiên tiến nhất hiện nay. Với động cơ mạnh mẽ, xe có khả năng tăng tốc ấn tượng và vận hành êm ái trên mọi cung đường.</p><p>Pin Lithium cao cấp cho phép di chuyển quãng đường lên tới {$this->faker->numberBetween(80, 200)} km mỗi lần sạc đầy, đáp ứng tốt nhu cầu đi lại hàng ngày. Hệ thống phanh đĩa an toàn, đèn LED chiếu sáng vượt trội và màn hình hiển thị thông minh là những điểm nhấn không thể bỏ qua.</p>",
            'price' => $price,
            'compare_price' => $this->faker->boolean(30) ? $price * 1.1 : null,
            'cost_price' => $price * $this->faker->randomFloat(2, 0.7, 0.85),
            'vat' => 10,
            'specs' => [
                'Động cơ' => $this->faker->randomElement(['Inhub', 'Center Motor']) . ' ' . $this->faker->numberBetween(1000, 3000) . 'W',
                'Pin' => 'Lithium ' . $this->faker->numberBetween(48, 72) . 'V - ' . $this->faker->numberBetween(20, 40) . 'Ah',
                'Quãng đường' => "{$this->faker->numberBetween(80, 200)} km/lần sạc",
                'Tốc độ tối đa' => "{$this->faker->numberBetween(50, 90)} km/h",
                'Trọng lượng' => "{$this->faker->numberBetween(75, 120)} kg",
            ],
            'status' => $this->faker->randomElement(['available', 'out_of_stock', 'coming_soon']),
            'featured' => $this->faker->boolean(25),
            'low_stock_threshold' => 5,
            'meta_title' => "{$name} - Giá tốt nhất 2025",
            'meta_description' => "Mua ngay {$name} chính hãng, trả góp 0%. Giao hàng toàn quốc.",
        ];
    }
}

