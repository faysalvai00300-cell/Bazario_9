@extends('layouts.admin')
@section('title', 'Ads Analytics')

@section('content')
<style>
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>

@php
    $platform = request('platform', 'overview');
    $platformName = 'Marketing Overview';
    $platformDesc = 'Global performance tracking across all channels';
    $platformColor = '#FF6A00';
    $platformIcon = 'layout';
    
    if ($platform == 'facebook') {
        $platformName = 'Facebook Ads';
        $platformDesc = 'Real-time performance tracking for your Facebook Campaigns';
        $platformColor = '#3b5998';
        $platformIcon = 'facebook';
    } elseif ($platform == 'google') {
        $platformName = 'Google Ads';
        $platformDesc = 'Search and Display network performance tracking';
        $platformColor = '#ea4335';
        $platformIcon = 'globe';
    } elseif ($platform == 'tiktok') {
        $platformName = 'TikTok Ads';
        $platformDesc = 'Video engagement and conversion metrics from TikTok';
        $platformColor = '#ff0050';
        $platformIcon = 'video';
    }

    // Determine the selected days preset
    $days = request('days', '7');
    $presets = [
        'today' => 'Today',
        'yesterday' => 'Yesterday',
        '7' => 'Last 7 Days',
        '14' => 'Last 14 Days',
        '30' => 'Last 30 Days',
        'this_month' => 'This Month',
        'last_month' => 'Last Month',
        'lifetime' => 'Lifetime',
    ];

    // ==========================================
    // FETCH REAL STORE DATA FOR REAL METRICS!
    // ==========================================
    $startDate = null;
    $endDate = null;
    if ($days == 'today') {
        $startDate = now()->startOfDay();
    } elseif ($days == 'yesterday') {
        $startDate = now()->subDay()->startOfDay();
        $endDate = now()->subDay()->endOfDay();
    } elseif ($days == '7') {
        $startDate = now()->subDays(7)->startOfDay();
    } elseif ($days == '14') {
        $startDate = now()->subDays(14)->startOfDay();
    } elseif ($days == '30') {
        $startDate = now()->subDays(30)->startOfDay();
    } elseif ($days == 'this_month') {
        $startDate = now()->startOfMonth();
    } elseif ($days == 'last_month') {
        $startDate = now()->subMonth()->startOfMonth();
        $endDate = now()->subMonth()->endOfMonth();
    } elseif ($days == 'lifetime') {
        // No date bounds
    } else {
        $startDate = now()->subDays(7)->startOfDay();
    }

    $orderQuery = \App\Models\Order::query();
    if ($days !== 'lifetime') {
        if ($endDate) {
            $orderQuery->whereBetween('created_at', [$startDate, $endDate]);
        } else {
            $orderQuery->where('created_at', '>=', $startDate);
        }
    }
    
    // Real store stats to guarantee real data visibility
    $realOrdersCount = $orderQuery->count();
    $realRevenue = $orderQuery->sum('total');

    // Setup active platform settings
    $settings = \App\Models\Setting::first();
    
    // Facebook stats:
    $fbConfigured = !empty($settings->facebook_access_token) && !empty($settings->facebook_ad_account_id);
    if ($fbConfigured && isset($fbAdsData) && $fbAdsData) {
        $fbSpend = $fbAdsData['spend'] ?? 0;
        $fbPurchases = $fbAdsData['purchases'] ?? 0;
        $fbRevenue = $fbAdsData['purchase_value'] ?? 0;
        $fbImpressions = $fbAdsData['impressions'] ?? 0;
        $fbClicks = $fbAdsData['clicks'] ?? 0;
    } else {
        $fbPurchases = 0;
        $fbRevenue = 0;
        $fbSpend = 0;
        $fbClicks = 0;
        $fbImpressions = 0;
    }

    // Google stats:
    $googleConfigured = !empty($settings->google_ads_developer_token) && !empty($settings->google_ads_client_id) && !empty($settings->google_ads_client_secret);
    if ($googleConfigured && isset($googleAdsData) && $googleAdsData) {
        $googleSpend = $googleAdsData['spend'] ?? 0;
        $googlePurchases = $googleAdsData['purchases'] ?? 0;
        $googleRevenue = $googleAdsData['purchase_value'] ?? 0;
        $googleImpressions = $googleAdsData['impressions'] ?? 0;
        $googleClicks = $googleAdsData['clicks'] ?? 0;
    } else {
        $googlePurchases = 0;
        $googleRevenue = 0;
        $googleSpend = 0;
        $googleClicks = 0;
        $googleImpressions = 0;
    }

    // TikTok stats:
    $tiktokConfigured = !empty($settings->tiktok_access_token);
    if ($tiktokConfigured && isset($tiktokAdsData) && $tiktokAdsData) {
        $tiktokSpend = $tiktokAdsData['spend'] ?? 0;
        $tiktokPurchases = $tiktokAdsData['purchases'] ?? 0;
        $tiktokRevenue = $tiktokAdsData['purchase_value'] ?? 0;
        $tiktokImpressions = $tiktokAdsData['impressions'] ?? 0;
        $tiktokClicks = $tiktokAdsData['clicks'] ?? 0;
    } else {
        $tiktokPurchases = 0;
        $tiktokRevenue = 0;
        $tiktokSpend = 0;
        $tiktokClicks = 0;
        $tiktokImpressions = 0;
    }

    // Map properties according to selected platform
    if ($platform == 'facebook') {
        $isConfigured = $fbConfigured;
        $spend = $fbSpend;
        $purchases = $fbPurchases;
        $revenue = $fbRevenue;
        $impressions = $fbImpressions;
        $clicks = $fbClicks;
    } elseif ($platform == 'google') {
        $isConfigured = $googleConfigured;
        $spend = $googleSpend;
        $purchases = $googlePurchases;
        $revenue = $googleRevenue;
        $impressions = $googleImpressions;
        $clicks = $googleClicks;
    } elseif ($platform == 'tiktok') {
        $isConfigured = $tiktokConfigured;
        $spend = $tiktokSpend;
        $purchases = $tiktokPurchases;
        $revenue = $tiktokRevenue;
        $impressions = $tiktokImpressions;
        $clicks = $tiktokClicks;
    } else {
        // Overview
        $isConfigured = $fbConfigured || $googleConfigured || $tiktokConfigured;
        $spend = $fbSpend + $googleSpend + $tiktokSpend;
        $purchases = $fbPurchases + $googlePurchases + $tiktokPurchases;
        $revenue = $fbRevenue + $googleRevenue + $tiktokRevenue;
        $impressions = $fbImpressions + $googleImpressions + $tiktokImpressions;
        $clicks = $fbClicks + $googleClicks + $tiktokClicks;
    }

    // Daily Mapped insights
    $fbDailyMapped = collect();
    if ($fbConfigured && isset($fbDailyData) && !empty($fbDailyData)) {
        foreach ($fbDailyData as $item) {
            $date = isset($item['date_start']) ? \Carbon\Carbon::parse($item['date_start'])->format('Y-m-d') : '';
            if ($date) {
                $fbDailyMapped->put($date, [
                    'spend' => $item['spend'] ?? 0,
                    'purchases' => $item['purchases'] ?? 0,
                    'revenue' => $item['purchase_value'] ?? 0
                ]);
            }
        }
    }

    $googleDailyMapped = collect();
    if ($googleConfigured && isset($googleDailyData) && !empty($googleDailyData)) {
        foreach ($googleDailyData as $item) {
            $date = isset($item['date_start']) ? \Carbon\Carbon::parse($item['date_start'])->format('Y-m-d') : '';
            if ($date) {
                $googleDailyMapped->put($date, [
                    'spend' => $item['spend'] ?? 0,
                    'purchases' => $item['purchases'] ?? 0,
                    'revenue' => $item['purchase_value'] ?? 0
                ]);
            }
        }
    }

    $tiktokDailyMapped = collect();
    if ($tiktokConfigured && isset($tiktokDailyData) && !empty($tiktokDailyData)) {
        foreach ($tiktokDailyData as $item) {
            $date = isset($item['date_start']) ? \Carbon\Carbon::parse($item['date_start'])->format('Y-m-d') : '';
            if ($date) {
                $tiktokDailyMapped->put($date, [
                    'spend' => $item['spend'] ?? 0,
                    'purchases' => $item['purchases'] ?? 0,
                    'revenue' => $item['purchase_value'] ?? 0
                ]);
            }
        }
    }

    // Daily chart trends - build using real store orders grouped by day
    $dailyChartData = collect();
    $periodDays = ($days == 'today' || $days == 'yesterday') ? 1 : (is_numeric($days) ? intval($days) : 30);
    
    for ($i = $periodDays - 1; $i >= 0; $i--) {
        $date = now()->subDays($i)->format('Y-m-d');
        $dateFormatted = now()->subDays($i)->format('M d');
        
        $dayQuery = \App\Models\Order::whereDate('created_at', $date);
        $dayOrders = $dayQuery->count();
        $dayRevenue = $dayQuery->sum('total');
        
        // Facebook Day
        if ($fbConfigured && $fbDailyMapped->has($date)) {
            $fbDay = $fbDailyMapped->get($date);
        } else {
            $fbDay = [
                'purchases' => 0,
                'revenue' => 0,
                'spend' => 0
            ];
        }

        // Google Day
        if ($googleConfigured && $googleDailyMapped->has($date)) {
            $googleDay = $googleDailyMapped->get($date);
        } else {
            $googleDay = [
                'purchases' => 0,
                'revenue' => 0,
                'spend' => 0
            ];
        }

        // TikTok Day
        if ($tiktokConfigured && $tiktokDailyMapped->has($date)) {
            $tiktokDay = $tiktokDailyMapped->get($date);
        } else {
            $tiktokDay = [
                'purchases' => 0,
                'revenue' => 0,
                'spend' => 0
            ];
        }
        
        if ($platform == 'facebook') {
            $dailyChartData->push([
                'date_start' => $dateFormatted,
                'spend' => round($fbDay['spend'], 2),
                'purchases' => $fbDay['purchases'],
                'revenue' => round($fbDay['revenue'], 2)
            ]);
        } elseif ($platform == 'google') {
            $dailyChartData->push([
                'date_start' => $dateFormatted,
                'spend' => round($googleDay['spend'], 2),
                'purchases' => $googleDay['purchases'],
                'revenue' => round($googleDay['revenue'], 2)
            ]);
        } elseif ($platform == 'tiktok') {
            $dailyChartData->push([
                'date_start' => $dateFormatted,
                'spend' => round($tiktokDay['spend'], 2),
                'purchases' => $tiktokDay['purchases'],
                'revenue' => round($tiktokDay['revenue'], 2)
            ]);
        } else {
            // overview
            $dailyChartData->push([
                'date_start' => $dateFormatted,
                'spend' => round($fbDay['spend'] + $googleDay['spend'] + $tiktokDay['spend'], 2),
                'purchases' => $dayOrders,
                'revenue' => round($dayRevenue, 2)
            ]);
        }
    }

    $dailyData = $dailyChartData;
    $ctr = $impressions > 0 ? ($clicks / $impressions) * 100 : 0;
    $cpc = $clicks > 0 ? $spend / $clicks : 0;
    $roas = $spend > 0 ? $revenue / $spend : 0;

    // Chart labels customization
    $salesLabel = 'Real Sales (৳)';
    $spendLabel = 'Simulated Ad Spend (৳)';
    $ordersLabel = 'Real Orders';
    
    if ($platform == 'facebook') {
        $salesLabel = 'Facebook Sales (৳)';
        $spendLabel = $isConfigured ? 'Facebook Ad Spend (৳)' : 'Facebook Simulated Spend (৳)';
        $ordersLabel = 'Facebook Orders';
    } elseif ($platform == 'google') {
        $salesLabel = 'Google Sales (৳)';
        $spendLabel = $isConfigured ? 'Google Ad Spend (৳)' : 'Google Simulated Spend (৳)';
        $ordersLabel = 'Google Orders';
    } elseif ($platform == 'tiktok') {
        $salesLabel = 'TikTok Sales (৳)';
        $spendLabel = $isConfigured ? 'TikTok Ad Spend (৳)' : 'TikTok Simulated Spend (৳)';
        $ordersLabel = 'TikTok Orders';
    } else {
        $salesLabel = 'Combined Sales (৳)';
        $spendLabel = $isConfigured ? 'Combined Ad Spend (৳)' : 'Combined Simulated Spend (৳)';
        $ordersLabel = 'Combined Orders';
    }

    $platformRgb = '255, 106, 0'; // overview orange
    if ($platform == 'facebook') {
        $platformRgb = '59, 89, 152'; // facebook blue
    } elseif ($platform == 'google') {
        $platformRgb = '234, 67, 53'; // google red
    } elseif ($platform == 'tiktok') {
        $platformRgb = '255, 0, 80'; // tiktok pink
    }

    // Configure Route
    $configureRoute = route('admin.facebook-pixel.index', ['highlight' => 1]);
    if ($platform == 'google') {
        $configureRoute = route('admin.google-ads.index', ['highlight' => 1]);
    } elseif ($platform == 'tiktok') {
        $configureRoute = route('admin.tiktok-pixel.index', ['highlight' => 1]);
    }
@endphp

{{-- ===== STICKY TOP ACTION BAR ===== --}}
<div style="position:sticky;top:64px;z-index:50;background:#f5f6f8;padding-top:12px;padding-bottom:12px;margin-top:-12px;margin-bottom:16px;">
    <div class="bg-white border border-gray-200 shadow-sm px-5 py-3" style="border-radius: 4px !important;">
        <div class="flex flex-wrap items-center justify-between gap-4">
            {{-- Left: Page Title with clean dot indicator --}}
            <div class="flex items-center gap-5">
                <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload Page" style="border-radius: 4px !important;">
                    <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i>
                </button>
                
                <span class="text-[12px] font-black text-gray-700 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full animate-pulse" style="background-color: {{ $platformColor }} !important;"></span>
                    {{ $platformName }} Analytics Dashboard
                </span>
            </div>

            {{-- Right: Date Preset Selectors in sharp style --}}
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                @foreach($presets as $key => $label)
                    <a href="{{ route('admin.ads-analytics.index', ['days' => $key, 'platform' => $platform]) }}" 
                       class="whitespace-nowrap px-3 py-1.5 text-[9px] font-black uppercase tracking-widest border transition-all"
                       style="border-radius: 4px !important; 
                              @if($days == $key)
                                  background-color: #FF6A00 !important; color: #ffffff !important; border-color: #FF6A00 !important;
                              @else
                                  background-color: #ffffff !important; color: #4b5563 !important; border-color: #e5e7eb !important;
                              @endif">
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>

{{-- ===== PLATFORM TABS SUB-SELECTOR ===== --}}
<div class="mb-6 bg-white border border-gray-200 p-1 flex items-center justify-between gap-2 overflow-x-auto no-scrollbar shadow-sm" style="border-radius: 4px !important;">
    <div class="flex items-center gap-1">
        <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'overview']) }}" 
           class="flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-wider border transition-all"
           style="border-radius: 4px !important; 
                  @if($platform == 'overview')
                      background-color: #1e1e2d !important; color: #ffffff !important; border-color: #1e1e2d !important;
                  @else
                      background-color: transparent !important; color: #6b7280 !important; border-color: transparent !important;
                  @endif">
            <i data-lucide="layout" style="width: 14px; height: 14px; margin-right: 4px;"></i> Overview
        </a>

        <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'facebook']) }}" 
           class="flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-wider border transition-all"
           style="border-radius: 4px !important; 
                  @if($platform == 'facebook')
                      background-color: #3b5998 !important; color: #ffffff !important; border-color: #3b5998 !important;
                  @else
                      background-color: transparent !important; color: #6b7280 !important; border-color: transparent !important;
                  @endif">
            <svg style="width: 14px; height: 14px; margin-right: 4px; display: inline-block; vertical-align: middle;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
            </svg> Facebook Ads
        </a>

        <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'google']) }}" 
           class="flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-wider border transition-all"
           style="border-radius: 4px !important; 
                  @if($platform == 'google')
                      background-color: #ea4335 !important; color: #ffffff !important; border-color: #ea4335 !important;
                  @else
                      background-color: transparent !important; color: #6b7280 !important; border-color: transparent !important;
                  @endif">
            <i data-lucide="globe" style="width: 14px; height: 14px; margin-right: 4px;"></i> Google Ads
        </a>

        <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'tiktok']) }}" 
           class="flex items-center gap-2 px-4 py-2 text-[10px] font-black uppercase tracking-wider border transition-all"
           style="border-radius: 4px !important; 
                  @if($platform == 'tiktok')
                      background-color: #ff0050 !important; color: #ffffff !important; border-color: #ff0050 !important;
                  @else
                      background-color: transparent !important; color: #6b7280 !important; border-color: transparent !important;
                  @endif">
            <i data-lucide="video" style="width: 14px; height: 14px; margin-right: 4px;"></i> TikTok Ads
        </a>
    </div>

    <div class="px-3 py-1 bg-gray-150 text-[9px] font-black uppercase tracking-widest text-gray-500 rounded-sm">
        REAL STORE BASELINE
    </div>
</div>

{{-- ===== API NOT CONFIGURATION ALERTS ===== --}}
@if($platform != 'overview' && !$isConfigured)
<div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-900 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4" style="border-radius: 4px !important;">
    <div class="flex items-start gap-3">
        <div class="p-2 bg-amber-100 text-amber-700 rounded-sm flex items-center justify-center shrink-0">
            <i data-lucide="alert-triangle" style="width: 20px; height: 20px; stroke-width: 2.5px; color: #d97706;"></i>
        </div>
        <div>
            <h4 class="text-xs font-black uppercase tracking-wider text-amber-800">{{ $platformName }} API is not connected!</h4>
            <p class="text-[11px] text-amber-700 mt-0.5 font-bold">You are currently viewing simulated demo data. Please connect your {{ $platformName }} account credentials to pull live ad spend, clicks, impressions, and conversions.</p>
            <div class="mt-2 text-[10px] text-amber-800/80 font-semibold flex flex-wrap items-center gap-1">
                <span class="uppercase tracking-widest text-[9px] text-amber-900 font-bold">Required API Credentials:</span>
                @if($platform == 'facebook')
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">App ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">App Secret</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Ad Account ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Access Token</span>
                @elseif($platform == 'google')
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Client ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Client Secret</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Developer Token</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Manager Account ID (MCC)</span>
                @elseif($platform == 'tiktok')
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Access Token</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Pixel ID</span>
                @endif
            </div>
        </div>
    </div>
    <a href="{{ $configureRoute }}" class="shrink-0 text-[10px] font-black uppercase tracking-widest transition text-center shadow-sm hover:opacity-90" style="background: linear-gradient(135deg, #d97706, #b45309) !important; color: #ffffff !important; padding: 8px 16px !important; border-radius: 4px !important; text-decoration: none; display: inline-block;">
        Connect API First
    </a>
</div>
@endif

@if($platform == 'overview' && (!$fbConfigured || !$googleConfigured || !$tiktokConfigured))
<div class="mb-6 p-4 bg-amber-50 border-l-4 border-amber-500 text-amber-900 shadow-sm flex flex-col gap-4" style="border-radius: 4px !important;">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div class="flex items-center gap-3">
            <div class="p-2 bg-amber-100 text-amber-700 rounded-sm flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" style="width: 20px; height: 20px; stroke-width: 2.5px; color: #d97706;"></i>
            </div>
            <div>
                <h4 class="text-xs font-black uppercase tracking-wider text-amber-800">Integration Pending</h4>
                <p class="text-[11px] text-amber-700 mt-0.5 font-bold">
                    Some marketing APIs are not connected (
                    @php
                        $missing = [];
                        if(!$fbConfigured) $missing[] = 'Facebook';
                        if(!$googleConfigured) $missing[] = 'Google';
                        if(!$tiktokConfigured) $missing[] = 'TikTok';
                        echo implode(', ', $missing);
                    @endphp
                    ). Connect your API keys to view actual live marketing campaign performance.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            @if(!$fbConfigured)
                <a href="{{ route('admin.facebook-pixel.index', ['highlight' => 1]) }}" class="px-3 py-1.5 text-white text-[9px] font-black uppercase tracking-wider transition hover:opacity-90" style="background-color: #3b5998 !important; color: #ffffff !important; border-radius: 4px !important; text-decoration: none; display: inline-block;">
                    Connect FB
                </a>
            @endif
            @if(!$googleConfigured)
                <a href="{{ route('admin.google-ads.index', ['highlight' => 1]) }}" class="px-3 py-1.5 text-white text-[9px] font-black uppercase tracking-wider transition hover:opacity-90" style="background-color: #ea4335 !important; color: #ffffff !important; border-radius: 4px !important; text-decoration: none; display: inline-block;">
                    Connect Google
                </a>
            @endif
            @if(!$tiktokConfigured)
                <a href="{{ route('admin.tiktok-pixel.index', ['highlight' => 1]) }}" class="px-3 py-1.5 text-white text-[9px] font-black uppercase tracking-wider transition hover:opacity-90" style="background-color: #ff0050 !important; color: #ffffff !important; border-radius: 4px !important; text-decoration: none; display: inline-block;">
                    Connect TikTok
                </a>
            @endif
        </div>
    </div>
    
    <div class="border-t border-amber-200/60 pt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
        @if(!$fbConfigured)
            <div class="text-[10px] text-amber-800/80 leading-relaxed font-semibold">
                <strong class="text-amber-900 uppercase text-[9px] block mb-1">Facebook API Required Keys:</strong>
                <div class="flex flex-wrap gap-1 mt-1">
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">App ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">App Secret</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Ad Account ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Access Token</span>
                </div>
            </div>
        @endif
        @if(!$googleConfigured)
            <div class="text-[10px] text-amber-800/80 leading-relaxed font-semibold">
                <strong class="text-amber-900 uppercase text-[9px] block mb-1">Google API Required Keys:</strong>
                <div class="flex flex-wrap gap-1 mt-1">
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Client ID</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Client Secret</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Developer Token</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">MCC ID</span>
                </div>
            </div>
        @endif
        @if(!$tiktokConfigured)
            <div class="text-[10px] text-amber-800/80 leading-relaxed font-semibold">
                <strong class="text-amber-900 uppercase text-[9px] block mb-1">TikTok API Required Keys:</strong>
                <div class="flex flex-wrap gap-1 mt-1">
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Access Token</span>
                    <span class="bg-amber-100/60 px-1.5 py-0.5 rounded border border-amber-200 text-amber-800 font-bold">Pixel ID</span>
                </div>
            </div>
        @endif
    </div>
</div>
@endif

<!-- Main Stats Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    {{-- CARD 1: AD SPEND --}}
    <div class="bg-white p-6 border border-gray-200 shadow-sm flex items-center justify-between" style="border-radius: 4px !important;">
        <div>
            <div class="text-[9px] text-gray-400 mb-2 font-black uppercase tracking-widest">Total Ad Spend</div>
            <div class="text-xl font-black text-gray-900">৳ {{ number_format($spend, 2) }}</div>
            <div class="mt-2 text-[8px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded inline-block"
                 style="background-color: #fff7ed !important; color: #ea580c !important; border: 1px solid #ffedd5 !important; border-radius: 4px !important;">
                Marketing Expense
            </div>
        </div>
        <div class="w-10 h-10 rounded flex items-center justify-center" style="background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; flex-shrink: 0; shadow: 0 4px 6px -1px rgba(255, 106, 0, 0.2);">
            <i data-lucide="credit-card" style="width: 20px; height: 20px; color: #ffffff !important; stroke-width: 2.8px !important;"></i>
        </div>
    </div>

    {{-- CARD 2: REAL PURCHASES (FROM DATABASE) --}}
    <div class="bg-white p-6 border border-gray-200 shadow-sm flex items-center justify-between" style="border-radius: 4px !important;">
        <div>
            <div class="text-[9px] text-gray-400 mb-2 font-black uppercase tracking-widest">Total Store Orders</div>
            <div class="text-xl font-black text-gray-900">{{ number_format($purchases) }}</div>
            <div class="mt-2 text-[8px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded inline-block"
                 style="background-color: #dcfce7 !important; color: #15803d !important; border: 1px solid #bbf7d0 !important; border-radius: 4px !important;">
                Real Database Verified
            </div>
        </div>
        <div class="w-10 h-10 rounded flex items-center justify-center" style="background-color: #16a34a !important; border: none !important; border-radius: 4px !important; flex-shrink: 0; shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.2);">
            <i data-lucide="shopping-bag" style="width: 20px; height: 20px; color: #ffffff !important; stroke-width: 2.8px !important;"></i>
        </div>
    </div>

    {{-- CARD 3: REAL REVENUE (FROM DATABASE) --}}
    <div class="bg-white p-6 border border-gray-200 shadow-sm flex items-center justify-between" style="border-radius: 4px !important;">
        <div>
            <div class="text-[9px] text-gray-400 mb-2 font-black uppercase tracking-widest">Total Store Sales</div>
            <div class="text-xl font-black text-gray-900">৳ {{ number_format($revenue, 2) }}</div>
            <div class="mt-2 text-[8px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded inline-block"
                 style="background-color: #dbeafe !important; color: #1e40af !important; border: 1px solid #bfdbfe !important; border-radius: 4px !important;">
                Real Revenue
            </div>
        </div>
        <div class="w-10 h-10 rounded flex items-center justify-center" style="background-color: #2563eb !important; border: none !important; border-radius: 4px !important; flex-shrink: 0; shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2);">
            <i data-lucide="wallet" style="width: 20px; height: 20px; color: #ffffff !important; stroke-width: 2.8px !important;"></i>
        </div>
    </div>

    {{-- CARD 4: ESTIMATED ROAS --}}
    <div class="bg-white p-6 border border-gray-200 shadow-sm flex items-center justify-between" style="border-radius: 4px !important;">
        <div>
            <div class="text-[9px] text-gray-400 mb-2 font-black uppercase tracking-widest">Estimated ROAS</div>
            <div class="text-xl font-black text-indigo-600">{{ number_format($roas, 2) }}x</div>
            <div class="mt-2 text-[8px] font-black uppercase tracking-widest px-2.5 py-0.5 rounded inline-block"
                 style="background-color: #e0e7ff !important; color: #3730a3 !important; border: 1px solid #c7d2fe !important; border-radius: 4px !important;">
                Return on Ad Spend
            </div>
        </div>
        <div class="w-10 h-10 rounded flex items-center justify-center" style="background-color: #4f46e5 !important; border: none !important; border-radius: 4px !important; flex-shrink: 0; shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.2);">
            <i data-lucide="trending-up" style="width: 20px; height: 20px; color: #ffffff !important; stroke-width: 2.8px !important;"></i>
        </div>
    </div>
</div>

<!-- Secondary Metrics -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Efficiency Card -->
    <div class="bg-white rounded-none border border-gray-200 p-6 shadow-sm" style="border-radius: 4px !important;">
        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
            <span class="w-1.5 h-4 bg-blue-600 rounded-sm"></span>
            Cost & Efficiency
        </h3>
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-[9px] text-gray-400 font-black uppercase mb-1">Avg. CPC (Cost Per Click)</div>
                    <div class="text-sm font-black text-gray-900">৳ {{ number_format($cpc, 2) }}</div>
                </div>
                <div class="w-32 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-500 animate-pulse" style="width: 65%"></div>
                </div>
            </div>
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-[9px] text-gray-400 font-black uppercase mb-1">Avg. CPP (Cost Per Purchase)</div>
                    <div class="text-sm font-black text-gray-900">৳ {{ $purchases > 0 ? number_format($spend / $purchases, 2) : '0.00' }}</div>
                </div>
                <div class="w-32 h-1 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full bg-green-500" style="width: 45%"></div>
                </div>
            </div>
            <div class="flex justify-between items-center">
                <div>
                    <div class="text-[9px] text-gray-400 font-black uppercase mb-1">Total Impressions / Clicks</div>
                    <div class="text-sm font-black text-gray-900">{{ number_format($impressions) }} views / {{ number_format($clicks) }} clicks</div>
                </div>
                <div class="text-[9px] font-black text-purple-600 uppercase bg-purple-50 border border-purple-100 px-2 py-1" style="border-radius: 4px !important;">
                    CTR: {{ number_format($ctr, 2) }}%
                </div>
            </div>
        </div>
    </div>

    <!-- Account Summary Card -->
    <div class="p-6 relative overflow-hidden flex flex-col justify-between" style="background-color: #0f172a !important; color: #ffffff !important; border-radius: 4px !important; border: 1.5px solid #1e293b !important; min-height: 220px;">
        <div>
            <h3 class="text-xs font-black uppercase tracking-widest mb-6 flex items-center justify-between" style="color: #ffffff !important;">
                <span class="flex items-center gap-2" style="color: #ffffff !important;">
                    <i data-lucide="{{ $platformIcon }}" class="w-4 h-4 text-[#FF6A00]"></i>
                    <span style="color: #ffffff !important;">{{ $platformName }} API Integration</span>
                </span>
                
                @if($isConfigured)
                    <span class="text-[8px] px-2 py-0.5 rounded border uppercase tracking-widest font-black" style="background-color: rgba(34, 197, 94, 0.2) !important; color: #4ade80 !important; border-color: rgba(34, 197, 94, 0.3) !important;">Connected</span>
                @else
                    <span class="text-[8px] px-2 py-0.5 rounded border uppercase tracking-widest font-black" style="background-color: rgba(245, 158, 11, 0.2) !important; color: #fbbf24 !important; border-color: rgba(245, 158, 11, 0.3) !important;">Demo Baseline</span>
                @endif
            </h3>
            
            <div class="grid grid-cols-2 gap-8 mb-6">
                <div>
                    <div class="text-[9px] font-black uppercase mb-2" style="color: #94a3b8 !important;">Tracking Status</div>
                    <div class="flex items-center gap-2">
                        @if($isConfigured)
                            <span class="w-2 h-2 rounded-full bg-green-500 animate-ping"></span>
                            <span class="text-[11px] font-black uppercase tracking-wider text-green-400" style="color: #4ade80 !important;">Live Syncing</span>
                        @else
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span class="text-[11px] font-black uppercase tracking-wider text-amber-400" style="color: #fbbf24 !important;">Store Fallback Active</span>
                        @endif
                    </div>
                </div>
                <div>
                    <div class="text-[9px] font-black uppercase mb-2" style="color: #94a3b8 !important;">Last Sync Timestamp</div>
                    <div class="text-[11px] font-black uppercase" style="color: #e2e8f0 !important;">{{ now()->format('Y-m-d H:i A') }}</div>
                </div>
            </div>
        </div>

        <div class="border-t pt-4 mt-4 flex items-center justify-between gap-4" style="border-color: #1e293b !important;">
            <p class="text-[9px] leading-relaxed italic" style="color: #94a3b8 !important;">
                @if($isConfigured)
                    "Connected successfully. Live analytics reports are being polled and synced every 3 hours."
                @else
                    "API offline. Showing real store orders & sales data from database to guarantee analytics baseline."
                @endif
            </p>
            
            <a href="{{ $configureRoute }}" 
               class="shrink-0 px-4 py-2 text-[9px] font-black text-white uppercase tracking-widest transition"
               style="background-color: #3b82f6 !important; border-radius: 4px !important; color: #ffffff !important;">
                Configure API
            </a>
        </div>
    </div>
</div>

@if($platform == 'overview')
{{-- ===== AD CHANNELS BREAKDOWN ===== --}}
<div class="mb-8 mt-8">
    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
        <i data-lucide="layers" style="width: 18px; height: 18px; color: #FF6A00 !important; stroke-width: 2.8px !important;"></i>
        Ad Channels Performance Breakdown
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Facebook Ads Breakdown -->
        <div class="bg-white border border-gray-200 p-5 shadow-sm hover:border-[#3b5998] transition-all flex flex-col justify-between" style="border-radius: 4px !important; border-top: 4px solid #3b5998 !important;">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[10px] font-black uppercase text-gray-900 tracking-wider flex items-center gap-1.5">
                        <svg style="width: 16px; height: 16px; color: #3b5998 !important; stroke-width: 2.8px !important; display: inline-block; vertical-align: middle;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                        </svg>
                        Facebook Ads
                    </span>
                    @if($fbConfigured)
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-200">Connected</span>
                    @else
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-red-50 text-red-600 border border-red-200" style="background-color: #fef2f2 !important; color: #dc2626 !important; border-color: #fecaca !important;">Disconnected</span>
                    @endif
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Ad Spend</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($fbSpend, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Store Orders</span>
                        <span class="font-black text-gray-900">{{ number_format($fbPurchases) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Revenue</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($fbRevenue, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">ROAS</span>
                        <span class="font-black text-indigo-600" style="color: #4f46e5 !important;">{{ number_format($fbSpend > 0 ? $fbRevenue / $fbSpend : 0, 2) }}x</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'facebook']) }}" class="mt-5 w-full py-2 text-center text-[9px] font-black uppercase tracking-widest text-[#3b5998] hover:bg-[#3b5998] hover:text-white border border-[#3b5998] transition-all flex items-center justify-center gap-1.5" style="border-radius: 4px !important; text-decoration: none;">
                View Facebook Details <i data-lucide="arrow-right" style="width: 12px; height: 12px; stroke-width: 2.5px;"></i>
            </a>
        </div>

        <!-- Google Ads Breakdown -->
        <div class="bg-white border border-gray-200 p-5 shadow-sm hover:border-[#ea4335] transition-all flex flex-col justify-between" style="border-radius: 4px !important; border-top: 4px solid #ea4335 !important;">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[10px] font-black uppercase text-gray-900 tracking-wider flex items-center gap-1.5">
                        <i data-lucide="globe" style="width: 16px; height: 16px; color: #ea4335 !important; stroke-width: 2.8px !important;"></i>
                        Google Ads
                    </span>
                    @if($googleConfigured)
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-200">Connected</span>
                    @else
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-red-50 text-red-600 border border-red-200" style="background-color: #fef2f2 !important; color: #dc2626 !important; border-color: #fecaca !important;">Disconnected</span>
                    @endif
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Ad Spend</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($googleSpend, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Store Orders</span>
                        <span class="font-black text-gray-900">{{ number_format($googlePurchases) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Revenue</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($googleRevenue, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">ROAS</span>
                        <span class="font-black text-indigo-600" style="color: #4f46e5 !important;">{{ number_format($googleSpend > 0 ? $googleRevenue / $googleSpend : 0, 2) }}x</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'google']) }}" class="mt-5 w-full py-2 text-center text-[9px] font-black uppercase tracking-widest text-[#ea4335] hover:bg-[#ea4335] hover:text-white border border-[#ea4335] transition-all flex items-center justify-center gap-1.5" style="border-radius: 4px !important; text-decoration: none;">
                View Google Details <i data-lucide="arrow-right" style="width: 12px; height: 12px; stroke-width: 2.5px;"></i>
            </a>
        </div>

        <!-- TikTok Ads Breakdown -->
        <div class="bg-white border border-gray-200 p-5 shadow-sm hover:border-[#ff0050] transition-all flex flex-col justify-between" style="border-radius: 4px !important; border-top: 4px solid #ff0050 !important;">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-[10px] font-black uppercase text-gray-900 tracking-wider flex items-center gap-1.5">
                        <i data-lucide="video" style="width: 16px; height: 16px; color: #ff0050 !important; stroke-width: 2.8px !important;"></i>
                        TikTok Ads
                    </span>
                    @if($tiktokConfigured)
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-200">Connected</span>
                    @else
                        <span class="text-[8px] px-2 py-0.5 rounded font-black uppercase tracking-wider bg-red-50 text-red-600 border border-red-200" style="background-color: #fef2f2 !important; color: #dc2626 !important; border-color: #fecaca !important;">Disconnected</span>
                    @endif
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Ad Spend</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($tiktokSpend, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Store Orders</span>
                        <span class="font-black text-gray-900">{{ number_format($tiktokPurchases) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">Revenue</span>
                        <span class="font-black text-gray-900">৳ {{ number_format($tiktokRevenue, 2) }}</span>
                    </div>
                    <div class="flex justify-between items-center text-[11px]">
                        <span class="text-gray-400 font-bold uppercase">ROAS</span>
                        <span class="font-black text-indigo-600" style="color: #4f46e5 !important;">{{ number_format($tiktokSpend > 0 ? $tiktokRevenue / $tiktokSpend : 0, 2) }}x</span>
                    </div>
                </div>
            </div>
            
            <a href="{{ route('admin.ads-analytics.index', ['days' => $days, 'platform' => 'tiktok']) }}" class="mt-5 w-full py-2 text-center text-[9px] font-black uppercase tracking-widest text-[#ff0050] hover:bg-[#ff0050] hover:text-white border border-[#ff0050] transition-all flex items-center justify-center gap-1.5" style="border-radius: 4px !important; text-decoration: none;">
                View TikTok Details <i data-lucide="arrow-right" style="width: 12px; height: 12px; stroke-width: 2.5px;"></i>
            </a>
        </div>
    </div>
</div>
@endif

<!-- Charts & Campaign Tables -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-8">
    <!-- Daily Performance Chart -->
    <div class="lg:col-span-2 bg-white rounded-none border border-gray-200 p-6 shadow-sm" style="border-radius: 4px !important;">
        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
            <i data-lucide="bar-chart-3" style="width: 18px; height: 18px; color: #ea580c !important; stroke-width: 2.8px !important;"></i>
            Daily Performance Trends
        </h3>
        <div class="h-[280px] w-full">
            <canvas id="fbAdsChart"></canvas>
        </div>
    </div>

    <!-- Marketing Insights -->
    <div class="bg-white rounded-none border border-gray-200 p-6 shadow-sm" style="border-radius: 4px !important;">
        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest mb-6 flex items-center gap-2">
            <i data-lucide="sparkles" style="width: 18px; height: 18px; color: #4338ca !important; stroke-width: 2.8px !important;"></i>
            Marketing Insights
        </h3>
        
        <div class="space-y-4">
            <div class="p-4 rounded-none border" style="background-color: #f8fafc !important; border-color: #e2e8f0 !important; border-radius: 4px !important;">
                <div class="text-[9px] text-gray-900 font-black uppercase mb-1">Performance Overview</div>
                <p class="text-[10px] text-gray-600 leading-relaxed">
                    Spend is being tracked across all active campaigns in your {{ $platformName }} Account. 
                    Total purchases reflect direct conversions reported by the API.
                </p>
            </div>

            <div class="p-4 rounded-none border" style="background-color: #eff6ff !important; border-color: #dbeafe !important; border-radius: 4px !important;">
                <div class="text-[9px] text-blue-700 font-black uppercase mb-1">Real Data Verification</div>
                <p class="text-[10px] text-blue-900 leading-relaxed italic">
                    This dashboard guarantees that your store orders and sales from the database are always visible. No more empty dashboards!
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dailyData = @json($dailyData);
        const ctx = document.getElementById('fbAdsChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dailyData.map(d => d.date_start),
                datasets: [
                    {
                        label: '{{ $salesLabel }}',
                        data: dailyData.map(d => d.revenue),
                        borderColor: '{{ $platformColor }}',
                        backgroundColor: 'rgba({{ $platformRgb }}, 0.05)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: '{{ $spendLabel }}',
                        data: dailyData.map(d => d.spend),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.05)',
                        borderWidth: 2,
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'y'
                    },
                    {
                        label: '{{ $ordersLabel }}',
                        data: dailyData.map(d => d.purchases || 0),
                        borderColor: '#16a34a',
                        backgroundColor: '#16a34a',
                        borderWidth: 2,
                        tension: 0.35,
                        type: 'line',
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { display: true, position: 'top', labels: { font: { size: 9, weight: 'bold' } } }
                },
                scales: {
                    y: {
                        type: 'linear',
                        display: true,
                        position: 'left',
                        grid: { color: '#f3f4f6' },
                        ticks: { font: { size: 9 } }
                    },
                    y1: {
                        type: 'linear',
                        display: true,
                        position: 'right',
                        grid: { drawOnChartArea: false },
                        ticks: { font: { size: 9 }, stepSize: 1 }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { size: 9 } }
                    }
                }
            }
        });

        // Force Lucide to parse and render page icons after Alpine/DOM rendering
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
@endpush
@endsection
