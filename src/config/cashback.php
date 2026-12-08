<?php

return [
    'cashback-server' => [
       'url' => env('RESOURCES_CASHBACK_EXTERNAL_HOST', 'https://admin.dots.live/'),
       'token' => env('INTERNAL_GATEWAY_TOKEN'),
       /*
        * Seconds to wait for the cashback service. Calls run inside user requests and order jobs, so a hung
        * connection must not hold them until the Lambda limit. Empty or 0 falls back to the SDK defaults (2 s / 5 s).
        */
       'connect_timeout_seconds' => env('RESOURCES_CASHBACK_CONNECT_TIMEOUT_SECONDS', 2),
       'timeout_seconds' => env('RESOURCES_CASHBACK_TIMEOUT_SECONDS', 5),
    ]
];
