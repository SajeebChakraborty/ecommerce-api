<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\OrderService;
use App\Models\Order;

class OrderController extends Controller
{
    protected $service;
    public function __construct(OrderService $service)
    {
        $this->service = $service;
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id'=>'required|integer',
            'items.*.variant_id'=>'required|integer',
            'items.*.qty'=>'required|integer|min:1',
            'items.*.unit_price'=>'required|numeric|min:0'
        ]);

        $user = auth('api')->user();
        try {
            $order = $this->service->createOrder($user, $payload['items'], $request->get('metadata', []));
            return response()->json($order->load('items'), 201);
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 422);
        }
    }

    public function show($id)
    {
        $order = Order::with('items')->find($id);
        if (! $order) return response()->json(['message'=>'Not found'],404);
        return response()->json($order);
    }

    public function confirm($id)
    {
        $order = Order::find($id);
        if (! $order) return response()->json(['message'=>'Not found'],404);

        try {
            $order = $this->service->confirmOrder($order);
            return response()->json($order);
        } catch (\Exception $e) {
            return response()->json(['message'=>$e->getMessage()], 422);
        }
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::find($id);
        if (! $order) return response()->json(['message'=>'Not found'],404);

        $order = $this->service->cancelOrder($order, $request->get('reason'));
        return response()->json($order);
    }
}
