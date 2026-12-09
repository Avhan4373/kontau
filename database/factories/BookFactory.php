<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'slug' => Str::slug(fake()->unique()->words(3, true)),
            'title' => fake()->sentence(4),
            'author' => fake()->name(),
            'kind' => 'buku',
            'category' => fake()->randomElement(['Pendidikan', 'Humaniora', 'Teknologi']),
            'field' => null,
            'year' => fake()->numberBetween(2020, 2026),
            'price' => 85000,
            'old_price' => null,
            'isbn' => '978-000-0000-00-0',
            'synopsis' => fake()->paragraph(),
            'cover_variant' => 'cover--navy',
            'cover_image' => null,
            'note' => null,
            'position' => 0,
            'is_published' => true,
        ];
    }

    public function jurnal(): static
    {
        return $this->state(fn () => ['kind' => 'jurnal', 'field' => 'Pendidikan']);
    }
}
