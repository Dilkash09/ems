<?php
// database/factories/WaitlistFactory.php

namespace Database\Factories;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class WaitlistFactory extends Factory
{
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory()->attendee(),
            'position' => $this->faker->numberBetween(1, 10),
            'joined_at' => now(),
        ];
    }
}