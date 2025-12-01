<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Filesystem Disk
    |--------------------------------------------------------------------------
    |
    | Selecciona cuál disco usar por defecto.
    |
    */

    'default' => env('FILESYSTEM_DISK', 'public'),

    /*
    |--------------------------------------------------------------------------
    | Filesystem Disks
    |--------------------------------------------------------------------------
    |
    | Se configuran los discos de almacenamiento disponibles.
    |
    */

    'disks' => [

        // 📁 Local interno (no accesible públicamente)
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app'),
            'throw' => false,
        ],

        // 🌐 Público (storage/app/public → public/storage)
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage',
            'visibility' => 'public',
            'throw' => false,
        ],

        // ☁️ Clever Cloud — Publicaciones
        'ccs_publicaciones' => [
            'driver' => 's3',
            'key' => env('CELLAR_ADDON_KEY_ID'),
            'secret' => env('CELLAR_ADDON_KEY_SECRET'),
            'region' => 'eu-west-3',
            'bucket' => env('CELLAR_ADDON_BUCKET'),
            'endpoint' => 'https://cellar-c2.services.clever-cloud.com',
            'root' => 'publicaciones',
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => false,
        ],

        // ☁️ Clever Cloud — Archivos de chat
        'ccs_chats' => [
            'driver' => 's3',
            'key' => env('CELLAR_ADDON_KEY_ID'),
            'secret' => env('CELLAR_ADDON_KEY_SECRET'),
            'region' => 'eu-west-3',
            'bucket' => env('CELLAR_ADDON_BUCKET'),
            'endpoint' => 'https://cellar-c2.services.clever-cloud.com',
            'root' => 'chat_files',
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => false,
        ],

        // ☁️ Clever Cloud — Uso genérico
        'ccs' => [
            'driver' => 's3',
            'key' => env('CELLAR_ADDON_KEY_ID'),
            'secret' => env('CELLAR_ADDON_KEY_SECRET'),
            'region' => 'eu-west-3',
            'bucket' => env('CELLAR_ADDON_BUCKET'),
            'endpoint' => 'https://cellar-c2.services.clever-cloud.com',
            'use_path_style_endpoint' => true,
            'visibility' => 'public',
            'throw' => false,
            'options' => [
                'ACL' => 'public-read',
                'CacheControl' => 'max-age=31536000, public',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Symbolic Links
    |--------------------------------------------------------------------------
    |
    | Enlaces simbólicos para exponer storage/app/public en /public/storage
    |
    */

    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
