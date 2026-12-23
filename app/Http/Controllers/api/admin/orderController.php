<?php

namespace App\Http\Controllers\api\admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class orderController extends Controller
{
    //
    public function index()
    {
        $orders = Order::with(['products', 'user'])->paginate(3);

        return response()->json([
            'message' => "orders retrieved successfully",
            'data' => $orders
        ], 200);
    }

    public function show($id)
    {
        $order = Order::with(['products', 'user'])->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'not data found',
                'data' => null
            ], 404);
        }

        return response()->json([
            'message' => "order retrieved successfully",
            'data' => $order
        ], 200);
    }

    public function update(Request $request, $id)
    {

        $data = $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled']
        ]);

        $order = Order::with(['products', 'user'])->find($id);
        if (!$order) {
            return response()->json([
                'message' => 'not data found',
                'data' => null
            ], 404);
        }

        $order->update($data);
        return response()->json([
            'message' => "order updated successfully",
            'data' => $order
        ], 200);

    }
}