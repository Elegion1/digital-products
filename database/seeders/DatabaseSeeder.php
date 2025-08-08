<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seeder per il nostro e-commerce
        $this->call([
            CategorySeeder::class,
            // TagSeeder::class,
            // ProductSeeder::class,
            // ImageSeeder::class,
        ]);
        
        // Creiamo alcuni tag manualmente
        \App\Models\Tag::create(['name' => 'Premium', 'description' => 'Prodotti premium', 'is_active' => true]);
        \App\Models\Tag::create(['name' => 'Nuovo', 'description' => 'Prodotti nuovi', 'is_active' => true]);
        \App\Models\Tag::create(['name' => 'Bestseller', 'description' => 'Bestseller', 'is_active' => true]);
        
        // Creiamo alcuni prodotti manualmente
        $category = \App\Models\Category::first();
        $tags = \App\Models\Tag::all();
        
        $product1 = \App\Models\Product::create([
            'name' => 'Corso Laravel Avanzato',
            'description' => 'Un corso completo per imparare Laravel',
            'price' => 99.99,
            'category_id' => $category->id,
            'is_active' => true
        ]);
        $product1->tags()->attach($tags->pluck('id')->toArray());
        
        $this->command->info('✅ Database popolato con successo!');
        $this->command->info('🏷️  Tag: ' . \App\Models\Tag::count());
        $this->command->info('🛍️  Prodotti: ' . \App\Models\Product::count());
        $this->command->info('🖼️  Immagini: ' . \App\Models\Image::count());
    }
}
