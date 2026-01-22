<?php

require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Location;

echo "=== DEBUG DATA LOKASI ===\n";

$location = Location::first();

if ($location) {
    echo "ID: " . $location->id . "\n";
    echo "Name: " . ($location->name ?? 'NULL') . "\n";
    echo "Latitude: " . ($location->latitude ?? 'NULL') . "\n";
    echo "Longitude: " . ($location->longitude ?? 'NULL') . "\n";
    echo "Radius: " . ($location->radius ?? 'NULL') . " km\n";
    echo "Created: " . $location->created_at . "\n";
    echo "Updated: " . $location->updated_at . "\n";
} else {
    echo "Tidak ada data lokasi ditemukan!\n";
}

echo "\n=== SEMUA DATA LOKASI ===\n";
$locations = Location::all();
foreach ($locations as $loc) {
    echo "ID {$loc->id}: {$loc->name} | Lat: {$loc->latitude} | Lng: {$loc->longitude} | Radius: {$loc->radius}\n";
}