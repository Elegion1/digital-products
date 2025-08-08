<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBulkApiTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->category = Category::factory()->create();
    }

    /** @test */
    public function it_can_bulk_activate_products()
    {
        $products = Product::factory(3)->create([
            'category_id' => $this->category->id,
            'is_active' => false
        ]);

        $productIds = $products->pluck('id')->toArray();

        $response = $this->postJson('/api/products/bulk-activate', [
            'product_ids' => $productIds
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('updated_count', 3);

        foreach ($products as $product) {
            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'is_active' => true
            ]);
        }
    }

    /** @test */
    public function it_can_bulk_deactivate_products()
    {
        $products = Product::factory(3)->create([
            'category_id' => $this->category->id,
            'is_active' => true
        ]);

        $productIds = $products->pluck('id')->toArray();

        $response = $this->postJson('/api/products/bulk-deactivate', [
            'product_ids' => $productIds
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('updated_count', 3);

        foreach ($products as $product) {
            $this->assertDatabaseHas('products', [
                'id' => $product->id,
                'is_active' => false
            ]);
        }
    }

    /** @test */
    public function it_can_bulk_delete_products()
    {
        $products = Product::factory(3)->create([
            'category_id' => $this->category->id
        ]);

        $productIds = $products->pluck('id')->toArray();

        $response = $this->postJson('/api/products/bulk-delete', [
            'product_ids' => $productIds
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('success', true)
                 ->assertJsonPath('deleted_count', 3);

        foreach ($products as $product) {
            $this->assertDatabaseMissing('products', [
                'id' => $product->id
            ]);
        }
    }

    /** @test */
    public function it_validates_product_ids_for_bulk_operations()
    {
        $response = $this->postJson('/api/products/bulk-activate', [
            'product_ids' => []
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['product_ids']);
    }

    /** @test */
    public function it_validates_existing_products_for_bulk_operations()
    {
        $response = $this->postJson('/api/products/bulk-activate', [
            'product_ids' => [999, 998, 997]
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['product_ids.0', 'product_ids.1', 'product_ids.2']);
    }

    /** @test */
    public function it_handles_mixed_valid_invalid_ids()
    {
        $product = Product::factory()->create([
            'category_id' => $this->category->id
        ]);

        $response = $this->postJson('/api/products/bulk-activate', [
            'product_ids' => [$product->id, 999]
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['product_ids.1']);
    }
}
