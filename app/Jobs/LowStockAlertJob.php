<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use App\Models\Inventory;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Notification;

class LowStockAlertJob implements ShouldQueue
{
    use Queueable;

    public function __construct() {}

    public function handle()
    {
        $items = Inventory::whereColumn('quantity', '<=', 'reserved') // example; you may refine
            ->orWhereColumn('quantity', '<=', 'product_variants.low_stock_threshold')
            ->with('variant.product')
            ->get();

        foreach ($items as $inv) {
            $vendor = $inv->variant->product->vendor;
            if ($vendor) {
                $vendor->notify(new LowStockNotification($inv));
            }
        }
    }
}
