<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = \App\Models\Product::all();
        
        foreach ($products as $product) {
            // Ogni prodotto avrà 1-4 immagini simulate
            $numImages = rand(1, 4);
            
            for ($i = 0; $i < $numImages; $i++) {
                \App\Models\Image::create([
                    'product_id' => $product->id,
                    'path' => 'products/placeholder-' . $product->id . '-' . ($i + 1) . '.jpg',
                    'alt_text' => 'Immagine ' . ($i + 1) . ' di ' . $product->name,
                    'is_primary' => $i === 0, // La prima immagine è sempre primaria
                    'sort_order' => $i,
                ]);
            }
        }
    }
}
