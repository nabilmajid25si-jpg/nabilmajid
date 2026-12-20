<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = ['product_id', 'path'];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }

    /** URL publik gambar (butuh `php artisan storage:link`). */
    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }
}
