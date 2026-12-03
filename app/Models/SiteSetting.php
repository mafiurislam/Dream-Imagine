<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'group',
        'key',
        'value',
    ];

    public static function allKeyed(): array
    {
        return static::query()->pluck('value', 'key')->toArray();
    }

    public static function setMany(string $group, array $data): void
    {
        foreach ($data as $key => $value) {
            static::updateOrCreate(
                ['key' => $key],
                ['group' => $group, 'value' => $value]
            );
        }
    }
}
