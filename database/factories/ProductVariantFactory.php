<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\ProductVariant;
use App\Models\Product;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition()
    {
        return [
            'product_id' => Product::factory(),
            'sku' => $this->faker->unique()->bothify('VAR-####'),
            'attributes' => ['color' => 'red'],
            'price' => $this->faker->randomFloat(2,10,500)
        ];
    }
}
