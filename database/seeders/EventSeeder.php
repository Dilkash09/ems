<?php
// database/seeders/EventSeeder.php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $organisers = User::where('user_type', 'organiser')->get();
        $attendees = User::where('user_type', 'attendee')->get();

        // Create past events
        for ($i = 1; $i <= 5; $i++) {
            Event::create([
                'organiser_id' => $organisers->random()->id,
                'title' => 'Past Event ' . $i,
                'description' => 'This is a past event description ' . $i,
                'date_time' => Carbon::now()->subDays(rand(1, 30)),
                'location' => 'Location ' . $i,
                'capacity' => rand(10, 100),
            ]);
        }

        // Create upcoming events (more than 8 to demonstrate pagination)
        for ($i = 1; $i <= 15; $i++) {
            Event::create([
                'organiser_id' => $organisers->random()->id,
                'title' => 'Upcoming Event ' . $i,
                'description' => 'This is an upcoming event description ' . $i,
                'date_time' => Carbon::now()->addDays(rand(1, 60)),
                'location' => 'Location ' . $i,
                'capacity' => rand(10, 100),
            ]);
        }

        // Create some bookings for upcoming events only
        $upcomingEvents = Event::where('date_time', '>', now())->get();

        foreach ($upcomingEvents as $event) {
            $bookingCount = rand(0, min($event->capacity, $attendees->count()));
            
            // Get random unique attendees for this event
            $randomAttendees = $attendees->random($bookingCount);
            
            foreach ($randomAttendees as $attendee) {
                // Use firstOrCreate to prevent duplicate bookings
                $event->bookings()->firstOrCreate([
                    'user_id' => $attendee->id,
                ]);
            }
        }
    }
}