<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('it_IT');
        
        // Ottieni categorie e tag esistenti
        $categories = \App\Models\Category::all();
        $tags = \App\Models\Tag::all();
        
        $products = [
            [
                'name' => 'Corso Completo Laravel 11',
                'description' => 'Impara Laravel 11 da zero con esempi pratici e progetti reali. Include API REST, autenticazione e deployment.',
                'price' => 99.99,
                'category_id' => $categories->where('name', 'Corsi Online')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'E-book PHP Moderno',
                'description' => 'Guida completa alle moderne tecniche di sviluppo PHP. Copre PHP 8.3, OOP avanzato e best practices.',
                'price' => 29.99,
                'category_id' => $categories->where('name', 'E-books')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Template Dashboard Admin',
                'description' => 'Template responsive per dashboard amministrative. Include componenti Bootstrap e JavaScript.',
                'price' => 49.99,
                'category_id' => $categories->where('name', 'Template')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Pack Icone Premium',
                'description' => 'Collezione di 500+ icone vettoriali in formato SVG e PNG. Perfette per app e siti web.',
                'price' => 19.99,
                'category_id' => $categories->where('name', 'Grafica')->first()->id,
                'is_active' => true,
            ],
            [
                'name' => 'Software Gestionale',
                'description' => 'Applicazione desktop per la gestione di piccole e medie imprese. Include fatturazione e inventario.',
                'price' => 199.99,
                'category_id' => $categories->where('name', 'Software')->first()->id,
                'is_active' => true,
            ],
        ];
        
        foreach ($products as $productData) {
            $product = \App\Models\Product::create($productData);
            
            // Associa tag casuali (2-5 tag per prodotto)
            $randomTags = $tags->random(rand(2, 5));
            $product->tags()->attach($randomTags->pluck('id'));
        }
        
        // Crea altri prodotti casuali
        for ($i = 0; $i < 15; $i++) {
            $product = \App\Models\Product::create([
                'name' => $faker->words(3, true),
                'description' => $faker->paragraph(3),
                'price' => $faker->randomFloat(2, 5, 299),
                'category_id' => $categories->random()->id,
                'is_active' => $faker->boolean(90), // 90% attivi
            ]);
            
            // Associa tag casuali
            $randomTags = $tags->random(rand(1, 4));
            $product->tags()->attach($randomTags->pluck('id'));
        }
    }
}
