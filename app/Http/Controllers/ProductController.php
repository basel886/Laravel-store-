<?php

namespace App\Http\Controllers;

use App\Models\Admin\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $products = Product::with('category')->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        Product::create($this->toAttributes($validated));

        return redirect('products')->with('success', 'تمت إضافة المنتج بنجاح.');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();

        return view('admin.products.edit', compact('product', 'categories'));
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
        $product = Product::findOrFail($id);

        $validated = $request->validate($this->rules(), $this->messages(), $this->attributes());

        $product->update($this->toAttributes($validated));

        return redirect('products')->with('success', 'تم تعديل المنتج بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect('products')->with('success', 'تم حذف المنتج بنجاح.');
    }

    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'category' => ['required', 'exists:categories,id'],
        ];
    }

    private function messages(): array
    {
        return [
            'required' => 'حقل :attribute مطلوب.',
            'string' => 'حقل :attribute يجب أن يكون نصاً.',
            'max' => 'حقل :attribute يجب ألا يزيد عن :max حرفاً.',
            'integer' => 'حقل :attribute يجب أن يكون رقماً صحيحاً.',
            'numeric' => 'حقل :attribute يجب أن يكون رقماً.',
            'min' => 'حقل :attribute يجب ألا يقل عن :min.',
            'exists' => 'الصنف المحدد غير موجود.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'اسم المنتج',
            'quantity' => 'الكمية',
            'price' => 'السعر',
            'description' => 'وصف المنتج',
            'category' => 'الصنف',
        ];
    }

    /**
     * The form field is named "category"; the column is "category_id".
     */
    private function toAttributes(array $validated): array
    {
        $validated['category_id'] = $validated['category'];
        unset($validated['category']);

        return $validated;
    }
}
