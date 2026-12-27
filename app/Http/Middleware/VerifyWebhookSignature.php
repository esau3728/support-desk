<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Checks that a webhook was sent by someone who knows the secret, was not changed
 * on the way, and is recent. The secret itself is never sent.
 *
 * X-Webhook-Timestamp: Unix time in seconds
 * X-Webhook-Signature: sha256=HMAC-SHA256("{timestamp}.{raw body}", secret)
 */
class VerifyWebhookSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        $secret = (string) config('support.webhook.secret');
        $timestamp = (string) $request->header('X-Webhook-Timestamp');
        $signature = (string) $request->header('X-Webhook-Signature');

        // Without this check, an unset secret would accept anything signed with an empty key.
        abort_if($secret === '', 401, 'Invalid signature.');
        abort_unless($this->isRecent($timestamp), 401, 'Invalid signature.');

        $expected = 'sha256='.hash_hmac('sha256', $timestamp.'.'.$request->getContent(), $secret);

        // hash_equals takes the same time wherever the strings differ, so it leaks no hints.
        abort_unless(hash_equals($expected, $signature), 401, 'Invalid signature.');

        return $next($request);
    }

    private function isRecent(string $timestamp): bool
    {
        return ctype_digit($timestamp)
            && abs(now()->getTimestamp() - (int) $timestamp) <= config('support.webhook.tolerance');
    }
}
