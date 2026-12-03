<?php

// Only the settings that differ from Laravel's defaults
// (vendor/laravel/framework/config/cache.php fills in the rest).
return [

    // Fixed here rather than read from .env: there is no database, so a host-generated
    // .env with Laravel's stock CACHE_STORE=database would break `php artisan optimize:clear`.
    'default' => 'file',

    // Never unserialize objects from the cache (hardening against gadget chains).
    'serializable_classes' => false,

];
