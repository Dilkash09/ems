<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Event;
use App\Models\User;
use Carbon\Carbon;

class GuestAccessTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_guest_can_view_the_paginated_list_of_upcoming_events()
    {
        // Create past and future events
        $pastEvent = Event::factory()->create([
            'date_time' => Carbon::now()->subDays(2),
        ]);
        
        $upcomingEvents = Event::factory()->count(10)->create([
            'date_time' => Carbon::now()->addDays(1),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($upcomingEvents[0]->title);
        $response->assertDontSee($pastEvent->title);
    }

    /** @test */
    public function a_guest_can_view_a_specific_event_details_page()
    {
        $event = Event::factory()->create();

        $response = $this->get(route('events.show', $event));

        $response->assertStatus(200);
        $response->assertSee($event->title);
        $response->assertSee($event->description);
    }

    /** @test */
    public function a_guest_is_redirected_when_accessing_protected_routes()
    {
        // Test organiser dashboard access
        $response = $this->get(route('organiser.dashboard'));
        $response->assertRedirect(route('login'));

        // Test my-bookings access
        $response = $this->get(route('attendee.bookings'));
        $response->assertRedirect(route('login'));

        // Test event creation
        $response = $this->get(route('organiser.events.create'));
        $response->assertRedirect(route('login'));
    }

    /** @test */
    public function a_guest_cannot_see_action_buttons_on_event_details_page()
    {
        $event = Event::factory()->create();

        $response = $this->get(route('events.show', $event));

        $response->assertStatus(200);
        $response->assertDontSee('Book Now');
        $response->assertDontSee('Edit');
        $response->assertDontSee('Delete');
    }
}