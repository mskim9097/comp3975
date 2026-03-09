<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'FirstName' => $this->faker->firstName(),
            'LastName' => $this->faker->lastName(),
            'School' => $this->faker->randomElement(['Nursing', 'Mining', 'Computing', 'Business', ' Medicine',
                'Engeneering', 'Education', 'Law', 'Arts', 'Science']),
        ];
    }
}
