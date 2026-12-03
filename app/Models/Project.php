<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'category',
        'category_label',
        'location',
        'description',
        'image_path',
        'is_featured',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function categories(): array
    {
        return [
            'living' => 'Living Room',
            'kitchen' => 'Modular Kitchen',
            'bedroom' => 'Bedrooms',
            'dining' => 'Dining & Bar',
            'commercial' => 'Commercial',
        ];
    }
}
