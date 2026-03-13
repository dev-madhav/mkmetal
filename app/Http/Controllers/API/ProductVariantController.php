<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProductVariant;

class ProductVariantController extends Controller
{
    // ✅ List variants by product
    public function index(Request $request)
    {
        $productId = $request->product_id;

        if (!$productId) {
            return response()->json(['message' => 'Product ID required'], 400);
        }

        $variants = ProductVariant::where('product_id', $productId)->get();
        return response()->json($variants);
    }

    // ✅ Store variant
    public function store(Request $request)
    {
        $request->validate([
            'variant_name' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $variant = ProductVariant::create([
            'variant_name' => $request->variant_name,
            'product_id' => $request->product_id,
            'price' => $request->price ?? 0,
            'stock' => $request->stock ?? 0,
        ]);

        return response()->json($variant, 201);
    }

    // ✅ Update variant
    public function update(Request $request, $id)
    {
        $variant = ProductVariant::findOrFail($id);

        $request->validate([
            'variant_name' => 'required|string|max:255',
            'product_id' => 'required|exists:products,id',
            'price' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
        ]);

        $variant->update([
            'variant_name' => $request->variant_name,
            'product_id' => $request->product_id,
            'price' => $request->price ?? 0,
            'stock' => $request->stock ?? 0,
        ]);

        return response()->json($variant);
    }

    // ✅ Delete variant
    public function destroy($id)
    {
        $variant = ProductVariant::findOrFail($id);
        $variant->delete();

        return response()->json(['message' => 'Variant deleted successfully']);
    }
}
