<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Product extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'description',
        'price',
        'category_id',
        'is_active',
    ];
    
    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
    ];
    
    /**
     * Relazione Many-to-One con Category
     * Un prodotto appartiene a una categoria
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    /**
     * Relazione One-to-Many con Image
     * Un prodotto ha molte immagini
     */
    public function images(): HasMany
    {
        return $this->hasMany(Image::class)->orderBy('sort_order');
    }
    
    /**
     * Relazione Many-to-Many con Tag
     * Un prodotto può avere molti tag
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'product_tag');
    }
    
    /**
     * Scope per filtrare prodotti attivi
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }
    
    /**
     * Scope per filtrare per nome
     */
    public function scopeFilterByName(Builder $query, string $name): void
    {
        $query->where('name', 'like', '%' . $name . '%');
    }
    
    /**
     * Scope per filtrare per categoria
     */
    public function scopeFilterByCategory(Builder $query, int $categoryId): void
    {
        $query->where('category_id', $categoryId);
    }
    
    /**
     * Scope per filtrare per tag
     */
    public function scopeFilterByTag(Builder $query, string $tagSlug): void
    {
        $query->whereHas('tags', function ($q) use ($tagSlug) {
            $q->where('slug', $tagSlug);
        });
    }
}
