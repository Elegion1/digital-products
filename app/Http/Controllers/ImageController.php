<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Models\Product;
use App\Http\Resources\ImageResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ImageController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Product $product): ImageResource
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'alt_text' => 'nullable|string|max:255',
            'is_primary' => 'boolean',
        ]);
        
        // Upload dell'immagine
        $path = $request->file('image')->store('products', 'public');
        
        // Se è primaria, togli il flag dalle altre immagini
        if ($request->boolean('is_primary')) {
            $product->images()->update(['is_primary' => false]);
        }
        
        $image = $product->images()->create([
            'path' => $path,
            'alt_text' => $request->alt_text,
            'is_primary' => $request->boolean('is_primary', false),
            'sort_order' => $product->images()->count(),
        ]);
        
        return new ImageResource($image);
    }

    /**
     * Display the specified resource.
     */
    public function show(Image $image): ImageResource
    {
        return new ImageResource($image);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Image $image): ImageResource
    {
        $request->validate([
            'alt_text' => 'nullable|string|max:255',
            'is_primary' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);
        
        // Se è primaria, togli il flag dalle altre immagini dello stesso prodotto
        if ($request->boolean('is_primary') && !$image->is_primary) {
            $image->product->images()->update(['is_primary' => false]);
        }
        
        $image->update($request->only(['alt_text', 'is_primary', 'sort_order']));
        
        return new ImageResource($image);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image): JsonResponse
    {
        // Elimina il file dal storage
        if (Storage::disk('public')->exists($image->path)) {
            Storage::disk('public')->delete($image->path);
        }
        
        $image->delete();
        
        return response()->json([
            'message' => 'Image deleted successfully'
        ], 200);
    }
}
