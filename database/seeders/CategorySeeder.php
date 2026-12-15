<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        foreach (['أحذية', 'ملابس', 'اكسسوارات', 'عطور'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
