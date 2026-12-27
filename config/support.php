<?php

return [

    /*
    | The secret shared with whoever sends messages to /api/webhooks/messages.
    | The webhook rejects every request while this is empty.
    |
    | Tolerance is how old, in seconds, a signed request may be.
    */

    'webhook' => [
        'secret' => env('SUPPORT_WEBHOOK_SECRET'),
        'tolerance' => 300,
    ],

];
