<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Inventory;
use App\Models\ProductVariant;

class InventoryFactory extends Factory
{
    protected $model = Inventory::class;

    public function definition()
    {
        return [
            'product_variant_id' => ProductVariant::factory(),
            'location' => 'default',
            'quantity' => $this->faker->numberBetween(0, 100),
            'reserved' => 0
        ];
    }
}
