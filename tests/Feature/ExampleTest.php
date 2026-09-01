<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Guests hitting the home page are forwarded to the dashboard route.
     */
    public function test_the_home_page_redirects_to_dashboard(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/dashboard');
    }

    public function test_guests_are_redirected_to_login_from_dashboard(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_the_login_page_is_accessible(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
    }

    public function test_the_calendar_page_is_accessible(): void
    {
        $user = \App\Models\User::factory()->make();

        $response = $this->actingAs($user)->get('/calendar');

        $response->assertOk();
    }

    public function test_the_calendar_page_shows_month_navigation_and_holidays(): void
    {
        $user = \App\Models\User::factory()->make();

        $response = $this->actingAs($user)->get('/calendar?month=1&year=2026');

        $response->assertOk()
            ->assertSee('January 2026')
            ->assertSee('New Year');
    }

    public function test_user_role_can_be_created_for_manager(): void
    {
        $admin = \App\Models\User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)->post('/users', [
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'manager',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'email' => 'manager@example.com',
            'role' => 'manager',
        ]);
    }
}
