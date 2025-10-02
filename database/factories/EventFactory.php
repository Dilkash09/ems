<?php
// database/factories/EventFactory.php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'organiser_id' => User::factory()->organiser(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'date_time' => $this->faker->dateTimeBetween('+1 week', '+2 months'),
            'location' => $this->faker->address(),
            'capacity' => $this->faker->numberBetween(10, 100),
        ];
    }

    public function past()
    {
        return $this->state(function (array $attributes) {
            return [
                'date_time' => $this->faker->dateTimeBetween('-2 months', '-1 day'),
            ];
        });
    }

    public function full()
    {
        return $this->state(function (array $attributes) {
            return [
                'capacity' => 1, // Small capacity to easily make it full
            ];
        });
    }
}