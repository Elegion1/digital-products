<?php

namespace Tests\Feature;

use App\Models\Tag;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TagApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_list_tags()
    {
        Tag::factory(3)->create();

        $response = $this->getJson('/api/tags');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'data' => [
                         '*' => [
                             'id',
                             'name',
                             'slug'
                         ]
                     ]
                 ]);
    }

    /** @test */
    public function it_can_create_tag()
    {
        $tagData = [
            'name' => 'Test Tag'
        ];

        $response = $this->postJson('/api/tags', $tagData);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'Test Tag')
                 ->assertJsonPath('data.slug', 'test-tag');
                 
        $this->assertDatabaseHas('tags', [
            'name' => 'Test Tag',
            'slug' => 'test-tag'
        ]);
    }

    /** @test */
    public function it_can_show_tag()
    {
        $tag = Tag::factory()->create();

        $response = $this->getJson("/api/tags/{$tag->id}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.id', $tag->id)
                 ->assertJsonPath('data.name', $tag->name);
    }

    /** @test */
    public function it_can_update_tag()
    {
        $tag = Tag::factory()->create();

        $updateData = [
            'name' => 'Updated Tag'
        ];

        $response = $this->putJson("/api/tags/{$tag->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Tag');
                 
        $this->assertDatabaseHas('tags', [
            'id' => $tag->id,
            'name' => 'Updated Tag'
        ]);
    }

    /** @test */
    public function it_can_delete_tag()
    {
        $tag = Tag::factory()->create();

        $response = $this->deleteJson("/api/tags/{$tag->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('tags', ['id' => $tag->id]);
    }

    /** @test */
    public function it_validates_required_fields_on_create()
    {
        $response = $this->postJson('/api/tags', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name']);
    }

    /** @test */
    public function it_prevents_duplicate_names()
    {
        Tag::factory()->create(['name' => 'Existing Tag']);

        $response = $this->postJson('/api/tags', [
            'name' => 'Existing Tag'
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name']);
    }
}
