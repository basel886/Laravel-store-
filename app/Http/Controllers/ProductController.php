<?php

namespace App\Http\Controllers;

use App\Models\Admin\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'required|exists:categories,id',
        ], [
            'name.required' => 'حقل اسم المنتج مطلوب',
            'quantity.required' => 'حقل الكمية مطلوب',
            'quantity.integer' => 'حقل الكمية يجب أن يكون رقماً صحيحاً',
            'quantity.min' => 'حقل الكمية يجب ألا يقل عن 0',
            'price.required' => 'حقل السعر مطلوب',
            'price.numeric' => 'حقل السعر يجب أن يكون رقماً',
            'price.min' => 'حقل السعر يجب ألا يقل عن 0',
            'category.required' => 'حقل الصنف مطلوب',
            'category.exists' => 'الصنف المحدد غير موجود',
        ]);

        Product::create([
            'name' => $request->name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category,
        ]);

        return redirect('products')->with('success', 'تمت إضافة المنتج بنجاح');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'category' => 'required|exists:categories,id',
        ], [
            'name.required' => 'حقل اسم المنتج مطلوب',
            'quantity.required' => 'حقل الكمية مطلوب',
            'quantity.integer' => 'حقل الكمية يجب أن يكون رقماً صحيحاً',
            'quantity.min' => 'حقل الكمية يجب ألا يقل عن 0',
            'price.required' => 'حقل السعر مطلوب',
            'price.numeric' => 'حقل السعر يجب أن يكون رقماً',
            'price.min' => 'حقل السعر يجب ألا يقل عن 0',
            'category.required' => 'حقل الصنف مطلوب',
            'category.exists' => 'الصنف المحدد غير موجود',
        ]);

        $product->update([
            'name' => $request->name,
            'quantity' => $request->quantity,
            'price' => $request->price,
            'description' => $request->description,
            'category_id' => $request->category,
        ]);

        return redirect('products')->with('success', 'تم تعديل المنتج بنجاح');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect('products')->with('success', 'تم حذف المنتج بنجاح');
    }
}
