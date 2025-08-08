<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource with filters and pagination.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::with(['category', 'tags', 'images'])
            ->active();
            
        // Filtro per nome/ricerca
        if ($request->filled('search')) {
            $query->filterByName($request->search);
        }
        
        // Filtro per categoria
        if ($request->filled('category_id')) {
            $query->filterByCategory($request->category_id);
        }
        
        // Filtro per tag
        if ($request->filled('tag')) {
            $query->filterByTag($request->tag);
        }
        
        $products = $query->paginate(12);
        
        return ProductResource::collection($products);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): ProductResource
    {
        $product = Product::create($request->validated());
        
        // Associa i tag se presenti
        if ($request->has('tag_ids')) {
            $product->tags()->attach($request->tag_ids);
        }
        
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product): ProductResource
    {
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());
        
        // Sincronizza i tag se presenti
        if ($request->has('tag_ids')) {
            $product->tags()->sync($request->tag_ids);
        }
        
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): JsonResponse
    {
        try {
            // Prima eliminiamo le immagini associate
            $product->images()->delete();
            
            // Poi eliminiamo le relazioni con i tag
            $product->tags()->detach();
            
            // Infine eliminiamo il prodotto
            $product->delete();
            
            return response()->json([
                'success' => true,
                'message' => 'Prodotto eliminato con successo'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Errore durante l\'eliminazione del prodotto'
            ], 500);
        }
    }
    
    /**
     * Aggiungi uno o più tag al prodotto
     */
    public function addTags(Request $request, Product $product): ProductResource
    {
        $request->validate([
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);
        
        $product->tags()->attach($request->tag_ids);
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }
    
    /**
     * Rimuovi uno o più tag dal prodotto
     */
    public function removeTags(Request $request, Product $product): ProductResource
    {
        $request->validate([
            'tag_ids' => 'required|array',
            'tag_ids.*' => 'exists:tags,id'
        ]);
        
        $product->tags()->detach($request->tag_ids);
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }
    
    /**
     * Sostituisci tutti i tag del prodotto
     */
    public function syncTags(Request $request, Product $product): ProductResource
    {
        $request->validate([
            'tag_ids' => 'array',
            'tag_ids.*' => 'exists:tags,id'
        ]);
        
        $product->tags()->sync($request->tag_ids ?? []);
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }
    
    /**
     * Rimuovi tutti i tag dal prodotto
     */
    public function clearTags(Product $product): ProductResource
    {
        $product->tags()->detach();
        $product->load(['category', 'tags', 'images']);
        
        return new ProductResource($product);
    }

    /**
     * Attiva prodotti in blocco
     */
    public function bulkActivate(Request $request): JsonResponse
    {
        $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id'
        ]);

        $updatedCount = Product::whereIn('id', $request->product_ids)
            ->update(['is_active' => true]);

        return response()->json([
            'success' => true,
            'message' => "Attivati {$updatedCount} prodotti con successo",
            'updated_count' => $updatedCount
        ]);
    }

    /**
     * Disattiva prodotti in blocco
     */
    public function bulkDeactivate(Request $request): JsonResponse
    {
        $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id'
        ]);

        $updatedCount = Product::whereIn('id', $request->product_ids)
            ->update(['is_active' => false]);

        return response()->json([
            'success' => true,
            'message' => "Disattivati {$updatedCount} prodotti con successo",
            'updated_count' => $updatedCount
        ]);
    }

    /**
     * Elimina prodotti in blocco
     */
    public function bulkDelete(Request $request): JsonResponse
    {
        $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id'
        ]);

        $deletedCount = Product::whereIn('id', $request->product_ids)->count();
        Product::whereIn('id', $request->product_ids)->delete();

        return response()->json([
            'success' => true,
            'message' => "Eliminati {$deletedCount} prodotti con successo",
            'deleted_count' => $deletedCount
        ]);
    }
}
