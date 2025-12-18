<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'isbn' => fake()->isbn13(),
            'description' => fake()->paragraph(5),
            'category_id' => Category::factory(),
            'publication_year' => fake()->year(),
            'publisher' => fake()->company(),
            'language' => 'en',
            'pages' => fake()->numberBetween(100, 800),
            'price' => fake()->randomFloat(2, 100, 2000),
            'is_digital_available' => fake()->boolean(70),
            'is_physical_available' => fake()->boolean(80),
            'status' => 'active',
        ];
    }
}


