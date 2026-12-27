<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/')->assertRedirect('/login');
        $this->get('/tickets')->assertRedirect('/login');
        $this->get('/login')->assertOk();
    }

    public function test_an_agent_can_log_in_and_out(): void
    {
        $agent = User::factory()->create();

        $this->post('/login', ['email' => $agent->email, 'password' => 'password'])->assertRedirect('/');
        $this->assertAuthenticatedAs($agent);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_a_wrong_password_and_an_unknown_email_give_the_same_error(): void
    {
        $agent = User::factory()->create();

        foreach ([$agent->email, 'nobody@example.com'] as $email) {
            $this->post('/login', ['email' => $email, 'password' => 'wrong'])
                ->assertSessionHasErrors(['email' => 'Wrong email or password.']);
        }

        $this->assertGuest();
    }

    public function test_repeated_attempts_on_one_account_are_blocked(): void
    {
        $agent = User::factory()->create();

        for ($attempt = 1; $attempt <= 5; $attempt++) {
            $this->post('/login', ['email' => $agent->email, 'password' => 'wrong'])->assertRedirect();
        }

        $this->post('/login', ['email' => $agent->email, 'password' => 'password'])->assertTooManyRequests();
        $this->assertGuest();
    }
}
