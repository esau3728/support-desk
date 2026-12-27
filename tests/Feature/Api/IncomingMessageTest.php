<?php

namespace Tests\Feature\Api;

use App\Enums\TicketChannel;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class IncomingMessageTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'test-secret';

    private const MESSAGE = [
        'external_id' => 'msg-1',
        'customer_name' => 'Demo Customer',
        'subject' => 'Help',
        'body' => 'Something broke.',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        config(['support.webhook.secret' => self::SECRET]);
    }

    public function test_a_signed_message_creates_one_ticket_even_when_sent_twice(): void
    {
        $this->send(self::MESSAGE)->assertCreated();
        $this->send(self::MESSAGE)->assertOk();

        $this->assertSame(TicketChannel::Webhook, Ticket::sole()->channel);
    }

    public function test_a_message_signed_with_another_secret_is_rejected(): void
    {
        $this->send(self::MESSAGE, secret: 'wrong')->assertUnauthorized();
        $this->assertDatabaseEmpty('tickets');
    }

    public function test_a_changed_message_is_rejected(): void
    {
        $this->send(self::MESSAGE, signedBody: json_encode(['subject' => 'Original']))->assertUnauthorized();
    }

    public function test_an_old_message_is_rejected(): void
    {
        $this->send(self::MESSAGE, timestamp: now()->subMinutes(6)->getTimestamp())->assertUnauthorized();
    }

    public function test_an_unsigned_message_is_rejected(): void
    {
        $this->postJson('/api/webhooks/messages', self::MESSAGE)->assertUnauthorized();
    }

    public function test_everything_is_rejected_while_no_secret_is_set(): void
    {
        config(['support.webhook.secret' => null]);

        $this->send(self::MESSAGE, secret: '')->assertUnauthorized();
    }

    public function test_an_external_id_is_required(): void
    {
        $this->send(['external_id' => null] + self::MESSAGE)->assertJsonValidationErrors('external_id');
    }

    /** @param array<string, mixed> $message */
    private function send(
        array $message,
        string $secret = self::SECRET,
        ?int $timestamp = null,
        ?string $signedBody = null,
    ): TestResponse {
        $timestamp ??= now()->getTimestamp();
        $signedBody ??= json_encode($message);

        return $this->postJson('/api/webhooks/messages', $message, [
            'X-Webhook-Timestamp' => (string) $timestamp,
            'X-Webhook-Signature' => 'sha256='.hash_hmac('sha256', "{$timestamp}.{$signedBody}", $secret),
        ]);
    }
}
