<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    // Not used — all books are seeded manually with realistic Moroccan/French titles
    public function definition(): array
    {
        return [
            'title'    => 'Livre de référence',
            'author'   => 'Auteur Inconnu',
            'isbn'     => $this->faker->unique()->isbn13(),
            'category' => 'Autre',
            'quantity' => 1,
            'image'    => 'default-book.png',
        ];
    }
}
