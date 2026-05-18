<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;

class AdvancedController extends Controller
{
    public function index(Request $request)
    {
        // Parse date range (default to last 30 days)
        $startDate = $request->filled('start_date') 
            ? \Carbon\Carbon::parse($request->start_date)->startOfDay() 
            : now()->subDays(29)->startOfDay();
            
        $endDate = $request->filled('end_date') 
            ? \Carbon\Carbon::parse($request->end_date)->endOfDay() 
            : now()->endOfDay();

        // Visitor Stats
        $visitorStats = [
            'today' => Visitor::whereDate('visit_date', today())->count(),
            'last_7_days' => Visitor::where('visit_date', '>=', now()->subDays(7))->count(),
            'last_30_days' => Visitor::where('visit_date', '>=', now()->subDays(30))->count(),
            'total' => Visitor::count(),
            'live' => Visitor::where('last_active_at', '>=', now()->subMinutes(2))->count(),
            
            // Dynamic Stats for selected range
            'range_unique' => Visitor::whereBetween('visit_date', [$startDate->toDateString(), $endDate->toDateString()])->count(),
        ];

        // Sales & Order Stats (Real data)
        $salesStats = [
            'orders_today' => \App\Models\Order::whereDate('created_at', today())->count(),
            'sales_today' => \App\Models\Order::whereDate('created_at', today())->where('status', '!=', 'cancelled')->sum('total'),
            'orders_weekly' => \App\Models\Order::where('created_at', '>=', now()->subDays(7))->count(),
            'sales_weekly' => \App\Models\Order::where('created_at', '>=', now()->subDays(7))->where('status', '!=', 'cancelled')->sum('total'),
            'total_orders' => \App\Models\Order::count(),
            'total_sales' => \App\Models\Order::where('status', '!=', 'cancelled')->sum('total'),
            
            // Dynamic Stats for selected range
            'range_orders' => \App\Models\Order::whereBetween('created_at', [$startDate, $endDate])->count(),
            'range_sales' => \App\Models\Order::whereBetween('created_at', [$startDate, $endDate])->where('status', '!=', 'cancelled')->sum('total'),
        ];

        // Visitor Chart Data based on date range (Bulletproof PHP loop - NO range() dependency)
        $daysDiff = $startDate->diffInDays($endDate);
        $visitorChartData = collect();
        
        if ($daysDiff > 365) {
            // Group by month if range is longer than a year (e.g. lifetime)
            for ($i = 11; $i >= 0; $i--) {
                $date = $endDate->copy()->subMonths($i);
                $visitorChartData->push([
                    'day' => $date->format('M Y'),
                    'count' => Visitor::whereMonth('visit_date', $date->month)
                                     ->whereYear('visit_date', $date->year)
                                     ->count()
                ]);
            }
        } else {
            // Group by day (Safely handles same-day with diff = 0)
            for ($i = $daysDiff; $i >= 0; $i--) {
                $date = $endDate->copy()->subDays($i);
                $visitorChartData->push([
                    'day' => $date->format('d M'),
                    'count' => Visitor::whereDate('visit_date', $date->toDateString())->count()
                ]);
            }
        }

        return view('admin.advanced.index', compact('visitorStats', 'visitorChartData', 'salesStats', 'startDate', 'endDate'));
    }
}
