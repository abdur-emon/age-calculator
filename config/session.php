<?php

// Only the settings that differ from Laravel's defaults
// (vendor/laravel/framework/config/session.php fills in the rest).
return [

    // Fixed here rather than read from .env: the app keeps no server-side state and has
    // no database, so a host-generated .env with Laravel's stock SESSION_DRIVER=database
    // would make every page fail. "array" keeps the session in memory for one request.
    'driver' => 'array',

];
