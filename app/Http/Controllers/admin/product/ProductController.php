<?php

namespace App\Http\Controllers\admin\product;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Storage;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::all();
        return view('admin.product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:50'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,webp,png', 'max:2048']
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }


        Product::create($data);
        return redirect()->route('products.index.admin')->with('success', 'تم اضافة المنتج بنجاح');

    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product.edit', compact('product', 'categories'));
    }

    public function update(request $request, $id)
    {
        $product = product::findOrFail($id);
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'product_name' => ['required', 'string', 'max:50'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,webp,png', 'max:2048']
        ]);

        if ($request->hasFile('image')) {  // اليوزر اختار صوره جديده

            if ($product->image) {  //  همسح الصوره القديمه
                Storage::disk('public')->delete($product->image);
            }
            // هعمل ستور للصوره الجديده
            $data['image'] = $request->file('image')->store('product', 'public'); // بقوله هات الملف اللي يوزر رفعه اسمه ايميج وخزنه ف برودكت
        }



        $product->update($data);
        return redirect()->route('products.index.admin')->with('success', 'تم تعديل المنتج بنجاح');

    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index.admin')->with('success', 'تم مسح المنتج بنجاح');
    }



}