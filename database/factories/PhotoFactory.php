<?php

namespace Database\Factories;

use App\Models\Photo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PhotoFactory extends Factory
{
    protected $model = Photo::class;

    public function definition(): array
    {
        return [
            'image' => 'photos/contoh.jpg',
            'caption' => null,
            'position' => 0,
            'is_published' => true,
        ];
    }
}
