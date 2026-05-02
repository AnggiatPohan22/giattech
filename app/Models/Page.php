<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'excerpt',
        'page_type',
        'is_published',
        'show_in_menu',
        'order',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'show_in_menu' => 'boolean',
        'published_at' => 'datetime',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Scope: Hanya published pages
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope: Pages yang ditampilkan di menu
     */
    public function scopeInMenu($query)
    {
        return $query->where('show_in_menu', true)->orderBy('order');
    }

    /**
     * Scope: Cari berdasarkan page type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('page_type', $type);
    }
}