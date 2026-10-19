<?php

return [
    // token length
    "token_length" => 32,
    // options for expiry length
    "expirty_options" => [
        1 => "1 hour",
        24 => "1 day",
        168 => "1 week",
    ],

    "default_expiry" => 24,

    "password_min_length" => 8,
];
