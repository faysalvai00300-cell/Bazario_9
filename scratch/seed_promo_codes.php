<?php

use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Clear existing promo codes to avoid duplicate keys on UNIQUE code
DB::table('promo_codes')->truncate();

$promoCodes = [
    [
        'code' => 'WELCOME10',
        'type' => 'percentage',
        'value' => 10.00,
        'min_order' => 500.00,
        'max_discount' => 150.00,
        'usage_limit' => 500,
        'usage_count' => 12,
        'expires_at' => now()->addDays(90)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'code' => 'EID50',
        'type' => 'percentage',
        'value' => 15.00,
        'min_order' => 1000.00,
        'max_discount' => 500.00,
        'usage_limit' => 200,
        'usage_count' => 84,
        'expires_at' => now()->addDays(30)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'code' => 'BAZARIO200',
        'type' => 'fixed',
        'value' => 200.00,
        'min_order' => 1500.00,
        'max_discount' => null,
        'usage_limit' => 100,
        'usage_count' => 43,
        'expires_at' => now()->addDays(45)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'code' => 'SUPERDEAL',
        'type' => 'percentage',
        'value' => 25.00,
        'min_order' => 2000.00,
        'max_discount' => 1000.00,
        'usage_limit' => 50,
        'usage_count' => 15,
        'expires_at' => now()->addDays(15)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'code' => 'FREESHIP',
        'type' => 'fixed',
        'value' => 60.00,
        'min_order' => 300.00,
        'max_discount' => null,
        'usage_limit' => null,
        'usage_count' => 128,
        'expires_at' => now()->addDays(120)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ],
    [
        'code' => 'EXPIRED30',
        'type' => 'percentage',
        'value' => 30.00,
        'min_order' => 100.00,
        'max_discount' => 100.00,
        'usage_limit' => 10,
        'usage_count' => 10,
        'expires_at' => now()->subDays(5)->toDateString(),
        'is_active' => true,
        'created_at' => now(),
        'updated_at' => now(),
    ]
];

DB::table('promo_codes')->insert($promoCodes);

echo "SUCCESS: Seeded " . count($promoCodes) . " premium promo codes successfully!\n";
