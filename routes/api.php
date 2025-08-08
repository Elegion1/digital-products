<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\ImageController;

// Rotte per i prodotti
Route::apiResource('products', ProductController::class);

// Azioni multiple sui prodotti
Route::post('products/bulk-activate', [ProductController::class, 'bulkActivate']);
Route::post('products/bulk-deactivate', [ProductController::class, 'bulkDeactivate']);
Route::post('products/bulk-delete', [ProductController::class, 'bulkDelete']);

// Rotte specifiche per gestione tag sui prodotti
Route::post('products/{product}/tags', [ProductController::class, 'addTags']);
Route::delete('products/{product}/tags', [ProductController::class, 'removeTags']);
Route::put('products/{product}/tags', [ProductController::class, 'syncTags']);
Route::delete('products/{product}/tags/all', [ProductController::class, 'clearTags']);

// Rotte per le categorie
Route::apiResource('categories', CategoryController::class);

// Rotte per i tag
Route::apiResource('tags', TagController::class);

// Rotte per le immagini (nested sotto prodotti)
Route::post('products/{product}/images', [ImageController::class, 'store']);
Route::get('images/{image}', [ImageController::class, 'show']);
Route::put('images/{image}', [ImageController::class, 'update']);
Route::delete('images/{image}', [ImageController::class, 'destroy']);
