<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class MenuItem extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category',
        'rating',
        'has_detail_wrapper',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'rating' => 'integer',
            'has_detail_wrapper' => 'boolean',
        ];
    }

    public function menuCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category', 'slug');
    }

    public function getImageUrlAttribute(): string
    {
        return str_starts_with($this->image, 'menu-items/')
            ? Storage::disk('public')->url($this->image)
            : asset($this->image);
    }
}
