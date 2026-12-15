<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $categories = Category::all();

        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate(
            ['name' => ['required', 'string', 'max:255', 'unique:categories,name']],
            $this->messages(),
            $this->attributes()
        );

        Category::create($validated);

        return redirect('categories')->with('success', 'تمت إضافة الصنف بنجاح.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate(
            ['name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)]],
            $this->messages(),
            $this->attributes()
        );

        $category->update($validated);

        return redirect('categories')->with('success', 'تم تعديل الصنف بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->exists()) {
            return redirect('categories')->with('error', 'لا يمكن حذف صنف يحتوي على منتجات. احذف منتجاته أو انقلها إلى صنف آخر أولاً.');
        }

        $category->delete();

        return redirect('categories')->with('success', 'تم حذف الصنف بنجاح.');
    }

    private function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'max' => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
            'unique' => 'هذا :attribute موجود مسبقاً.',
        ];
    }

    private function attributes(): array
    {
        return ['name' => 'اسم الصنف'];
    }
}
