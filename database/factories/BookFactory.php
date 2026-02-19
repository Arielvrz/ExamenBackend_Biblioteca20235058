<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalCopies = $this->faker->numberBetween(1, 10);
        $availableCopies = $this->faker->numberBetween(0, $totalCopies);

        return [
            'title'            => $this->faker->sentence(rand(2, 5), false),
            'description'      => $this->faker->paragraph(3),
            'isbn'             => $this->faker->unique()->isbn13(),
            'total_copies'     => $totalCopies,
            'available_copies' => $availableCopies,
            'status'           => $availableCopies > 0 ? 'available' : 'unavailable',
        ];
    }
}
