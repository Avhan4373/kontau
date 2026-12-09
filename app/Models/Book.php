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

    /**
     * Bentuk data untuk katalog.js / cart.js / cover.js (window.KONTAU_BOOKS).
     */
    public function catalogData(): array
    {
        return [
            // id string: cocokkan dengan nilai atribut data-add di HTML.
            'id' => (string) $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'author' => $this->author,
            'kind' => $this->kind,
            'category' => $this->category,
            'field' => $this->field,
            'year' => $this->year,
            'price' => $this->price,
            'oldPrice' => $this->old_price,
            'isbn' => $this->isbn,
            'cover' => $this->cover_variant,
            'note' => $this->note,
            'synopsis' => $this->synopsis,
            'url' => $this->url(),
        ];
    }
}
