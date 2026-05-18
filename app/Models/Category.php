<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'order',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get all products for this category
     */
    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get active products
     */
    public function activeProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('active', true);
    }

    /**
     * Get featured products
     */
    public function featuredProducts(): HasMany
    {
        return $this->hasMany(Product::class)->where('is_featured', true);
    }

    /**
     * Scope to get only active categories
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get categories ordered
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    /**
     * Generate slug from name
     */
    public static function generateSlug($name)
    {
        $slug = str($name)
            ->slug()
            ->toString();

        $count = static::where('slug', $slug)->count();

        if ($count > 0) {
            return "{$slug}-{$count}";
        }

        return $slug;
    }
}
