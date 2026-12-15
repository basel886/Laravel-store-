<?php

namespace Database\Seeders;

use App\Models\Admin\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            ['name' => 'حذاء رياضي',   'category' => 'أحذية',      'quantity' => 30, 'price' => 120, 'description' => 'حذاء رياضي مريح للاستخدام اليومي.'],
            ['name' => 'حذاء جلد',     'category' => 'أحذية',      'quantity' => 15, 'price' => 200, 'description' => 'حذاء جلد طبيعي بتصميم كلاسيكي.'],
            ['name' => 'تيشرت',        'category' => 'ملابس',      'quantity' => 15, 'price' => 50,  'description' => 'تيشرت قطني صناعة تركية.'],
            ['name' => 'قميص رسمي',    'category' => 'ملابس',      'quantity' => 25, 'price' => 90,  'description' => 'قميص رسمي بخامة عالية الجودة.'],
            ['name' => 'ساعة يد',      'category' => 'اكسسوارات',  'quantity' => 10, 'price' => 250, 'description' => 'ساعة يد أنيقة مقاومة للماء.'],
            ['name' => 'حزام جلد',     'category' => 'اكسسوارات',  'quantity' => 40, 'price' => 35,  'description' => 'حزام جلد بنقش عصري.'],
            ['name' => 'عطر رجالي',    'category' => 'عطور',       'quantity' => 20, 'price' => 150, 'description' => 'عطر رجالي برائحة خشبية.'],
        ];

        foreach ($products as $item) {
            $category = Category::where('name', $item['category'])->firstOrFail();

            Product::firstOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $category->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'description' => $item['description'],
                ]
            );
        }
    }
}
