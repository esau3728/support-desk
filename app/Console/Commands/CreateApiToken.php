<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('support:token
    {email : The agent the token belongs to}
    {--write : Also allow creating tickets}
    {--days=90 : Days until the token expires}')]
#[Description('Create an API token for an agent')]
class CreateApiToken extends Command
{
    public function handle(): int
    {
        $user = User::firstWhere('email', $this->argument('email'));
        $days = (int) $this->option('days');

        if (! $user) {
            $this->error('No agent has that email.');

            return self::FAILURE;
        }

        if ($days < 1) {
            $this->error('--days must be 1 or more.');

            return self::FAILURE;
        }

        $token = $user->createToken(
            name: 'cli',
            abilities: $this->option('write') ? ['tickets:read', 'tickets:write'] : ['tickets:read'],
            expiresAt: now()->addDays($days),
        );

        $this->info("Token (valid for {$days} days). Copy it now, only a hash is stored:");
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
