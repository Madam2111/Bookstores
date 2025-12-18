<?php

namespace Database\Factories;

use App\Models\DigitalCopy;
use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

class DigitalCopyFactory extends Factory
{
    protected $model = DigitalCopy::class;

    public function definition(): array
    {
        return [
            'book_id' => Book::factory(),
            'format' => fake()->randomElement(['pdf', 'epub', 'audiobook']),
            'file_path' => 'digital_books/' . fake()->uuid() . '.pdf',
            'file_size' => fake()->numberBetween(1000000, 50000000) . ' bytes',
            'duration' => null,
            'is_available' => true,
        ];
    }
}


