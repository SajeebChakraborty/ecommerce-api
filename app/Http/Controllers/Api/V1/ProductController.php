<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Models\Product;

class ProductController extends Controller
{
    protected $repo;
    public function __construct(ProductRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->get('per_page', 15);
        $filters = $request->only(['q','vendor_id']);
        $products = $this->repo->paginate($filters, $perPage);
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku' => 'required|unique:products,sku',
            'name' => 'required',
            'price' => 'required|numeric'
        ]);

        $product = $this->repo->create($data);
        return response()->json($product, 201);
    }

    public function show($id)
    {
        $product = $this->repo->find($id);
        if (! $product) return response()->json(['message'=>'Not found'],404);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $product = $this->repo->find($id);
        if (! $product) return response()->json(['message'=>'Not found'],404);

        $data = $request->only(['name','price','description','is_active','sku']);
        $updated = $this->repo->update($product, $data);
        return response()->json($updated);
    }

    public function destroy($id)
    {
        $product = Product::find($id);
        if (! $product) return response()->json(['message'=>'Not found'],404);
        $product->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
