<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Category;
use App\Models\Image;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageApiTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        
        Storage::fake('public');
        
        $category = Category::factory()->create();
        $this->product = Product::factory()->create([
            'category_id' => $category->id
        ]);
    }

    /** @test */
    public function it_can_upload_image_to_product()
    {
        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->postJson("/api/products/{$this->product->id}/images", [
            'image' => $file,
            'alt_text' => 'Test Product Image'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.alt_text', 'Test Product Image')
                 ->assertJsonStructure([
                     'data' => [
                         'id',
                         'path',
                         'url',
                         'alt_text',
                         'created_at'
                     ]
                 ]);

        $this->assertDatabaseHas('images', [
            'product_id' => $this->product->id,
            'alt_text' => 'Test Product Image'
        ]);

        $this->assertTrue(Storage::disk('public')->exists('products/' . $file->hashName()));
    }

    /** @test */
    public function it_can_delete_image()
    {
        $file = UploadedFile::fake()->image('product.jpg');
        Storage::disk('public')->put('products/' . $file->hashName(), 'fake-content');

        $image = Image::create([
            'product_id' => $this->product->id,
            'path' => 'storage/products/' . $file->hashName(),
            'alt_text' => 'Test Image'
        ]);

        $response = $this->deleteJson("/api/images/{$image->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('images', ['id' => $image->id]);
    }

    /** @test */
    public function it_validates_image_upload()
    {
        $response = $this->postJson("/api/products/{$this->product->id}/images", [
            'image' => 'not-an-image'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['image']);
    }

    /** @test */
    public function it_validates_image_file_type()
    {
        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->postJson("/api/products/{$this->product->id}/images", [
            'image' => $file
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['image']);
    }

    /** @test */
    public function it_validates_image_file_size()
    {
        // Simula un file troppo grande (3MB quando il limite è 2MB)
        $file = UploadedFile::fake()->create('large-image.jpg', 3072, 'image/jpeg');

        $response = $this->postJson("/api/products/{$this->product->id}/images", [
            'image' => $file
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['image']);
    }

    /** @test */
    public function it_requires_valid_product_for_image_upload()
    {
        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->postJson("/api/products/999/images", [
            'image' => $file
        ]);

        $response->assertStatus(404);
    }
}
