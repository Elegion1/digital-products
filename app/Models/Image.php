<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Image extends Model
{
    protected $fillable = [
        'product_id',
        'path',
        'alt_text',
        'is_primary',
        'sort_order',
    ];
    
    protected $casts = [
        'is_primary' => 'boolean',
    ];
    
    /**
     * Relazione Many-to-One con Product
     * Un'immagine appartiene a un prodotto
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
