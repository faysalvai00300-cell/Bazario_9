<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function show($slug)
    {
        $landingPage = LandingPage::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Increment view count
        $landingPage->increment('view_count');

        return view('landing-page', compact('landingPage'));
    }
}
