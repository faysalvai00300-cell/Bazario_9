<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ? Carbon::parse($request->start_date)->startOfDay() : Carbon::parse('2020-01-01')->startOfDay();
        $endDate = $request->end_date ? Carbon::parse($request->end_date)->endOfDay() : Carbon::now()->endOfDay();

        // Query orders within date range
        $query = Order::whereBetween('created_at', [$startDate, $endDate]);

        // Overall Stats
        $deliveredOrders = (clone $query)->where('status', 'delivered')->with('items')->get();
        $returnedOrders = (clone $query)->where('status', 'returned')->get();

        // Revenue is the product subtotal minus any promo/coupon discounts given to customers
        $deliveredRevenue = $deliveredOrders->sum(function($order) {
            return $order->subtotal - ($order->discount ?? 0);
        });

        $deliveredCogs = $deliveredOrders->sum(function($order) {
            return $order->items->sum(function($item) {
                return ($item->buying_price ?? 0) * $item->quantity;
            });
        });

        // When an order return is completed, the delivery/shipping charge paid to the courier is a direct loss for the business
        $returnedShippingLoss = $returnedOrders->sum('shipping');
        
        $netProfit = $deliveredRevenue - $deliveredCogs - $returnedShippingLoss;

        $stats = [
            'total_sales' => (clone $query)->whereIn('status', ['pending', 'confirmed', 'shipped', 'delivered'])->sum('total'),
            'total_orders' => (clone $query)->count(),
            'pending_count' => (clone $query)->where('status', 'pending')->count(),
            'pending_value' => (clone $query)->where('status', 'pending')->sum('total'),
            'confirmed_count' => (clone $query)->where('status', 'confirmed')->count(),
            'confirmed_value' => (clone $query)->where('status', 'confirmed')->sum('total'),
            'shipped_count' => (clone $query)->where('status', 'shipped')->count(),
            'shipped_value' => (clone $query)->where('status', 'shipped')->sum('total'),
            'delivered_count' => (clone $query)->where('status', 'delivered')->count(),
            'delivered_value' => (clone $query)->where('status', 'delivered')->sum('total'),
            'returned_count' => (clone $query)->where('status', 'returned')->count(),
            'returned_value' => (clone $query)->where('status', 'returned')->sum('total'),
            'cancelled_count' => (clone $query)->where('status', 'cancelled')->count(),
            'cancelled_value' => (clone $query)->where('status', 'cancelled')->sum('total'),
            'incomplete_count' => (clone $query)->where('status', 'incomplete')->count(),
            'incomplete_value' => (clone $query)->where('status', 'incomplete')->sum('total'),
            'net_profit' => $netProfit,
        ];

        // Daily Sales Chart Data (DB Query)
        $dbDailySales = Order::whereBetween('created_at', [$startDate, $endDate])
            ->whereIn('status', ['pending', 'confirmed', 'shipped', 'delivered'])
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total) as daily_total'),
                DB::raw('COUNT(*) as order_count')
            )
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // Determine the chart start date and end date
        // If the start date is the default lifetime start ('2020-01-01'), we dynamically start
        // the chart from the very first order's date to avoid years of zero-sales clutter.
        $chartStartDate = clone $startDate;
        $chartEndDate = clone $endDate;

        if ($startDate->format('Y-m-d') === '2020-01-01') {
            $earliestOrderDate = $dbDailySales->min('date');
            if ($earliestOrderDate) {
                $chartStartDate = Carbon::parse($earliestOrderDate)->startOfDay();
            } else {
                $chartStartDate = Carbon::now()->subDays(30)->startOfDay();
            }
        }

        // Fill in missing dates to create a fluctuating up-and-down (uta nama) chart
        $dailySales = [];
        $diffDays = $chartStartDate->diffInDays($chartEndDate);

        if ($diffDays <= 366) {
            $currentDate = clone $chartStartDate;
            $dbSalesMap = [];
            foreach ($dbDailySales as $sale) {
                $dbSalesMap[$sale->date] = $sale;
            }

            while ($currentDate->lte($chartEndDate)) {
                $dateStr = $currentDate->format('Y-m-d');
                if (isset($dbSalesMap[$dateStr])) {
                    $dailySales[] = [
                        'date' => $dateStr,
                        'daily_total' => floatval($dbSalesMap[$dateStr]->daily_total),
                        'order_count' => intval($dbSalesMap[$dateStr]->order_count)
                    ];
                } else {
                    $dailySales[] = [
                        'date' => $dateStr,
                        'daily_total' => 0,
                        'order_count' => 0
                    ];
                }
                $currentDate->addDay();
            }
        } else {
            // Fallback for lifetime/very large ranges to avoid huge loops
            foreach ($dbDailySales as $sale) {
                $dailySales[] = [
                    'date' => $sale->date,
                    'daily_total' => floatval($sale->daily_total),
                    'order_count' => intval($sale->order_count)
                ];
            }
        }

        // Get Recent Orders in this range
        $ordersQuery = (clone $query);

        if ($request->filled('status')) {
            $ordersQuery->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $ordersQuery->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $orders = $ordersQuery->latest()->paginate(20)->withQueryString();

        // Product-wise Sales Summary
        $productSales = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
            ->whereBetween('orders.created_at', [$startDate, $endDate])
            ->whereIn('orders.status', ['pending', 'confirmed', 'shipped', 'delivered'])
            ->select(
                'order_items.product_id',
                'order_items.product_name',
                'order_items.product_image',
                'order_items.price',
                'order_items.size',
                'order_items.color',
                DB::raw('COALESCE(order_items.buying_price, products.buying_price, 0) as buying_price'),
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.quantity * order_items.price) as total_amount')
            )
            ->groupBy(
                'order_items.product_id', 
                'order_items.product_name', 
                'order_items.product_image', 
                'order_items.price', 
                'order_items.size', 
                'order_items.color',
                DB::raw('COALESCE(order_items.buying_price, products.buying_price, 0)')
            )
            ->orderBy('total_quantity', 'desc')
            ->get();

        return view('admin.sales.index', compact('stats', 'dailySales', 'orders', 'startDate', 'endDate', 'productSales'));
    }
}
