<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use App\Models\Cover;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        User::factory(10)->create();
        Cover::factory(10)->create();
        Book::factory(10)->create();
        Author::factory(10)->create();

        User::factory()->create([
            'name' => fake()->name(),
            'email' => fake()->email(),
        ]);

        

    }
}
