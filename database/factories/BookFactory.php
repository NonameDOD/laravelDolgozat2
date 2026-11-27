<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Cover;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *#[Fillable(['title','cover_id','year'])]
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->word(),
            'cover_id' => Cover::factory(),
            'year' => fake()->numberBetween(0,2026)
        ];
    }
}
