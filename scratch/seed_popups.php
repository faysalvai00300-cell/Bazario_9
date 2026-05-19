<?php

// Bootstrap Laravel
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Setting;
use App\Models\Popup;
use Illuminate\Support\Facades\Storage;

// Fetch legacy settings
$setting = Setting::first();

// Check if legacy settings has a popup configured
$legacyImage = $setting->popup_image ?? null;
$legacyLink = $setting->popup_link ?? '/products/polo-t-shirt-zdAlT';
$legacyActive = $setting->is_popup_active ?? true;

// If we have a legacy image, use it! If not, see if we can find any image in storage or use a default one.
if (empty($legacyImage)) {
    // Look for any image in public/popups
    $files = Storage::disk('public')->files('popups');
    if (!empty($files)) {
        $legacyImage = $files[0];
    } else {
        // Fallback placeholder
        $legacyImage = 'popups/default.png';
    }
}

// Create a new Popup entry
$popup = Popup::create([
    'name' => 'Eid Campaign Welcome Sale',
    'popup_image' => $legacyImage,
    'popup_link' => $legacyLink,
    'page_target' => 'all', // Show on all pages
    'is_active' => $legacyActive,
]);

echo "SUCCESS: Successfully seeded a premium welcome popup [ID: {$popup->id}, Name: '{$popup->name}'] into the database!\n";
