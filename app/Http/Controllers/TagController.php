<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Resources\TagResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $tags = Tag::withCount('products')->get();
        
        return TagResource::collection($tags);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): TagResource
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name',
        ]);
        
        $tag = Tag::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);
        
        return new TagResource($tag);
    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tag): TagResource
    {
        $tag->load('products');
        
        return new TagResource($tag);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag): TagResource
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id,
        ]);
        
        $tag->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);
        
        return new TagResource($tag);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tag): JsonResponse
    {
        // Rimuovi il tag da tutti i prodotti prima di eliminarlo
        $tag->products()->detach();
        $tag->delete();
        
        return response()->json([
            'message' => 'Tag deleted successfully'
        ], 200);
    }
}
