<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PropertyImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'property_id',
        'image_path',
        'alt_text',
        'is_main',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'is_main' => 'boolean',
            'order' => 'integer',
        ];
    }

    // Relations
    public function property()
    {
        return $this->belongsTo(Property::class);
    }

    // Méthodes utilitaires
    public function getFullImageUrlAttribute()
    {
        return asset('storage/' . $this->image_path);
    }
}
