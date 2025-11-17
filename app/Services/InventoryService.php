<?php

namespace App\Services;

use App\Models\ProductVariant;
use App\Models\Inventory;
use Illuminate\Support\Facades\DB;
use Exception;

class InventoryService
{
    /**
     * Reserve quantity for variant across default location (or specific)
     * Returns true on success, false on failure.
     */
    public function reserve(int $variantId, int $qty, string $location = null): bool
    {
        return DB::transaction(function () use ($variantId, $qty, $location) {
            $query = Inventory::where('product_variant_id', $variantId);
            if ($location) $query->where('location', $location);
            // lock for update to avoid race
            $inventory = $query->lockForUpdate()->first();

            if (! $inventory) return false;
            if (($inventory->quantity - $inventory->reserved) < $qty) return false;

            $inventory->reserved += $qty;
            $inventory->save();

            return true;
        });
    }

    /**
     * Deduct reserved quantity (confirm)
     */
    public function deductReserved(int $variantId, int $qty, string $location = null): bool
    {
        return DB::transaction(function () use ($variantId, $qty, $location) {
            $query = Inventory::where('product_variant_id', $variantId);
            if ($location) $query->where('location', $location);
            $inventory = $query->lockForUpdate()->first();

            if (! $inventory) return false;
            if ($inventory->reserved < $qty) return false;

            $inventory->reserved -= $qty;
            $inventory->quantity -= $qty;
            if ($inventory->quantity < 0) $inventory->quantity = 0;
            $inventory->save();

            return true;
        });
    }

    /**
     * Release reserved quantity (on cancel)
     */
    public function releaseReserved(int $variantId, int $qty, string $location = null): bool
    {
        return DB::transaction(function () use ($variantId, $qty, $location) {
            $query = Inventory::where('product_variant_id', $variantId);
            if ($location) $query->where('location', $location);
            $inventory = $query->lockForUpdate()->first();

            if (! $inventory) return false;

            $inventory->reserved = max(0, $inventory->reserved - $qty);
            $inventory->save();

            return true;
        });
    }
}
