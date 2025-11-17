<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Inventory;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       $admin = User::factory()->create(['email'=>'admin@example.com','role'=>'admin']);
        $vendor = User::factory()->create(['email'=>'vendor@example.com','role'=>'vendor']);
        $customer = User::factory()->create(['email'=>'customer@example.com','role'=>'customer']);

        Product::factory(10)->create()->each(function($p) {
            $v = ProductVariant::factory()->create(['product_id'=>$p->id]);
            Inventory::factory()->create(['product_variant_id'=>$v->id,'quantity'=>50]);
        });
    }
}
