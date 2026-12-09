<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'author',
        'kind',
        'category',
        'field',
        'year',
        'price',
        'old_price',
        'isbn',
        'synopsis',
        'cover_variant',
        'cover_image',
        'note',
        'position',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'price' => 'integer',
            'old_price' => 'integer',
            'position' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }
    public function url(): string
    {
        return '/katalog/' . $this->slug;
    }
}
