<?php

namespace Database\Seeders;

use App\Models\Reply;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Made-up demo tickets: subject, customer, channel, priority, status, hours old, message. */
    private const TICKETS = [
        ['Wrong delivery address', 'Olivia Brooks', 'telegram', 'normal', 'resolved', 290, 'I moved last month. Please change the address on order 988.'],
        ['Invoice shows the wrong tax', 'Kofi Mensah', 'email', 'normal', 'resolved', 284, 'The tax on invoice 301 is 20%, but it should be 16%.'],
        ['Test message from our system', 'Build server', 'webhook', 'low', 'resolved', 218, 'This is a test of the integration.'],
        ['Discount code does not work', 'Sofia Rossi', 'email', 'normal', 'resolved', 213, 'The code WELCOME10 says it has expired.'],
        ['App closes when I add a photo', 'Daniel Kim', 'telegram', 'high', 'resolved', 208, 'It happens every time, on Android 16.'],
        ['Update our company details', 'Nadia Petrova', 'email', 'low', 'resolved', 168, 'We have a new phone number for our account.'],
        ['Orders missing from the feed', 'Liam Walsh', 'api', 'high', 'resolved', 163, 'The order feed skipped three orders yesterday.'],
        ['Refund for a cancelled order', 'Lucas Moreau', 'email', 'normal', 'resolved', 146, 'I cancelled order 1042 last week. When does the refund arrive?'],
        ['Cannot reset my password', 'Priya Nair', 'telegram', 'high', 'resolved', 121, 'The reset email never arrives. I checked the spam folder too.'],
        ['Change the name on our invoices', 'Hanna Lindqvist', 'email', 'low', 'resolved', 98, 'Our company has a new name. Can you update it on future invoices?'],
        ['Charged twice this month', 'Mei Tanaka', 'email', 'normal', 'waiting', 52, 'My card shows two payments for the same invoice.'],
        ['Export stops at 1,000 rows', 'Tomás Rivera', 'api', 'normal', 'open', 30, 'The CSV export always ends after 1,000 rows. We have about 4,000 orders.'],
        ['How do I read the API docs?', 'Jonas Weber', 'telegram', 'low', 'waiting', 21, 'I found the endpoint list, but I am not sure how to create a token.'],
        ['Add a second user to our account', 'Fatima Zahra', 'email', 'normal', 'open', 7, 'My colleague needs access as well. Is that possible on our plan?'],
        ['Webhook not arriving', 'Amara Diallo', 'webhook', 'high', 'open', 3, "Hi,\n\nSince this morning our endpoint gets no order webhooks. Nothing changed on our side.\n\nCan you check?"],
    ];

    /** Running it again does not create duplicates. */
    public function run(): void
    {
        // The demo password is public, so it must never exist on a live server.
        if (app()->isProduction()) {
            $this->command->warn('Skipped: demo data is not for production. Use support:agent instead.');

            return;
        }

        $agent = User::firstOrCreate(
            ['email' => 'agent@example.com'],
            ['name' => 'Demo Agent', 'password' => 'password'],
        );

        foreach (self::TICKETS as [$subject, $customer, $channel, $priority, $status, $hoursOld, $body]) {
            // Unguarded, because created_at cannot normally be set from input.
            Ticket::unguarded(fn () => Ticket::firstOrCreate(['subject' => $subject], [
                'customer_name' => $customer,
                'customer_email' => 'customer@example.com',
                'body' => $body,
                'channel' => $channel,
                'priority' => $priority,
                'status' => $status,
                'created_at' => now()->subHours($hoursOld),
            ]));
        }

        $this->addReplies(Ticket::where('subject', 'Webhook not arriving')->sole(), $agent);
    }

    private function addReplies(Ticket $ticket, User $agent): void
    {
        if ($ticket->replies()->exists()) {
            return;
        }

        Reply::unguarded(fn () => $ticket->replies()->createMany([
            [
                'user_id' => $agent->id,
                'body' => 'Deliveries to this customer fail with a certificate error.',
                'is_internal' => true,
                'created_at' => now()->subHours(2),
            ],
            [
                'user_id' => $agent->id,
                'body' => 'Thanks for reporting this. The certificate on your endpoint expired last night. Can you renew it?',
                'created_at' => now()->subHour(),
            ],
        ]));
    }
}
