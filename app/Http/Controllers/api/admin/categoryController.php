<?php

namespace App\Http\Controllers\api\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class categoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return response()->json([
            'message' => 'categories retrieved successfully',
            'data' => $categories
        ], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50']
        ]);

        $category = Category::create($data);
        return response()->json([
            'message' => 'category added successfully',
            'data' => $category
        ], 201);

    }

    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'message' => 'no data found',
                'data' => null
            ], 404);
        }

        if ($category->products()->exists()) {
            return response()->json([
                'message' => 'Cannot delete category because it has products'
            ], 409);

        }


        $category->delete();
        return response()->json([
            'message' => 'category deleted successfully',
            'data' => $category
        ], 200);
    }
}