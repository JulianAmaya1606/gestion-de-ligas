<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Liga>
 */
class LigaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'nombre' => $this->faker->word(),
        'pais' => $this->faker->country(),
        'temporada' => $this->faker->year(),
        'descripcion' => $this->faker->sentence(),
        'estado' => $this->faker->boolean()
    ];
}
}
