<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTagsApiTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;
    protected Tag $tag1;
    protected Tag $tag2;

    protected function setUp(): void
    {
        parent::setUp();
        
        $category = Category::factory()->create();
        $this->product = Product::factory()->create(['category_id' => $category->id]);
        $this->tag1 = Tag::factory()->create(['name' => 'PHP']);
        $this->tag2 = Tag::factory()->create(['name' => 'Laravel']);
    }

    /** @test */
    public function it_can_add_tags_to_product()
    {
        $response = $this->postJson("/api/products/{$this->product->id}/tags", [
            'tag_ids' => [$this->tag1->id, $this->tag2->id]
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $this->product->id);

        $this->assertDatabaseHas('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag1->id
        ]);
        
        $this->assertDatabaseHas('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag2->id
        ]);
    }

    /** @test */
    public function it_can_remove_tags_from_product()
    {
        // Prima aggiungi i tag
        $this->product->tags()->attach([$this->tag1->id, $this->tag2->id]);

        $response = $this->deleteJson("/api/products/{$this->product->id}/tags", [
            'tag_ids' => [$this->tag1->id]
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag1->id
        ]);
        
        $this->assertDatabaseHas('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag2->id
        ]);
    }

    /** @test */
    public function it_can_sync_tags_on_product()
    {
        // Prima aggiungi un tag
        $this->product->tags()->attach([$this->tag1->id]);

        $response = $this->putJson("/api/products/{$this->product->id}/tags", [
            'tag_ids' => [$this->tag2->id]
        ]);

        $response->assertStatus(200);

        // Il tag1 dovrebbe essere rimosso, il tag2 aggiunto
        $this->assertDatabaseMissing('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag1->id
        ]);
        
        $this->assertDatabaseHas('product_tag', [
            'product_id' => $this->product->id,
            'tag_id' => $this->tag2->id
        ]);
    }

    /** @test */
    public function it_can_clear_all_tags_from_product()
    {
        // Prima aggiungi i tag
        $this->product->tags()->attach([$this->tag1->id, $this->tag2->id]);

        $response = $this->deleteJson("/api/products/{$this->product->id}/tags/all");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('product_tag', [
            'product_id' => $this->product->id
        ]);
    }

    /** @test */
    public function it_validates_tag_ids_when_adding_tags()
    {
        $response = $this->postJson("/api/products/{$this->product->id}/tags", [
            'tag_ids' => [999]
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['tag_ids.0']);
    }

    /** @test */
    public function it_handles_nonexistent_product_for_tag_operations()
    {
        $response = $this->postJson("/api/products/999/tags", [
            'tag_ids' => [$this->tag1->id]
        ]);

        $response->assertStatus(404);
    }
}
