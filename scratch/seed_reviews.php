<?php

use Illuminate\Support\Facades\DB;

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Clear existing reviews
DB::table('reviews')->truncate();

$reviews = [
    [
        'reviewer_name' => 'Faysal Ahmed',
        'title' => 'অসাধারণ প্রোডাক্ট ও ফাস্ট ডেলিভারি!',
        'body' => 'আমি বাজারিও থেকে একটি প্রিমিয়াম ওয়ালেট অর্ডার করেছিলাম। প্রোডাক্টের চামড়ার মান খুবই চমৎকার এবং মাত্র ২ দিনেই ডেলিভারি পেয়েছি। ধন্যবাদ বাজারিও!',
        'rating' => 5,
        'is_approved' => true,
        'created_at' => now()->subHours(2),
        'updated_at' => now()->subHours(2),
    ],
    [
        'reviewer_name' => 'Dr. Ahmed Rahman',
        'title' => 'Highly Recommend for Everyone',
        'body' => 'Great product quality and excellent customer service. The packaging was extremely professional and the delivery agent was very polite. Will order again soon.',
        'rating' => 5,
        'is_approved' => true,
        'created_at' => now()->subDays(1),
        'updated_at' => now()->subDays(1),
    ],
    [
        'reviewer_name' => 'Tasnim Sultana',
        'title' => 'অনেক ভালো প্রোডাক্ট',
        'body' => 'যেমনটা ছবিতে দেখেছি ঠিক তেমনটাই পেয়েছি। প্রোডাক্টের কালার এবং কোয়ালিটি খুবই দারুণ। আমি খুবই সন্তুষ্ট।',
        'rating' => 4,
        'is_approved' => true,
        'created_at' => now()->subDays(3),
        'updated_at' => now()->subDays(3),
    ],
    [
        'reviewer_name' => 'Mohammad Karim',
        'title' => 'Average Quality, Decent Packaging',
        'body' => 'The delivery took 4 days which is a bit slow. Product is decent for the price, but could have been better packaged.',
        'rating' => 3,
        'is_approved' => true,
        'created_at' => now()->subDays(5),
        'updated_at' => now()->subDays(5),
    ],
    [
        'reviewer_name' => 'Nusrat Jahan',
        'title' => 'মাস্টারপিস কোয়ালিটি!',
        'body' => 'আমার দেখা অন্যতম সেরা অনলাইন শপিং এক্সপেরিয়েন্স। প্রতিটি প্রোডাক্টের ফিনিশিং একদম নিখুঁত এবং প্রিমিয়াম!',
        'rating' => 5,
        'is_approved' => true,
        'created_at' => now()->subDays(7),
        'updated_at' => now()->subDays(7),
    ]
];

DB::table('reviews')->insert($reviews);

echo "SUCCESS: Seeded " . count($reviews) . " premium product reviews successfully!\n";
