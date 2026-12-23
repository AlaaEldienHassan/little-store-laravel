<?php

namespace App\Http\Controllers\customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('user.orders.index', compact('orders'));
    }

    public function show($id)
    {

        $order = Order::with(['products', 'user'])->where('user_id', auth()->id())->findOrFail($id); // اليوزر ميشوفش طلبات غيره
        return view('user.orders.show_order', compact('order'));
    }


}