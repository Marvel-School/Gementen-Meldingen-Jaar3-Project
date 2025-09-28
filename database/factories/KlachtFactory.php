<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Klacht>
 */
class KlachtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'naam' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'categorie' => $this->faker->randomElement(['straatverlichting', 'zwerfvuil', 'groenvoorziening', 'wegdek', 'overig']),
            'beschrijving' => $this->faker->paragraph(),
            'adres' => $this->faker->streetAddress() . ', ' . $this->faker->city(),
            'latitude' => $this->faker->latitude(50.5, 53.5), // Netherlands latitude range
            'longitude' => $this->faker->longitude(3.0, 7.5), // Netherlands longitude range
            'status' => $this->faker->randomElement(['open', 'in_behandeling', 'gesloten']),
            'ip_adres' => $this->faker->ipv4(),
        ];
    }
}
