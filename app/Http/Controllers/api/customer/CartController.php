<?php

namespace App\Http\Controllers\api\customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $cart_item = CartItem::where('user_id', $user->id)
            ->with('product')->get();

        if ($cart_item->isEmpty()) {
            return response()->json([
                'message' => 'cart_item empty',
                'data' => null
            ], 200);
        }

        return response()->json([
            'message' => 'cart retrieved successfully',
            'data' => $cart_item
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'], // عشان ابعته ف بادي بتاع بوست مان
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $user = auth()->user();
        $cart_item = CartItem::where('user_id', $user->id)
            ->where('product_id', $data['product_id'])->first();

        $product = Product::find($data['product_id']);
        // بجيب المنتج اللي العميل اختاره من جدول برودكتس باستخدام id

        if ($cart_item) {

            $new_quantity = $cart_item->quantity + $data['quantity'];

            if ($new_quantity <= $product->stock) {
                $cart_item->quantity = $new_quantity;
                $cart_item->save();

                return response()->json([
                    'message' => 'product quantity updated in cart successfully',
                    'data' => $cart_item
                ], 200);

            } else {

                return response()->json([
                    'message' => 'Not enough stock available',
                    'data' => null
                ], 422);
            }

        } else {

            if ($data['quantity'] <= $product->stock) {

                $cart_item = CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => $data['quantity']
                ]);

                return response()->json([
                    'message' => 'product added to cart successfully',
                    'data' => $cart_item
                ], 201);

            } else {

                return response()->json([
                    'message' => 'Not enough stock available',
                    'data' => null
                ], 422);

            }


        }

    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $user = auth()->user();

        $cart_item = CartItem::where('user_id', $user->id)
            ->where('id', $id)
            ->first();

        if (!$cart_item) {
            return response()->json([
                'message' => 'cart item not found',
                'data' => null
            ], 404);
        }

        $product = Product::find($cart_item->product_id);

        if ($data['quantity'] > $product->stock) {
            return response()->json([
                'message' => 'Not enough stock available',
                'data' => null
            ], 422);
        }

        $cart_item->quantity = $data['quantity'];
        $cart_item->save();

        return response()->json([
            'message' => 'cart item updated successfully',
            'data' => $cart_item
        ], 200);
    }

    public function destroy($id)
    {
        $user = auth()->user();
        $cart_item = CartItem::where('user_id', $user->id)
            ->where('id', $id)->first();

        if (!$cart_item) {
            return response()->json([
                'message' => 'cart item not found',
                'data' => null
            ], 404);
        }

        $cart_item->delete();

        return response()->json([
            'message' => 'cart item deleted successfully',
            'data' => null
        ], 200);
    }
}