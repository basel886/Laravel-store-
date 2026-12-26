<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        foreach (['أحذية', 'ملابس', 'اكسسوارات', 'عطور'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
