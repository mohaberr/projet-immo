<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'type',
        'transaction_type',
        'price',
        'surface_area',
        'bedrooms',
        'bathrooms',
        'description',
        'address',
        'city',
        'postal_code',
        'year_built',
        'garage',
        'garden',
        'status',
        'views',
        'is_featured'
    ];

    protected $casts = [
        'garage' => 'boolean',
        'garden' => 'boolean',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'surface_area' => 'decimal:2',
        'views' => 'integer',
        'bedrooms' => 'integer',
        'bathrooms' => 'integer',
        'year_built' => 'integer',
    ];

    /**
     * Relation avec l'utilisateur (courtier)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relation avec les images
     */
    public function images()
    {
        return $this->hasMany(PropertyImage::class)->orderBy('order');
    }

    /**
     * Obtenir l'image principale
     */
    public function getMainImageAttribute()
    {
        return $this->images()->where('is_main', true)->first() 
            ?? $this->images()->first();
    }

    /**
     * Obtenir le prix formaté
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' €';
    }

    /**
     * Obtenir l'URL de l'image principale
     */
    public function getMainImageUrlAttribute()
    {
        $mainImage = $this->mainImage;
        if ($mainImage) {
            return asset('storage/' . $mainImage->image_path);
        }
        
        // Image par défaut si aucune image
        return 'https://images.unsplash.com/photo-1570129477492-45c003edd2be?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
    }

    /**
     * Scopes pour les requêtes
     */
    public function scopeAvailable($query)
    {
        return $query->where('status', 'disponible');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByTransactionType($query, $transactionType)
    {
        return $query->where('transaction_type', $transactionType);
    }

    public function scopeInPriceRange($query, $minPrice, $maxPrice)
    {
        return $query->whereBetween('price', [$minPrice, $maxPrice]);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Incrémenter le nombre de vues
     */
    public function incrementViews()
    {
        $this->increment('views');
    }
}
