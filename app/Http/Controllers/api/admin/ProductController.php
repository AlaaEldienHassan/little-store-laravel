<?php

namespace App\Http\Controllers\api\admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $products = Product::with('category:id,name')->paginate(3);
        return response()->json([
            'message' => 'Products retrieved successfully',
            'data' => $products
        ], 200);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer'],
            'stock' => ['required', 'integer'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,webp,jpg'],
            'description' => ['nullable', 'string']
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }


        $product = Product::create($data);
        return response()->json([
            'message' => 'Product created successfully',
            'data' => $product,

        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
                'data' => null
            ], 404);

        }

        return response()->json([
            'message' => 'Product retrieved successfully',
            'data' => $product
        ], 200);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }

        $data = $request->validate([
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
            'product_name' => ['sometimes', 'required', 'string', 'max:60'],
            'price' => ['sometimes', 'required', 'integer'],
            'stock' => ['sometimes', 'required', 'integer'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpeg,png,webp,jpg'],
            'description' => ['sometimes', 'nullable', 'string']
        ]);

        if ($request->hasFile('image')) {

            if ($product->image) {

                Storage::disk('public')->delete($product->image);
            }

            $data['image'] = $request->file('image')->store('products', 'public');

        }

        $product->update($data);
        return response()->json([
            'message' => 'Product updated successfully',
            'data' => $product
        ], 200);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'message' => 'Product not found',
                'data' => null
            ], 404);

        }

        $image_path = $product->image;
        storage::disk('public')->delete($image_path);
        $product->delete();

        return response()->json([
            'message' => 'product deleted success',
            'data' => $product
        ], 200);
    }
}