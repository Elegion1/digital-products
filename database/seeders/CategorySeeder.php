<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'E-books',
                'description' => 'Libri digitali e pubblicazioni elettroniche per ogni genere e interesse',
                'is_active' => true,
            ],
            [
                'name' => 'Software',
                'description' => 'Applicazioni, programmi e strumenti software per professionisti',
                'is_active' => true,
            ],
            [
                'name' => 'Corsi Online',
                'description' => 'Corsi di formazione professionale e tutorial digitali interattivi',
                'is_active' => true,
            ],
            [
                'name' => 'Template',
                'description' => 'Template professionali per siti web, presentazioni e documenti',
                'is_active' => true,
            ],
            [
                'name' => 'Musica',
                'description' => 'Brani musicali, colonne sonore e audio digitali di alta qualità',
                'is_active' => true,
            ],
            [
                'name' => 'Grafica',
                'description' => 'Elementi grafici, icone, illustrazioni e risorse creative',
                'is_active' => true,
            ],
            [
                'name' => 'Video',
                'description' => 'Video tutorial, documentari e contenuti multimediali',
                'is_active' => false, // Categoria non ancora attiva
            ],
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}
