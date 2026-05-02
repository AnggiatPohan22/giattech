<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'icon',
        'price',
        'service_type',
        'features',
        'is_active',
        'order',
        'featured_image',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'features' => 'json', // Simpan fitur sebagai JSON array
        'price' => 'decimal:2',
    ];

    /**
     * Service types yang tersedia
     */
    public static function serviceTypes(): array
    {
        return [
            'IT Support' => 'IT Support',
            'IT Freelance' => 'IT Freelance',
            'Web Development' => 'Web Development',
            'OTA E-Commerce Villa' => 'OTA E-Commerce Villa',
        ];
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope: Hanya active services
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('order');
    }

    /**
     * Scope: Cari berdasarkan service type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('service_type', $type);
    }

    /**
     * Scope: Search services
     */
    public function scopeSearch($query, $search)
    {
        return $query->where('title', 'like', "%{$search}%")
            ->orWhere('short_description', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%");
    }
}