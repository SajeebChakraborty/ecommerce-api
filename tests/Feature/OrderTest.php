<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Inventory;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order_reserves_inventory()
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['sku' => 'P1', 'name' => 'Prod 1']);
        $variant = ProductVariant::factory()->create(['product_id' => $product->id, 'sku' => 'P1-1', 'price' => 100]);
        Inventory::create(['product_variant_id' => $variant->id, 'quantity' => 10, 'reserved' => 0]);

        $token = auth('api')->login($user);

        $payload = [
            'items' => [
                ['product_id' => $product->id, 'variant_id' => $variant->id, 'qty' => 2, 'unit_price' => 100]
            ]
        ];

        $resp = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->postJson('/api/v1/orders', $payload);

        $resp->assertStatus(201);
        $this->assertDatabaseHas('orders', ['user_id' => $user->id, 'status' => 'pending']);
        $this->assertDatabaseHas('inventories', ['product_variant_id' => $variant->id, 'reserved' => 2]);
    }
}
