<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */

class BookFactory extends Factory
{
    public function definition(): array
    {
        $stock = $this->faker->numberBetween(1, 5);

        return [
            'title'     => $this->faker->sentence(3),
            'author_id' => null, // lo seteamos por state en el seeder
            'genre'     => $this->faker->randomElement(['Ficción','No Ficción','Ciencia','Historia']),
            'stock'     => $stock,
            'available' => $stock,
        ];
    }
}
