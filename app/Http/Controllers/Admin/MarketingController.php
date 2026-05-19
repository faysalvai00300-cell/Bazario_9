<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FacebookAdsService;
use App\Services\GoogleAdsService;
use App\Services\TikTokAdsService;
use Illuminate\Http\Request;

class MarketingController extends Controller
{
    public function adsAnalytics(
        Request $request, 
        FacebookAdsService $fbService, 
        GoogleAdsService $googleService, 
        TikTokAdsService $tiktokService
    ) {
        $days = $request->get('days', '7');
        
        $fbAdsData = null;
        $fbDailyData = [];
        if ($fbService->isConfigured()) {
            $fbAdsData = $fbService->getInsights($days);
            $fbDailyData = $fbService->getDailyInsights($days);
        }

        $googleAdsData = null;
        $googleDailyData = [];
        if ($googleService->isConfigured()) {
            $googleAdsData = $googleService->getInsights($days);
            $googleDailyData = $googleService->getDailyInsights($days);
        }

        $tiktokAdsData = null;
        $tiktokDailyData = [];
        if ($tiktokService->isConfigured()) {
            $tiktokAdsData = $tiktokService->getInsights($days);
            $tiktokDailyData = $tiktokService->getDailyInsights($days);
        }

        return view('admin.marketing.ads-analytics', compact(
            'fbAdsData', 'fbDailyData',
            'googleAdsData', 'googleDailyData',
            'tiktokAdsData', 'tiktokDailyData',
            'days'
        ));
    }
}
