<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // ✅ List products by category
    public function index(Request $request)
    {
        $categoryId = $request->category_id;

        if (!$categoryId) {
            return response()->json(['message' => 'Category ID required'], 400);
        }

        $products = Product::where('category_id', $categoryId)->with('variants')->get();

        return response()->json($products);
    }

    // ✅ Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product = Product::create([
            'name' => $request->name,
            'category_id' => $request->category_id,
        ]);

        return response()->json($product, 201);
    }

    // ✅ Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update([
            'name' => $request->name,
            'category_id' => $request->category_id,
        ]);

        return response()->json($product);
    }

    // ✅ Delete product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return response()->json(['message' => 'Product deleted successfully']);
    }
}
