<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected Category $category;
    protected Tag $tag;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Crea dati di test
        $this->category = Category::factory()->create([
            'name' => 'Test Category',
            'slug' => 'test-category'
        ]);
        
        $this->tag = Tag::factory()->create([
            'name' => 'Test Tag',
            'slug' => 'test-tag'
        ]);
    }

    /** @test */
    public function it_can_list_products()
    {
        Product::factory(5)->create(['category_id' => $this->category->id]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'name',
                             'description',
                             'price',
                             'is_active',
                             'category',
                             'images',
                             'tags'
                         ]
                     ],
                     'meta' => [
                         'current_page',
                         'last_page',
                         'per_page',
                         'total'
                     ]
                 ]);
    }

    /** @test */
    public function it_can_create_product()
    {
        $productData = [
            'name' => 'Test Product',
            'description' => 'Test Description',
            'price' => 99.99,
            'category_id' => $this->category->id
        ];

        $response = $this->postJson('/api/products', $productData);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Test Product')
                 ->assertJsonPath('data.price', '99.99');
                 
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'price' => 99.99
        ]);
    }

    /** @test */
    public function it_can_show_product()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $product->id)
                 ->assertJsonPath('data.name', $product->name);
    }

    /** @test */
    public function it_can_update_product()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);

        $updateData = [
            'name' => 'Updated Product',
            'description' => 'Updated Description',
            'price' => 149.99,
            'category_id' => $this->category->id
        ];

        $response = $this->putJson("/api/products/{$product->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Product');
                 
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product'
        ]);
    }

    /** @test */
    public function it_can_delete_product()
    {
        $product = Product::factory()->create(['category_id' => $this->category->id]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    /** @test */
    public function it_can_filter_products_by_name()
    {
        Product::factory()->create([
            'name' => 'Laravel Course',
            'category_id' => $this->category->id,
            'is_active' => true
        ]);
        Product::factory()->create([
            'name' => 'Vue Course', 
            'category_id' => $this->category->id,
            'is_active' => true
        ]);

        $response = $this->getJson('/api/products?search=Laravel');

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    /** @test */
    public function it_can_filter_products_by_category()
    {
        $category2 = Category::factory()->create();
        
        Product::factory()->create([
            'category_id' => $this->category->id,
            'is_active' => true
        ]);
        Product::factory()->create([
            'category_id' => $category2->id,
            'is_active' => true
        ]);

        $response = $this->getJson("/api/products?category_id={$this->category->id}");

        $response->assertStatus(200);
        $this->assertEquals(1, count($response->json('data')));
    }

    /** @test */
    public function it_validates_required_fields_on_create()
    {
        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'description', 'price', 'category_id']);
    }

    /** @test */
    public function it_paginates_results()
    {
        Product::factory(15)->create([
            'category_id' => $this->category->id,
            'is_active' => true  // Assicuriamoci che siano tutti attivi
        ]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
                 ->assertJsonPath('meta.per_page', 12)
                 ->assertJsonPath('meta.total', 15);
    }
}
