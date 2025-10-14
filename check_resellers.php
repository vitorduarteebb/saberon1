<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Resellers count: " . DB::table('resellers')->count() . PHP_EOL;
echo "Resellers in database:" . PHP_EOL;

DB::table('resellers')->get()->each(function($reseller) {
    echo "ID: {$reseller->id} | Name: {$reseller->name} | Cota: {$reseller->cota_maxima}" . PHP_EOL;
});
