<?php

use Illuminate\Support\Facades\Route;

// Rotta di base per confermare che l'API è attiva
Route::get('/', function () {
    return response()->json([
        'message' => 'Digital Products API is running',
        'version' => '1.0.0',
        'endpoints' => [
            'api/products' => 'Products CRUD',
            'api/categories' => 'Categories CRUD', 
            'api/tags' => 'Tags CRUD',
        ]
    ]);
});
