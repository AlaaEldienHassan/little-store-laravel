<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{

    public function index()
    {
        $user = auth()->user();

        $cart_items = CartItem::where('user_id', $user->id)
            ->with('product')
            ->get();

        $subtotal = 0;

        foreach ($cart_items as $item) {
            $price = $item->product->price;
            $quantity = $item->quantity;
            $subtotal += ($price * $quantity);
        }

        $shipping = 50;
        $total = $subtotal + $shipping;

        return view('user.cart.index', compact('cart_items', 'subtotal', 'shipping', 'total'));

    }


    public function store(Request $request, $id)
    {
        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1']
        ]);

        $user = auth()->user();
        $product = Product::findOrFail($id);

        $cart_item = CartItem::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($cart_item) {

            $new_quantity = $cart_item->quantity + $data['quantity'];

            if ($new_quantity <= $product->stock) {
                $cart_item->quantity = $new_quantity;
                $cart_item->save();

                return redirect()->route('shop.index')
                    ->with('success', 'Product quantity increased successfully');
            }

            return redirect()->back()->with('error', 'Not enough stock available');

        } else {

            if ($data['quantity'] <= $product->stock) {

                CartItem::create([
                    'user_id' => $user->id,
                    'product_id' => $product->id,
                    'quantity' => $data['quantity']
                ]);

                return redirect()->route('shop.index')
                    ->with('success', 'Product added to cart successfully');
            }

            return redirect()->back()->with('error', 'Not enough stock available');
        }
    }


    public function destroy($id)
    {
        $cart_item = CartItem::where('user_id', auth()->id())
            ->findOrFail($id);

        $cart_item->delete();

        return redirect()->back()
            ->with('success', 'Product removed from cart successfully');
    }


    public function checkout(Request $request)
    {
        $user = auth()->user();

        $cart_item = CartItem::where('user_id', $user->id)
            ->with('product')
            ->get();

        if ($cart_item->isEmpty()) {
            return redirect()->route('shop.index')
                ->with('error', 'Your cart is empty');
        }

        $subtotal = 0;

        foreach ($cart_item as $item) {
            $price = $item->product->price;
            $quantity = $item->quantity;
            $subtotal += ($price * $quantity);
        }

        $shipping = 50;
        $total = $shipping + $subtotal;

        return view('user.cart.checkout', compact('subtotal', 'total', 'shipping'));
    }


    public function placeOrder(Request $request)
    {
        $data = $request->validate([
            'recipient_name' => ['required', 'string', 'max:60'],
            'phone' => ['required', 'string', 'max:20'],
            'shipping_city' => ['required', 'string', 'max:120'],
            'shipping_address' => ['required', 'string', 'max:120']
        ]);

        $user = auth()->user();

        DB::transaction(function () use ($data, $user) {

            $cart_item = CartItem::where('user_id', $user->id)
                ->with('product')
                ->get();

            $subtotal = 0;

            foreach ($cart_item as $item) {
                $price = $item->product->price;
                $quantity = $item->quantity;
                $subtotal += ($price * $quantity);
            }

            $shipping = 50;
            $total = $subtotal + $shipping;

            $order = Order::create([
                'user_id' => $user->id,
                'recipient_name' => $data['recipient_name'],
                'phone' => $data['phone'],
                'shipping_city' => $data['shipping_city'],
                'shipping_address' => $data['shipping_address'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'total' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart_item as $item) {

                $order->products()->attach($item->product_id, [
                    'quantity' => $item->quantity,
                    'price' => $item->product->price
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            CartItem::where('user_id', $user->id)->delete();

        });

        return redirect()->route('orders.index')
            ->with('success', 'Order placed successfully');
    }

}