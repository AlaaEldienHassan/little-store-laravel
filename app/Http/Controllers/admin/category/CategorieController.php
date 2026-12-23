<?php

namespace App\Http\Controllers\admin\category;
use App\Http\Controllers\Controller;

use App\Models\Category;
use Illuminate\Http\Request;

class CategorieController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.category.index', compact('categories'));
    }

    public function store(request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50']
        ]);

        Category::create($data);
        return redirect()->route('category.index.admin')->with('success', 'تم اضافة التصنيف بنجاح');

    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return redirect()->route('category.index.admin')->with('success', 'تم حذف التصنيف بنجاح');


    }
}