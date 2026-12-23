<?php

namespace App\Http\Controllers\api\customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class productController extends Controller
{
    //
    public function index()
    {
        $products = Product::with('category:id,name')->paginate(6);
        return response()->json([
            'message' => 'products retrieved successfully',
            'data' => $products
        ], 200);
    }

    public function show($id)
    {
        $product = Product::with('category:id,name')->find($id);
        if (!$product) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }
        return response()->json([
            'message' => 'product retrieved successfully',
            'data' => $product
        ], 200);
    }


}