<?php

namespace Database\Factories;

use App\Models\Section;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SectionFactory extends Factory
{
    protected $model = Section::class;

    public function definition(): array
    {
        return [
            'page' => 'tentang',
            'key' => Str::slug(fake()->unique()->words(2, true)),
            'title' => fake()->sentence(3),
            'body' => '<p>' . fake()->paragraph() . '</p>',
            'items' => null,
            'image' => null,
            'position' => 0,
            'is_visible' => true,
        ];
    }
}
