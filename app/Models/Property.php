<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'type',
        'transaction_type',
        'price',
        'address',
        'city',
        'postal_code',
        'latitude',
        'longitude',
        'bedrooms',
        'bathrooms',
        'surface_area',
        'land_area',
        'status',
        'user_id',
        'is_featured',
        'views',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'surface_area' => 'decimal:2',
            'land_area' => 'decimal:2',
            'is_featured' => 'boolean',
            'views' => 'integer',
        ];
    }

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function mainImage()
    {
        return $this->hasOne(PropertyImage::class)->where('is_main', true);
    }

    // Méthodes utilitaires
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price, 0, ',', ' ') . ' €';
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}
