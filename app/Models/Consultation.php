<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'location',
        'property_type',
        'budget',
        'message',
        'source',
        'status',
        'admin_notes',
    ];
}
