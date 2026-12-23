<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class overviewController extends Controller
{
    public function index()
    {
        $recentOrders = Order::with('user')->oldest()->take(3)->get();
        $products = Product::count();
        $users = User::count();
        $orders = Order::count();
        $total = Order::sum('total');

        return view('admin.index', compact('products', 'users', 'orders', 'total', 'recentOrders'));
    }
}