<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use App\Events\OrderPlaced;
use Exception;

class OrderService
{
    protected $inventoryService;
    protected $productRepo;

    public function __construct(InventoryService $inventoryService, ProductRepositoryInterface $productRepo)
    {
        $this->inventoryService = $inventoryService;
        $this->productRepo = $productRepo;
    }

    /**
     * Create order (reserve inventory)
     * $items = [
     *   ['product_id'=>1,'variant_id'=>2,'qty'=>3,'unit_price'=>100.00],
     * ]
     */
    public function createOrder($user, array $items, array $meta = []): Order
    {
        return DB::transaction(function () use ($user, $items, $meta) {

            $order = Order::create([
                'user_id' => $user->id,
                'vendor_id' => $user->vendor_id ?? null,
                'status' => 'pending',
                'total_amount' => 0,
                'metadata' => $meta
            ]);

            $total = 0;
            foreach ($items as $it) {
                // reserve inventory
                $reserved = $this->inventoryService->reserve($it['variant_id'], $it['qty']);
                if (! $reserved) {
                    throw new Exception("Insufficient stock for variant {$it['variant_id']}");
                }

                $subtotal = bcmul((string)$it['unit_price'], (string)$it['qty'], 2);
                $order->items()->create([
                    'product_id' => $it['product_id'],
                    'product_variant_id' => $it['variant_id'],
                    'unit_price' => $it['unit_price'],
                    'qty' => $it['qty'],
                    'subtotal' => $subtotal,
                ]);
                $total += (float)$subtotal;
            }

            $order->total_amount = $total;
            $order->save();

            event(new OrderPlaced($order));

            return $order;
        });
    }

    /**
     * Confirm (on payment) - deduct reserved to real quantity
     */
    public function confirmOrder(Order $order): Order
    {
        return DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $ok = $this->inventoryService->deductReserved($item->product_variant_id, $item->qty);
                if (! $ok) throw new Exception("Failed to deduct reserved inventory for item {$item->id}");
            }

            $order->status = 'processing';
            $order->save();

            return $order;
        });
    }

    /**
     * Cancel and rollback inventory
     */
    public function cancelOrder(Order $order, $reason = null)
    {
        return DB::transaction(function () use ($order, $reason) {
            foreach ($order->items as $item) {
                // release reserved - this covers both reserved-only and already-deducted cases (for simplicity)
                $this->inventoryService->releaseReserved($item->product_variant_id, $item->qty);
            }

            $old = $order->status;
            $order->status = 'cancelled';
            $order->save();

            $order->histories()->create([
                'old_status' => $old,
                'new_status' => 'cancelled',
                'changed_by' => null,
                'reason' => $reason
            ]);

            return $order;
        });
    }
}
