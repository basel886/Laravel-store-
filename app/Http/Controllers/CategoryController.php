<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ], [
            'name.required' => 'حقل اسم الصنف مطلوب',
            'name.unique' => 'اسم الصنف موجود مسبقاً',
        ]);

        Category::create(['name' => $request->name]);

        return redirect('categories')->with('success', 'تمت إضافة الصنف بنجاح');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ], [
            'name.required' => 'حقل اسم الصنف مطلوب',
            'name.unique' => 'اسم الصنف موجود مسبقاً',
        ]);

        $category->update(['name' => $request->name]);

        return redirect('categories')->with('success', 'تم تعديل الصنف بنجاح');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect('categories')->with('error', 'لا يمكن حذف صنف يحتوي على منتجات');
        }

        $category->delete();
        return redirect('categories')->with('success', 'تم حذف الصنف بنجاح');
    }
}
