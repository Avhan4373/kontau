<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'key',
        'title',
        'body',
        'items',
        'image',
        'position',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'position' => 'integer',
            'is_visible' => 'boolean',
        ];
    }

    public function scopeVisible($query)
    {
        return $query->where('is_visible', true);
    }
}
