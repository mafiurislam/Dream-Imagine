<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'client_name',
        'client_role',
        'quote',
        'rating',
        'source_label',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'rating' => 'integer',
        ];
    }

    public function getInitialAttribute(): string
    {
        return strtoupper(substr(trim($this->client_name ?: 'C'), 0, 1));
    }
}
