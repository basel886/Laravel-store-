<?php

namespace Tests\Feature;

use App\Models\Admin\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_front_page_shows_products_with_category(): void
    {
        $category = Category::create(['name' => 'أحذية']);
        Product::create(['name' => 'حذاء', 'category_id' => $category->id, 'quantity' => 1, 'price' => 10]);

        $this->get('/')->assertOk()->assertSee('حذاء')->assertSee('أحذية');
    }

    public function test_category_crud(): void
    {
        $this->post('/categories/store', ['name' => 'ساعات'])->assertRedirect('categories');
        $category = Category::firstWhere('name', 'ساعات');
        $this->assertNotNull($category);

        $this->patch('/categories/update/'.$category->id, ['name' => 'عطور'])->assertRedirect('categories');
        $this->assertSame('عطور', $category->fresh()->name);

        $this->get('/categories/delete/'.$category->id)->assertRedirect('categories');
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_product_crud_and_validation(): void
    {
        $category = Category::create(['name' => 'ملابس']);

        $this->post('/products/store', ['name' => ''])->assertSessionHasErrors(['name', 'quantity', 'price', 'category']);

        $this->post('/products/store', [
            'name' => 'تيشرت', 'quantity' => 5, 'price' => 20, 'description' => 'x', 'category' => $category->id,
        ])->assertRedirect('products');
        $product = Product::firstWhere('name', 'تيشرت');

        $this->patch('/products/update/'.$product->id, [
            'name' => 'قميص', 'quantity' => 2, 'price' => 30, 'category' => $category->id,
        ])->assertRedirect('products');
        $this->assertSame('قميص', $product->fresh()->name);

        $this->get('/products/delete/'.$product->id)->assertRedirect('products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'ملابس']);
        Product::create(['name' => 'تيشرت', 'category_id' => $category->id, 'quantity' => 1, 'price' => 1]);

        $this->get('/categories/delete/'.$category->id)->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }
}
