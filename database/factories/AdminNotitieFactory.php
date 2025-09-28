<?php

namespace Database\Factories;

use App\Models\Klacht;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AdminNotitie>
 */
class AdminNotitieFactory extends Factory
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
            'user_id' => User::factory(),
            'notitie' => $this->faker->paragraph(),
        ];
    }
}