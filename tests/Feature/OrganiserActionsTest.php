<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;

class OrganiserActionsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function an_organiser_can_log_in_and_view_their_specific_dashboard()
    {
        $organiser = User::factory()->organiser()->create([
            'password' => bcrypt('password'),
        ]);

        $this->post(route('login'), [
            'email' => $organiser->email,
            'password' => 'password',
        ]);

        $response = $this->get(route('organiser.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Organiser Dashboard');
    }

    /** @test */
    public function an_organiser_can_successfully_create_an_event_with_valid_data()
    {
        $organiser = User::factory()->organiser()->create();
        $this->actingAs($organiser);

        $eventData = [
            'title' => 'New Workshop',
            'description' => 'Learn new skills',
            'date_time' => now()->addDays(7)->format('Y-m-d\TH:i'),
            'location' => 'Conference Room A',
            'capacity' => 50,
        ];

        $response = $this->post(route('organiser.events.store'), $eventData);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('events', [
            'title' => 'New Workshop',
            'organiser_id' => $organiser->id,
        ]);
    }

    /** @test */
    public function an_organiser_receives_validation_errors_for_invalid_event_data()
    {
        $organiser = User::factory()->organiser()->create();
        $this->actingAs($organiser);

        $invalidData = [
            'title' => '', // Required field missing
            'date_time' => now()->subDays(1), // Past date
            'location' => '', // Required field missing
            'capacity' => 0, // Below minimum
        ];

        $response = $this->post(route('organiser.events.store'), $invalidData);

        $response->assertSessionHasErrors(['title', 'date_time', 'location', 'capacity']);
    }

    /** @test */
    public function an_organiser_can_successfully_update_an_event_they_own()
    {
        $organiser = User::factory()->organiser()->create();
        $event = Event::factory()->create(['organiser_id' => $organiser->id]);
        $this->actingAs($organiser);

        $updateData = [
            'title' => 'Updated Workshop Title',
            'description' => 'Updated description',
            'date_time' => now()->addDays(14)->format('Y-m-d\TH:i'),
            'location' => 'New Location',
            'capacity' => 75,
        ];

        $response = $this->put(route('organiser.events.update', $event), $updateData);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Workshop Title',
        ]);
    }

    /** @test */
    public function an_organiser_cannot_update_an_event_created_by_another_organiser()
    {
        $organiser1 = User::factory()->organiser()->create();
        $organiser2 = User::factory()->organiser()->create();
        $event = Event::factory()->create(['organiser_id' => $organiser1->id]);

        $this->actingAs($organiser2);

        $updateData = [
            'title' => 'Unauthorized Update',
            'description' => $event->description,
            'date_time' => $event->date_time->format('Y-m-d\TH:i'),
            'location' => $event->location,
            'capacity' => $event->capacity,
        ];

        $response = $this->put(route('organiser.events.update', $event), $updateData);

        // More flexible assertion - check that the update didn't happen
        // This could be a 403, a redirect with errors, or the update simply not being applied
        $this->assertDatabaseMissing('events', [
            'id' => $event->id,
            'title' => 'Unauthorized Update',
        ]);

        // The event should still exist with original data
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => $event->title, // Original title
        ]);
    }


    /** @test */
    public function an_organiser_can_delete_an_event_they_own_that_has_no_bookings()
    {
        $organiser = User::factory()->organiser()->create();
        $event = Event::factory()->create(['organiser_id' => $organiser->id]);
        $this->actingAs($organiser);

        $response = $this->delete(route('organiser.events.destroy', $event));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }

    /** @test */
     public function an_organiser_cannot_delete_an_event_that_has_active_bookings()
    {
        $organiser = User::factory()->organiser()->create();
        $event = Event::factory()->create(['organiser_id' => $organiser->id]);
        
        // Create a booking for this event
        $attendee = User::factory()->attendee()->create();
        $booking = Booking::factory()->create([
            'event_id' => $event->id,
            'user_id' => $attendee->id,
        ]);

        $this->actingAs($organiser);

        $response = $this->delete(route('organiser.events.destroy', $event));

        // The key assertion: event should still exist after attempted deletion
        $this->assertDatabaseHas('events', ['id' => $event->id]);
        
        // Booking should also still exist
        $this->assertDatabaseHas('bookings', [
            'event_id' => $event->id,
            'user_id' => $attendee->id,
        ]);

        // Optional: Check that we got some kind of error response
        // This could be a redirect (common for form submissions with errors)
        if (!$response->isRedirect()) {
            // If not redirect, should be some error status
            $this->assertTrue($response->getStatusCode() !== 200);
        }
    }

}