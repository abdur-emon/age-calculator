<?php

// Only the settings that differ from Laravel's defaults
// (vendor/laravel/framework/config/filesystems.php fills in the rest).
return [

    'disks' => [

        // Same as the default "local" disk, but without the signed
        // GET/PUT /storage/{path} routes ('serve' => true), which this app never uses.
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => false,
            'throw' => false,
            'report' => false,
        ],

    ],

];
