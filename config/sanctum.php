<?php

return [

    /*
    | This API accepts tokens only. With the default guard ("web"), a logged-in
    | browser session would also be accepted and would skip the token abilities.
    */

    'guard' => [],

    'stateful' => [],

    /*
    | Every token gets its own expiry date in the support:token command.
    */

    'expiration' => null,

];
