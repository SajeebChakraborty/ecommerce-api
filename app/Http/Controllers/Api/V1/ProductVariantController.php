<?php

namespace App\Http\Controllers\Api\V1;


use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Inventory;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    /**
     * Add a variant under a product
     */
    public function store(Request $request, $productId)
    {
        $product = Product::where('vendor_id', auth()->id())->findOrFail($productId);

        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'sku'        => 'required|string|unique:product_variants,sku',
            'price'      => 'nullable|numeric|min:0',
            'attributes' => 'nullable|array',
            'stock'      => 'required|integer|min:0',
        ]);

        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name'       => $validated['name'],
            'sku'        => $validated['sku'],
            'price'      => $validated['price'] ?? null,
            'attributes' => $validated['attributes'] ?? [],
        ]);

        Inventory::create([
            'variant_id' => $variant->id,
            'stock'      => $validated['stock'],
            'low_stock_threshold' => 2,
        ]);

        return response()->json([
            'message' => 'Variant added successfully',
            'variant' => $variant->load('inventory')
        ], 201);
    }

    /**
     * Update variant
     */
    public function update(Request $request, $variantId)
    {
        $variant = ProductVariant::findOrFail($variantId);

        // ensure vendor owns the parent product
        if ($variant->product->vendor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'name'       => 'string|max:255',
            'sku'        => "string|unique:product_variants,sku,{$variant->id}",
            'price'      => 'nullable|numeric|min:0',
            'attributes' => 'nullable|array',
        ]);

        $variant->update($validated);

        return response()->json([
            'message' => 'Variant updated successfully',
            'variant' => $variant
        ]);
    }

    /**
     * Delete variant
     */
    public function destroy($variantId)
    {
        $variant = ProductVariant::findOrFail($variantId);

        if ($variant->product->vendor_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $variant->delete();

        return response()->json(['message' => 'Variant deleted']);
    }
}
