<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'price',
        'material',
        'height',
        'width',
        'thickness',
        'production_days',
        'is_featured',
        'is_best_seller',
        'active',
        'seo_title',
        'seo_description',
        'seo_keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'height' => 'decimal:2',
        'width' => 'decimal:2',
        'thickness' => 'decimal:2',
        'production_days' => 'integer',
        'is_featured' => 'boolean',
        'is_best_seller' => 'boolean',
        'active' => 'boolean',
    ];

    /**
     * Get the category that this product belongs to
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all images for this product
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    /**
     * Get the primary image
     */
    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)
            ->where('is_primary', true);
    }

    /**
     * Get images ordered by order column
     */
    public function orderedImages(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('order', 'asc');
    }

    /**
     * Scope to get only active products
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    /**
     * Scope to get featured products
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true)->active();
    }

    /**
     * Scope to get best sellers
     */
    public function scopeBestSellers($query)
    {
        return $query->where('is_best_seller', true)->active();
    }

    /**
     * Scope to filter by category
     */
    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    /**
     * Scope to filter by material
     */
    public function scopeByMaterial($query, $material)
    {
        return $query->where('material', $material);
    }

    /**
     * Scope to filter by price range
     */
    public function scopePriceBetween($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price', [$minPrice, $maxPrice]);
    }

    /**
     * Scope to search by name or description
     */
    public function scopeSearch($query, $term)
    {
        return $query->where('name', 'like', "%{$term}%")
            ->orWhere('short_description', 'like', "%{$term}%")
            ->orWhere('description', 'like', "%{$term}%");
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

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute(): string
    {
        return 'R$ ' . number_format($this->price, 2, ',', '.');
    }

    /**
     * Get production time in readable format
     */
    public function getProductionTimeAttribute(): string
    {
        if ($this->production_days === 1) {
            return '1 dia';
        }

        if ($this->production_days <= 7) {
            return "{$this->production_days} dias";
        }

        $weeks = (int) ($this->production_days / 7);
        return "{$weeks} semana(s)";
    }

    /**
     * Increment view count
     */
    public function incrementViewCount(): void
    {
        $this->increment('view_count');
    }
}
