<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function new_users_can_register()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'agree_to_terms' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/');
    }

    /** @test */
    public function user_cannot_register_without_agreeing_to_privacy_policy()
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'agree_to_terms' => false,
        ]);

        $response->assertSessionHasErrors('agree_to_terms');
        $this->assertGuest();
    }
}