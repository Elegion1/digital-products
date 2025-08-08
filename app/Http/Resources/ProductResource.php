<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => number_format($this->price, 2),
            'price_raw' => (float) $this->price,
            'is_active' => $this->is_active,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
            
            // Relazioni
            'category' => new CategoryResource($this->whenLoaded('category')),
            'images' => ImageResource::collection($this->whenLoaded('images')),
            'tags' => TagResource::collection($this->whenLoaded('tags')),
            
            // Immagine principale per comodità
            'primary_image' => $this->when(
                $this->relationLoaded('images') && $this->images->where('is_primary', true)->first(),
                new ImageResource($this->images->where('is_primary', true)->first())
            ),
            
            // Conteggi
            'images_count' => $this->when($this->relationLoaded('images'), $this->images->count()),
            'tags_count' => $this->when($this->relationLoaded('tags'), $this->tags->count()),
        ];
    }
}
