<?php

namespace Tests\Feature\Console;

use App\Models\Ticket;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\PersonalAccessToken;
use Tests\TestCase;

class CommandsTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD_PROMPT = 'Password (at least 12 characters)';

    public function test_support_agent_creates_an_agent_with_a_hashed_password(): void
    {
        $this->artisan('support:agent', ['name' => 'Sam', 'email' => 'sam@example.com'])
            ->expectsQuestion(self::PASSWORD_PROMPT, 'a-long-password')
            ->assertSuccessful();

        $this->assertTrue(Hash::check('a-long-password', User::sole()->password));
    }

    public function test_support_agent_rejects_a_short_password(): void
    {
        $this->artisan('support:agent', ['name' => 'Sam', 'email' => 'sam@example.com'])
            ->expectsQuestion(self::PASSWORD_PROMPT, 'short')
            ->assertFailed();

        $this->assertDatabaseEmpty('users');
    }

    public function test_support_token_creates_a_read_only_token_that_expires(): void
    {
        $user = User::factory()->create();

        $this->artisan('support:token', ['email' => $user->email])->assertSuccessful();

        $token = PersonalAccessToken::sole();
        $this->assertSame(['tickets:read'], $token->abilities);
        $this->assertTrue($token->expires_at->isFuture());
    }

    public function test_the_demo_data_can_be_added_twice_without_duplicates(): void
    {
        $this->seed();
        $tickets = Ticket::count();
        $this->seed();

        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('tickets', $tickets);
        $this->assertDatabaseCount('replies', 2);
    }

    public function test_the_demo_login_is_never_created_in_production(): void
    {
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('db:seed', ['--class' => DatabaseSeeder::class, '--force' => true])->assertSuccessful();

        $this->assertDatabaseEmpty('users');
    }
}
