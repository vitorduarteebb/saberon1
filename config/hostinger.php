<?php
// Configuração específica para Hostinger
// Arquivo: config/hostinger.php

return [
    'mysql' => [
        'host' => 'localhost',
        'port' => 3306,
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
    ],
    
    'storage' => [
        'public_path' => public_path('storage'),
        'symlink' => true,
    ],
    
    'cache' => [
        'driver' => 'file',
        'path' => storage_path('framework/cache'),
    ],
    
    'session' => [
        'driver' => 'file',
        'lifetime' => 120,
        'path' => storage_path('framework/sessions'),
    ],
    
    'mail' => [
        'driver' => 'smtp',
        'host' => 'smtp.hostinger.com',
        'port' => 587,
        'encryption' => 'tls',
    ],
];
