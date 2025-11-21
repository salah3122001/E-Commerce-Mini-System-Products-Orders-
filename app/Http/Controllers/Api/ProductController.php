<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //

    public function __construct()
    {
        $this->middleware('auth:api');
    }
    public function index()
    {
        return Product::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0'
        ]);

        $data['status'] = $data['stock'] > 0  ? 'avaliable' : 'out_of_stock';
        $product = Product::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Product Created Successfully',
            'data' => $product,
        ], 201);
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'name' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'stock' => 'sometimes|required|integer|min:0'
        ]);

        $product->update($data);
        if (array_key_exists('stock', $data)) {
            $product->status = $product->stock > 0 ? 'available' : 'out_of_stock';
            $product->save();
        }
        return response()->json([
            'status' => 'success',
            'message' => 'Product Updated Successfully',
            'data' => $product,
        ]);
    }
    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Product Deleted Successfully',
        ],200);
    }
}
