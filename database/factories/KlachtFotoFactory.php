<?php

namespace Database\Factories;

use App\Models\Klacht;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\KlachtFoto>
 */
class KlachtFotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'klacht_id' => Klacht::factory(),
            'bestandsnaam' => $this->faker->date('Y/m') . '/' . $this->faker->uuid() . '.jpg',
            'originele_naam' => $this->faker->word() . '.jpg',
        ];
    }
}