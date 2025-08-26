<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::pluck('id')->random(),
            'car_model_id' => \App\Models\CarModel::pluck('id')->random(),
            'year' => $this->faker->year(),
            'run' => $this->faker->numberBetween(0, 1000000),
            'color' => $this->faker->colorName(),
        ];
    }
}
