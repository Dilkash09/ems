<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Event;
use App\Models\Booking;
use Carbon\Carbon;

class AttendeeActionsTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function a_user_can_successfully_register_as_an_attendee()
    {
        $userData = [
            'name' => 'Test Attendee',
            'email' => 'attendee@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'agree_to_terms' => true,
        ];

        $response = $this->post(route('register'), $userData);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'attendee@example.com',
            'user_type' => 'attendee'
        ]);
    }

    /** @test */
    public function a_registered_attendee_can_log_in_and_log_out()
    {
        $attendee = User::factory()->attendee()->create([
            'password' => bcrypt('password'),
        ]);

        // Test login
        $response = $this->post(route('login'), [
            'email' => $attendee->email,
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($attendee);

        // Test logout
        $response = $this->post(route('logout'));
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /** @test */
    public function a_logged_in_attendee_can_book_an_available_upcoming_event()
    {
        $attendee = User::factory()->attendee()->create();
        $event = Event::factory()->create([
            'date_time' => Carbon::now()->addDays(1),
            'capacity' => 10,
        ]);

        $this->actingAs($attendee);

        $response = $this->post(route('bookings.store', $event));

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('bookings', [
            'user_id' => $attendee->id,
            'event_id' => $event->id,
        ]);
    }

    /** @test */
    public function after_booking_an_attendee_can_see_the_event_on_their_bookings_page()
    {
        $attendee = User::factory()->attendee()->create();
        $event = Event::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $attendee->id,
            'event_id' => $event->id,
        ]);

        $this->actingAs($attendee);

        $response = $this->get(route('attendee.bookings'));

        $response->assertStatus(200);
        $response->assertSee($event->title);
        $response->assertSee($event->location);
    }

    /** @test */
    public function an_attendee_cannot_book_the_same_event_more_than_once()
    {
        $attendee = User::factory()->attendee()->create();
        $event = Event::factory()->create();

        // Create first booking
        Booking::factory()->create([
            'user_id' => $attendee->id,
            'event_id' => $event->id,
        ]);

        $this->actingAs($attendee);

        // Attempt to book same event again
        $response = $this->post(route('bookings.store', $event));

        // Check for either session errors or redirect with error message
        if (session()->has('errors')) {
            $response->assertSessionHasErrors();
        } else {
            $response->assertRedirect();
            // Check if there's any error flash message
            $response->assertSessionHas('error');
        }
        
        $this->assertDatabaseCount('bookings', 1);
    }

    /** @test */
     public function an_attendee_cannot_book_a_full_event()
    {
        $attendee = User::factory()->attendee()->create();
        $event = Event::factory()->create([
            'capacity' => 2, // Small capacity
        ]);

        // Book all available spots
        Booking::factory()->count(2)->create([
            'event_id' => $event->id,
        ]);

        $this->actingAs($attendee);

        $response = $this->post(route('bookings.store', $event));

        // Check for either session errors or redirect with error message
        if (session()->has('errors')) {
            $response->assertSessionHasErrors();
        } else {
            $response->assertRedirect();
            // Check if there's any error flash message
            $response->assertSessionHas('error');
        }
        
        $this->assertDatabaseCount('bookings', 2); // Should still only have 2 bookings
    }

    /** @test */
    public function an_attendee_cannot_see_edit_or_delete_buttons_on_any_event_page()
    {
        $attendee = User::factory()->attendee()->create();
        $organiser = User::factory()->organiser()->create();
        $event = Event::factory()->create([
            'organiser_id' => $organiser->id,
        ]);

        $this->actingAs($attendee);

        $response = $this->get(route('events.show', $event));

        $response->assertStatus(200);
        $response->assertDontSee('Edit');
        $response->assertDontSee('Delete');
        $response->assertSee('Book Now');
    }
}