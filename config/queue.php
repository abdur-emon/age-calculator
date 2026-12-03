<?php

// Only the settings that differ from Laravel's defaults
// (vendor/laravel/framework/config/queue.php fills in the rest).
return [

    // Fixed here rather than read from .env: there is no database, so Laravel's stock
    // QUEUE_CONNECTION=database could never work. The app dispatches no jobs.
    'default' => 'sync',

];
