@extends('layouts.admin')
@section('title', 'Sales Report')
@section('content')

<style>
@media print {
    /* Hide top nav, sidebar, overlays, scrollbars, etc. */
    #admin-header,
    aside,
    .no-print,
    .no-print-element,
    button,
    a,
    .pagination,
    [role="navigation"],
    .flex.justify-between.items-center.mt-6,
    .pt-6.no-print {
        display: none !important;
    }
    
    /* Reset body and container position and margins */
    body, html {
        background: white !important;
        color: black !important;
        width: 100% !important;
    }
    
    @page {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        margin-left: 10mm !important;
        margin-right: 10mm !important;
    }
    
    body {
        padding-top: 1.5cm !important;
        padding-bottom: 1.5cm !important;
        margin: 0 !important;
    }
    
    /* Remove shadows and filters on key elements for clean flat paper printing */
    body, main, div, table, tr, td, th, canvas, span, p, h1, h2, h3, h4, img {
        box-shadow: none !important;
        text-shadow: none !important;
        filter: none !important;
    }
    
    /* Reset main layout flex container and padding top offsets */
    .flex.min-h-screen, 
    main {
        padding-top: 0 !important;
        margin-top: 0 !important;
    }

    /* Force main to take 100% width and remove left margin offset of sidebar */
    main.desktop-ml-256 {
        margin-left: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        max-width: 100% !important;
        background: white !important;
    }

    /* Disable scrolling wrapping on print */
    .overflow-x-auto, 
    .custom-scrollbar {
        overflow: visible !important;
        overflow-x: visible !important;
    }
    
    /* Branded print header styling */
    .print-header {
        display: flex !important;
        margin-top: 0.8cm !important; /* Elegant moderate top gap for printing! */
        padding-top: 0 !important;
    }

    /* Ensure card backgrounds and borders print beautifully */
    .card, .bg-white {
        background-color: white !important;
        border: 1px solid #e5e7eb !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    /* Table layout optimizations for print to ensure they don't clip */
    table {
        width: 100% !important;
        border-collapse: collapse !important;
        page-break-inside: auto !important;
    }
    tr {
        page-break-inside: auto !important;
        page-break-after: auto !important;
    }
    thead {
        display: table-header-group !important;
        background-color: #f3f4f6 !important;
        color: black !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    th, td {
        border: 1px solid #e5e7eb !important;
        padding: 8px 10px !important;
        font-size: 11px !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
    
    /* Chart adjustments */
    .chart-container {
        max-height: 250px !important;
        margin-bottom: 30px !important;
    }
}
</style>

<!-- Beautiful Print Loading Overlay -->
<div id="print-loading-overlay" class="no-print" style="
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 42, 0.4);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 999999;
    display: none;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s ease;
">
    <div style="
        background-color: rgba(255, 255, 255, 0.98);
        border: 1px solid rgba(255, 255, 255, 0.25);
        padding: 28px 36px;
        border-radius: 20px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 18px;
        text-align: center;
        min-width: 220px;
    ">
        <!-- Spinner -->
        <div style="
            position: relative;
            width: 44px;
            height: 44px;
        ">
            <div style="
                position: absolute;
                inset: 0;
                border-radius: 50%;
                border: 4px solid #f3f4f6;
            "></div>
            <div style="
                position: absolute;
                inset: 0;
                border-radius: 50%;
                border: 4px solid transparent;
                border-top-color: #ff7a1a;
                border-right-color: #4f46e5;
                animation: print-spin 1s linear infinite;
            "></div>
        </div>
        <div>
            <h4 style="
                margin: 0;
                font-size: 13px;
                font-weight: 900;
                color: #111827;
                text-transform: uppercase;
                letter-spacing: 0.15em;
                line-height: 1;
            ">Preparing Print</h4>
            <p style="
                margin: 6px 0 0 0;
                font-size: 9px;
                color: #9ca3af;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.08em;
                animation: print-pulse 1.5s ease-in-out infinite;
            ">Rendering report...</p>
        </div>
    </div>
</div>

<style>
@keyframes print-spin {
    to { transform: rotate(360deg); }
}
@keyframes print-pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.5; }
}
</style>

<div class="print-header hidden print:flex items-center justify-between border-b-2 border-gray-800 pb-4 mb-6">
    <div class="flex items-center">
        <img src="{{ asset('bazario-logo.png') }}" class="h-14 w-auto object-contain" alt="Bazario Logo">
    </div>
    <div class="text-right">
        <h2 class="text-lg font-black text-gray-800 uppercase">Sales Report</h2>
        <p class="text-[11px] font-bold text-gray-600 mt-1">
            Period: {{ $startDate->format('d M, Y') }} - {{ $endDate->format('d M, Y') }}
        </p>
        <p class="text-[9px] text-gray-400 font-bold uppercase mt-0.5">Generated: {{ now()->format('d M, Y h:i A') }}</p>
    </div>
</div>

    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-300">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                
                {{-- Left: Page Icon, Title & Subtitle --}}
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-orange-500 text-white rounded flex items-center justify-center shadow-sm">
                        <i data-lucide="bar-chart-3" class="w-4.5 h-4.5"></i>
                    </div>
                    <div>
                        <h3 class="text-[13px] font-black text-gray-800 uppercase tracking-wide flex items-center gap-1.5 leading-tight">
                            <span>Sales Analysis</span>
                        </h3>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider leading-tight">Detailed Breakdown</p>
                    </div>
                </div>

                {{-- Right: Date Filters & Actions --}}
                <div class="w-full sm:w-auto flex flex-wrap items-center justify-between sm:justify-end gap-2.5 sm:ml-auto">
                    <!-- Date Filter Dropdown -->
                    <div class="relative" x-data="{ 
                        open: false,
                        setPreset(preset) {
                            const today = new Date();
                            const formatDate = (date) => {
                                const yyyy = date.getFullYear();
                                const mm = String(date.getMonth() + 1).padStart(2, '0');
                                const dd = String(date.getDate()).padStart(2, '0');
                                return `${yyyy}-${mm}-${dd}`;
                            };
                            
                            let start, end;
                            if (preset === 'today') {
                                start = new Date();
                                end = new Date();
                            } else if (preset === 'yesterday') {
                                start = new Date();
                                start.setDate(today.getDate() - 1);
                                end = new Date();
                                end.setDate(today.getDate() - 1);
                            } else if (preset === 'last_7') {
                                start = new Date();
                                start.setDate(today.getDate() - 6);
                                end = new Date();
                            } else if (preset === 'this_month') {
                                start = new Date(today.getFullYear(), today.getMonth(), 1);
                                end = new Date();
                            } else if (preset === 'lifetime') {
                                start = new Date(2020, 0, 1); // Earliest date for all-time
                                end = new Date();
                            }
                            
                            this.$refs.startDateInput.value = formatDate(start);
                            this.$refs.endDateInput.value = formatDate(end);
                            this.$refs.dateForm.submit();
                        }
                    }">
                        <!-- Button trigger -->
                        <button @click="open = !open" class="h-9 px-4 bg-white border border-gray-300 text-gray-700 rounded text-[12px] font-bold flex items-center gap-2 hover:bg-gray-50 transition shadow-sm cursor-pointer">
                            <i data-lucide="calendar" class="w-4 h-4 text-orange-500"></i>
                            <span>Date Filter</span>
                            <span class="text-[10px] text-gray-400 font-bold ml-1">
                                ({{ $startDate->format('d M') }} - {{ $endDate->format('d M') }})
                            </span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400 ml-1"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-cloak @click.away="open = false" 
                            class="absolute right-0 mt-2 w-64 bg-white rounded-lg shadow-2xl border border-gray-300 z-[3000] py-2 text-[12px]">
                            
                            <!-- Presets -->
                            <div class="px-2 py-1 space-y-0.5">
                                <button @click="setPreset('today'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between">
                                    <span>Today</span>
                                    <span class="text-[10px] text-gray-400">Today</span>
                                </button>
                                <button @click="setPreset('yesterday'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between">
                                    <span>Yesterday</span>
                                    <span class="text-[10px] text-gray-400">1 day ago</span>
                                </button>
                                <button @click="setPreset('last_7'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between">
                                    <span>Last 7 Days</span>
                                    <span class="text-[10px] text-gray-400">7 days</span>
                                </button>
                                <button @click="setPreset('this_month'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between">
                                    <span>This Month</span>
                                    <span class="text-[10px] text-gray-400">This month</span>
                                </button>
                                <button @click="setPreset('lifetime'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between">
                                    <span>Lifetime</span>
                                    <span class="text-[10px] text-gray-400">All time</span>
                                </button>
                            </div>

                            <!-- Custom Range Divider -->
                            <div class="px-4 py-2.5 border-t border-gray-100 mt-2">
                                <span class="block text-[10px] text-gray-400 uppercase font-black mb-2 tracking-widest">Custom Range</span>
                                <form x-ref="dateForm" action="{{ route('admin.sales.index') }}" method="GET" class="space-y-2">
                                    @if(request('search'))
                                        <input type="hidden" name="search" value="{{ request('search') }}">
                                    @endif
                                    @if(request('status'))
                                        <input type="hidden" name="status" value="{{ request('status') }}">
                                    @endif
                                    <div class="space-y-1">
                                        <label class="text-[9px] font-bold text-gray-500 uppercase">From:</label>
                                        <input type="date" x-ref="startDateInput" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                                            class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-[11px] font-bold focus:outline-none focus:ring-2 focus:ring-orange-500/20">
                                    </div>
                                    <div class="space-y-1">
                                        <label class="text-[9px] font-bold text-gray-500 uppercase">To:</label>
                                        <input type="date" x-ref="endDateInput" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                                            class="w-full border border-gray-300 rounded px-2.5 py-1.5 text-[11px] font-bold focus:outline-none focus:ring-2 focus:ring-orange-500/20">
                                    </div>
                                    <button type="submit" class="w-full bg-orange-500 text-white rounded py-2 text-[11px] font-black hover:bg-orange-600 transition mt-2 shadow-sm shadow-orange-200 uppercase tracking-wider">
                                        Apply Range
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>

                    @if(request()->has('start_date') || request()->has('end_date'))
                        <a href="{{ route('admin.sales.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 w-9 h-9 rounded transition flex items-center justify-center shadow-sm" title="Clear Date Filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif

                    <button onclick="location.reload()" class="w-9 h-9 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded border border-slate-200 transition flex items-center justify-center shadow-sm" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>

                    <button onclick="triggerPrintWithLoader()" class="h-9 px-4 bg-[#0ea5e9] text-white rounded text-[12px] font-bold flex items-center gap-1.5 hover:bg-sky-600 transition shadow-sm cursor-pointer" title="Print Sales Report">
                        <i data-lucide="printer" class="w-3.5 h-3.5"></i>
                        <span>Print</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

<!-- Primary Stats Overview -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center gap-4 mb-2">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #10b981 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="banknote" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase">Total Sales Revenue</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">Tk{{ number_format($stats['total_sales']) }}</p>
        <p class="text-xs text-gray-500 mt-1">Excluding cancelled orders</p>
    </div>
    
    <div class="bg-white p-6 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700">
        <div class="flex items-center gap-4 mb-2">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="shopping-bag" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase">Total Orders</span>
        </div>
        <p class="text-2xl font-black text-gray-900 dark:text-white">{{ number_format($stats['total_orders']) }}</p>
        <p class="text-xs text-gray-500 mt-1">In selected range</p>
    </div>

    <div class="bg-white p-6 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 border-l-4 border-l-orange-500">
        <div class="flex items-center gap-4 mb-2">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #f59e0b !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="clock" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase">Pending Orders</span>
        </div>
        <div class="flex justify-between items-end">
            <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $stats['pending_count'] }}</p>
            <p class="text-sm font-bold text-orange-600">Tk{{ number_format($stats['pending_value']) }}</p>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 border-l-4 border-l-green-500">
        <div class="flex items-center gap-4 mb-2">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #10b981 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="check-circle" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <span class="text-xs font-bold text-gray-400 uppercase">Delivered Orders</span>
        </div>
        <div class="flex justify-between items-end">
            <p class="text-2xl font-black text-gray-900 dark:text-white">{{ $stats['delivered_count'] }}</p>
            <p class="text-sm font-bold text-green-600">Tk{{ number_format($stats['delivered_value']) }}</p>
        </div>
    </div>
</div>

<!-- Secondary Status Row (Confirmed, Shipped, Returned, Net Profit) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Confirmed -->
    <div class="bg-white p-5 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between border-l-4 border-l-cyan-500">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #06b6d4 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="thumbs-up" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Confirmed Orders</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">{{ $stats['confirmed_count'] }}</p>
            </div>
        </div>
        <p class="text-md font-bold text-cyan-600">Tk{{ number_format($stats['confirmed_value']) }}</p>
    </div>

    <!-- Shipped -->
    <div class="bg-white p-5 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between border-l-4 border-l-indigo-500">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #6366f1 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="truck" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Shipped Orders</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">{{ $stats['shipped_count'] }}</p>
            </div>
        </div>
        <p class="text-md font-bold text-indigo-600">Tk{{ number_format($stats['shipped_value']) }}</p>
    </div>

    <!-- Returned -->
    <div class="bg-white p-5 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between border-l-4 border-l-purple-500">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #a855f7 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="refresh-cw" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Returned Orders</p>
                <p class="text-lg font-black text-gray-900 dark:text-white">{{ $stats['returned_count'] }}</p>
            </div>
        </div>
        <p class="text-md font-bold text-purple-600">Tk{{ number_format($stats['returned_value']) }}</p>
    </div>

    <!-- Net Profit -->
    <div class="bg-gradient-to-br from-gray-900 to-black p-5 rounded-lg border border-gray-800 shadow-xl flex items-center justify-between border-l-4 border-l-[#FF6A00]">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #ff6a00 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="trending-up" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-orange-400 uppercase tracking-widest">Net Profit</p>
                <p class="text-xl font-black text-white">Tk{{ number_format($stats['net_profit']) }}</p>
            </div>
        </div>
        <div class="text-right">
            <span class="text-[9px] text-gray-500 font-bold block uppercase">Delivered Only</span>
            <i data-lucide="shield-check" class="w-4 h-4 text-[#FF6A00] ml-auto mt-1"></i>
        </div>
    </div>
</div>

<!-- Tertiary Row (Incomplete, Cancelled) -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
    <!-- Incomplete -->
    <div class="bg-white p-4 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between border-l-4 border-l-gray-400">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #64748b !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="shopping-cart" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Incomplete / Draft</p>
                <p class="text-md font-black text-gray-900 dark:text-white">{{ $stats['incomplete_count'] }}</p>
            </div>
        </div>
        <p class="text-sm font-bold text-gray-400">Tk{{ number_format($stats['incomplete_value']) }}</p>
    </div>

    <!-- Cancelled -->
    <div class="bg-white p-4 rounded-lg border border-gray-300 shadow-sm dark:bg-gray-800 dark:border-gray-700 flex items-center justify-between border-l-4 border-l-red-500">
        <div class="flex items-center gap-3">
             <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="x-circle" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase">Cancelled Orders</p>
                <p class="text-md font-black text-gray-900 dark:text-white">{{ $stats['cancelled_count'] }}</p>
            </div>
        </div>
        <p class="text-sm font-bold text-red-600">Tk{{ number_format($stats['cancelled_value']) }}</p>
    </div>
</div>

<!-- Daily Sales Chart -->
<div class="bg-white p-6 rounded-lg border border-gray-300 shadow-sm mb-8 dark:bg-gray-800 dark:border-gray-700">
    <h3 class="font-bold text-gray-900 mb-6 text-lg dark:text-white flex items-center gap-2">
        <i data-lucide="line-chart" class="w-5 h-5 text-[#FF6A00]"></i> Daily Sales Performance
    </h3>
    <div class="relative h-[320px] w-full">
        <canvas id="salesChart"></canvas>
    </div>
</div>

<!-- Product-wise Sales Summary -->
<div class="bg-white rounded-lg border border-gray-300 shadow-sm mb-8 dark:bg-gray-800 dark:border-gray-700">
    <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between">
        <h3 class="font-bold text-gray-900 text-base dark:text-white flex items-center gap-2 uppercase tracking-wide">
            <i data-lucide="package-check" class="w-5 h-5 text-[#FF6A00]"></i> Product-wise Sales Summary
        </h3>
        <span class="text-[10px] font-black uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded dark:bg-indigo-950/20 dark:text-indigo-400">
            Total Products: {{ count($productSales) }}
        </span>
    </div>
    <div class="overflow-x-auto max-h-[320px] overflow-y-auto custom-scrollbar">
        <table class="w-full text-left border-collapse min-w-[800px]">
            <thead class="bg-gray-100 dark:bg-gray-900">
                <tr class="border-b border-gray-300 dark:border-gray-700">
                    <th style="width: 80px !important;" class="px-6 py-3.5 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">SL</th>
                    <th class="px-6 py-3.5 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">Product</th>
                    <th style="width: 130px !important;" class="px-6 py-3.5 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">Buying Price</th>
                    <th style="width: 130px !important;" class="px-6 py-3.5 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">Unit Price</th>
                    <th style="width: 130px !important;" class="px-6 py-3.5 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">Quantity Sold</th>
                    <th style="width: 150px !important;" class="px-6 py-3.5 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-750 dark:text-gray-200">Total Revenue</th>
                    <th style="width: 150px !important;" class="px-6 py-3.5 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 dark:border-gray-800 dark:text-gray-200">Estimated Profit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($productSales as $key => $pSale)
                @php
                    $totalBuyingCost = $pSale->total_quantity * $pSale->buying_price;
                    $profit = $pSale->total_amount - $totalBuyingCost;
                @endphp
                <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-700/50 transition">
                    <td style="width: 80px !important;" class="px-6 py-3.5 text-center text-[11px] font-bold text-gray-600 border-r border-gray-200 dark:border-gray-700 dark:text-gray-400">
                        {{ $key + 1 }}
                    </td>
                    <td class="px-6 py-3.5 border-r border-gray-200 dark:border-gray-700">
                        <div class="flex items-center gap-3">
                            @if($pSale->product_image)
                                <img src="{{ $pSale->product_image }}" class="w-8 h-8 rounded object-cover border border-gray-200 dark:border-gray-700 shrink-0 shadow-sm" alt="img">
                            @else
                                <div class="w-8 h-8 rounded bg-gray-100 border border-gray-200 dark:bg-gray-800 dark:border-gray-700 shrink-0 flex items-center justify-center shadow-sm">
                                    <i data-lucide="image" class="w-4 h-4 text-gray-400"></i>
                                </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <div class="text-[11px] font-black text-gray-800 dark:text-gray-200 truncate leading-tight" title="{{ $pSale->product_name }}">
                                    {{ $pSale->product_name }}
                                </div>
                                <div class="text-[9px] font-bold text-gray-400 mt-0.5">
                                    ID: #{{ $pSale->product_id }}
                                </div>
                                @if($pSale->color || $pSale->size)
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1">
                                        @if($pSale->color)
                                            <span class="text-[8px] font-black text-[#FF6A00] bg-[#FF6A00]/5 px-1.5 py-0.5 rounded border border-[#FF6A00]/10 uppercase">
                                                COLOR: {{ $pSale->color }}
                                            </span>
                                        @endif
                                        @if($pSale->size)
                                            <span class="text-[8px] font-black text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded border border-indigo-200 uppercase dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900">
                                                SIZE: {{ $pSale->size }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td style="width: 130px !important;" class="px-6 py-3.5 text-right text-[11px] font-bold text-gray-500 border-r border-gray-200 dark:border-gray-700 dark:text-gray-400">
                        ৳{{ number_format($pSale->buying_price) }}
                    </td>
                    <td style="width: 130px !important;" class="px-6 py-3.5 text-right text-[11px] font-bold text-gray-600 border-r border-gray-200 dark:border-gray-700 dark:text-gray-400">
                        ৳{{ number_format($pSale->price) }}
                    </td>
                    <td style="width: 130px !important;" class="px-6 py-3.5 text-center border-r border-gray-200 dark:border-gray-700">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded text-[10px] font-black bg-indigo-50 text-indigo-600 border border-indigo-200 dark:bg-indigo-950/20 dark:text-indigo-400 dark:border-indigo-900">
                            {{ $pSale->total_quantity }} pcs
                        </span>
                    </td>
                    <td style="width: 150px !important;" class="px-6 py-3.5 text-right text-[11px] font-black text-gray-900 border-r border-gray-200 dark:border-gray-700 dark:text-gray-100">
                        ৳{{ number_format($pSale->total_amount) }}
                    </td>
                    <td style="width: 150px !important;" class="px-6 py-3.5 text-right text-[11px] font-black {{ $profit >= 0 ? 'text-green-600 dark:text-green-400' : 'text-rose-600 dark:text-rose-400' }}">
                        ৳{{ number_format($profit) }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-12 py-12 text-center text-gray-500 font-bold dark:text-gray-400 bg-white dark:bg-gray-800">
                        <i data-lucide="shopping-bag" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                        No product sales recorded in this date range.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Detailed Orders Table -->
<div class="space-y-6">
    <div class="flex items-center justify-between gap-4 mb-4 overflow-x-auto no-scrollbar">
        <div class="flex items-center gap-3 shrink-0">
            <h3 class="font-black text-gray-800 text-[13px] dark:text-white uppercase tracking-wider shrink-0 flex items-center gap-1.5">
                <i data-lucide="package" class="w-4 h-4 text-indigo-500"></i>
                <span>Recent Order Breakdown</span>
            </h3>
            <span class="text-[9px] font-bold bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded shrink-0">{{ $orders->total() }}</span>
        </div>
        
        {{-- Unified Search and Status Filter Form --}}
        <form id="sales-filter-form" action="{{ route('admin.sales.index') }}" method="GET" class="flex items-center gap-2 shrink-0">
            @if(request('start_date'))
                <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            @endif
            @if(request('end_date'))
                <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            @endif

            <!-- Search -->
            <div class="relative h-8 shrink-0 bg-white rounded focus-within:ring-2 focus-within:ring-[#FF6A00]/20 transition-all shadow-sm" style="border: 1px solid rgba(0,0,0,0.2) !important; width: 140px !important;">
                <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                    <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                </div>
                <input id="search-filter" type="text" name="search" value="{{ request('search') }}" placeholder="Search..." style="border: 0px !important; background: transparent; outline: none !important; box-shadow: none !important;"
                    class="w-full h-full rounded pl-2.5 pr-7 text-[11px] text-gray-700 font-bold focus:outline-none focus:ring-0">
            </div>

            <!-- Status Filter -->
            <div class="relative h-8 shrink-0 bg-white rounded focus-within:ring-2 focus-within:ring-[#FF6A00]/20 transition-all shadow-sm" style="border: 1px solid rgba(0,0,0,0.2) !important; width: 140px !important;">
                <select id="status-filter" name="status" style="border: 0px !important; background: transparent; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important; padding-top: 0px !important; padding-bottom: 0px !important; line-height: normal !important;" class="w-full h-full pl-2.5 pr-6 text-[11px] text-gray-700 font-semibold focus:outline-none focus:ring-0 cursor-pointer">
                    <option value="">Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                <div class="absolute inset-y-0 right-0 flex items-center px-1.5 pointer-events-none">
                    <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                </div>
            </div>

            <a id="clear-filters-btn" href="{{ route('admin.sales.index', request()->only(['start_date', 'end_date'])) }}" 
               style="border: 1px solid rgba(0,0,0,0.2) !important; min-width: 60px !important;"
               class="bg-white hover:bg-rose-50 hover:text-rose-600 text-gray-700 hover:border-rose-300 h-8 px-3.5 rounded transition flex items-center justify-center shadow-sm font-bold text-[11px] shrink-0" 
               title="Clear Table Filters">
                Clear
            </a>
        </form>
    </div>

    <div id="orders-table-wrapper">
    <div class="bg-white rounded shadow-sm border border-gray-300 overflow-hidden dark:bg-gray-800 dark:border-gray-700">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1200px]">
                <thead class="bg-gray-200">
                    <tr class="border-b border-gray-300">
                        <th style="width: 70px !important;" class="px-4 py-4 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700 w-12">SL</th>
                        <th style="width: 80px !important;" class="px-4 py-4 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700 w-16">ACTION</th>
                        <th style="width: 140px !important;" class="px-6 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">INVOICE</th>
                        <th style="width: 170px !important;" class="px-6 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">DATE</th>
                        <th style="width: 180px !important;" class="px-6 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">CUSTOMER</th>
                        <th class="px-6 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">PRODUCTS</th>
                        <th style="width: 130px !important;" class="px-6 py-4 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">AMOUNT</th>
                        <th style="width: 130px !important;" class="px-6 py-4 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">Buying Cost</th>
                        <th style="width: 130px !important;" class="px-6 py-4 text-right text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">Net Profit</th>
                        <th style="width: 130px !important;" class="px-6 py-4 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-r border-b border-gray-300 dark:border-gray-700">STATUS</th>
                        <th style="width: 140px !important;" class="px-6 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-300 dark:border-gray-700">COURIER</th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800">
                    @forelse($orders as $index => $order)
                    @php
                        $orderBuyingCost = 0;
                        foreach($order->items as $item) {
                            $unitBuying = $item->buying_price ?? ($item->product->buying_price ?? 0);
                            $orderBuyingCost += $item->quantity * $unitBuying;
                        }

                        $orderRevenue = 0;
                        $orderProfit = 0;
                        if ($order->status === 'delivered') {
                            $orderRevenue = $order->subtotal - $order->discount;
                            $orderProfit = $orderRevenue - $orderBuyingCost;
                        } elseif ($order->status === 'returned') {
                            $orderProfit = -$order->shipping;
                        } elseif ($order->status === 'cancelled') {
                            $orderProfit = 0;
                        } else {
                            $orderRevenue = $order->subtotal - $order->discount;
                            $orderProfit = $orderRevenue - $orderBuyingCost;
                        }
                    @endphp
                    <tr class="hover:bg-indigo-50/50 even:bg-gray-50/50 dark:hover:bg-gray-700/30 dark:even:bg-gray-900/10 border-b border-gray-200 dark:border-gray-700 transition-colors group">
                        <!-- SL -->
                        <td style="width: 70px !important;" class="px-4 py-6 text-center text-[12px] font-bold text-gray-400 border-r border-gray-200 dark:border-gray-700">
                            {{ ($orders->currentPage() - 1) * $orders->perPage() + $index + 1 }}
                        </td>
                        
                        <!-- Action -->
                        <td style="width: 80px !important;" class="px-4 py-6 text-center border-r border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.orders.show', $order) }}" class="w-8 h-8 rounded bg-blue-50 text-blue-600 inline-flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm" title="View Order">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                        </td>

                        <!-- Invoice -->
                        <td style="width: 140px !important;" class="px-6 py-6 border-r border-gray-200 dark:border-gray-700">
                            <div class="flex flex-col">
                                <span class="text-[13px] font-black text-indigo-600 group-hover:underline cursor-pointer">#{{ $order->order_number }}</span>
                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">{{ $order->payment_method ?? 'COD' }}</span>
                            </div>
                        </td>

                        <!-- Date -->
                        <td style="width: 170px !important;" class="px-6 py-6 border-r border-gray-200 dark:border-gray-700">
                            <div class="flex flex-col gap-0.5">
                                <div class="flex items-center gap-1.5 text-gray-900 dark:text-gray-100">
                                    <i data-lucide="calendar" class="w-3 h-3 text-indigo-500"></i>
                                    <span class="text-[12px] font-black tracking-tighter">{{ $order->created_at->format('d M, Y') }}</span>
                                </div>
                                <div class="flex items-center gap-1 text-gray-400 pl-4.5">
                                    <span class="text-[10px] font-bold">{{ $order->created_at->format('h:i A') }}</span>
                                </div>
                            </div>
                        </td>

                        <!-- Customer -->
                        <td style="width: 180px !important;" class="px-6 py-6 border-r border-gray-200 dark:border-gray-700">
                            <div class="flex flex-col">
                                <div class="text-[13px] font-black text-gray-900 dark:text-gray-100 flex items-center gap-1.5">
                                    {{ $order->name }}
                                </div>
                                <div class="text-[11px] text-gray-500 font-bold flex items-center gap-1">
                                    <i data-lucide="phone" class="w-3 h-3"></i> {{ $order->phone }}
                                </div>
                            </div>
                        </td>

                        <!-- Products (Compact & Scrollable/List view) -->
                        <td class="px-6 py-6 max-w-[320px] border-r border-gray-200 dark:border-gray-700">
                            <div class="flex flex-col gap-1.5">
                                @foreach($order->items as $item)
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded bg-gray-100 border border-gray-200 dark:border-gray-700 overflow-hidden shrink-0">
                                        <img src="{{ $item->product_image }}" class="w-full h-full object-cover" alt="">
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-[11px] font-bold text-gray-900 dark:text-gray-100 truncate leading-tight">{{ $item->product_name }}</p>
                                        <p class="text-[9px] font-bold text-gray-400 uppercase">
                                            Qty: {{ $item->quantity }}
                                            @if($item->size) <span class="mx-0.5">|</span> Size: {{ $item->size }} @endif
                                            @if($item->color) <span class="mx-0.5">|</span> Color: {{ $item->color }} @endif
                                        </p>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </td>

                        <!-- Amount -->
                        <td style="width: 130px !important;" class="px-6 py-6 text-right border-r border-gray-200 dark:border-gray-700">
                            <div class="text-[14px] font-black text-gray-900 dark:text-white">৳{{ number_format($order->total) }}</div>
                            <div class="text-[9px] text-gray-400 font-bold uppercase tracking-tighter">{{ $order->items->sum('quantity') }} Items</div>
                        </td>

                        <!-- Buying Cost -->
                        <td style="width: 130px !important;" class="px-6 py-6 text-right border-r border-gray-200 dark:border-gray-700">
                            <div class="text-[14px] font-bold text-gray-500">৳{{ number_format($orderBuyingCost) }}</div>
                        </td>

                        <!-- Net Profit -->
                        <td style="width: 130px !important;" class="px-6 py-6 text-right border-r border-gray-200 dark:border-gray-700">
                            <div class="text-[14px] font-black {{ $orderProfit >= 0 ? 'text-green-600 dark:text-green-400' : 'text-rose-600 dark:text-rose-400' }}">
                                ৳{{ number_format($orderProfit) }}
                            </div>
                        </td>

                        <!-- Status -->
                        <td style="width: 130px !important;" class="px-6 py-6 text-center border-r border-gray-200 dark:border-gray-700">
                            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded tracking-tighter shadow-sm text-center inline-block w-20
                                {{ $order->status == 'pending' ? 'bg-orange-100 text-orange-600 border border-orange-200' : '' }}
                                {{ $order->status == 'confirmed' ? 'bg-blue-100 text-blue-600 border border-blue-200' : '' }}
                                {{ $order->status == 'processing' ? 'bg-yellow-100 text-yellow-600 border border-yellow-200' : '' }}
                                {{ $order->status == 'shipped' ? 'bg-indigo-100 text-indigo-600 border border-indigo-200' : '' }}
                                {{ $order->status == 'delivered' ? 'bg-green-100 text-green-600 border border-green-200' : '' }}
                                {{ $order->status == 'cancelled' ? 'bg-rose-100 text-rose-600 border border-rose-200' : '' }}
                                {{ $order->status == 'returned' ? 'bg-slate-100 text-slate-600 border border-slate-200' : '' }}">
                                {{ $order->status }}
                            </span>
                        </td>

                        <!-- Courier -->
                        <td style="width: 140px !important;" class="px-6 py-6">
                            <div class="flex flex-col">
                                <span class="text-[11px] text-gray-700 dark:text-gray-300 font-black">{{ $order->courier_name ?? 'Not Set' }}</span>
                                <span class="text-[10px] text-gray-400 font-bold">{{ $order->city ?? 'Dhaka' }}</span>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="11" class="px-12 py-12 text-center text-gray-500 font-bold dark:text-gray-400 bg-white dark:bg-gray-800">
                            <i data-lucide="inbox" class="w-12 h-12 text-gray-300 mx-auto mb-4"></i>
                            No orders found for this selection.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($orders->hasPages())
    <div class="pt-6 no-print">
        {{ $orders->links() }}
    </div>
    @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const canvas = document.getElementById('salesChart');
        const ctx = canvas.getContext('2d');
        const salesData = @json($dailySales);
        const isDark = document.documentElement.classList.contains('dark');
        
        // Prepare Labels and Data
        const labels = salesData.map(d => {
            const date = new Date(d.date);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
        });
        const revenueValues = salesData.map(d => d.daily_total);
        const orderCounts = salesData.map(d => d.order_count);

        window.salesChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Sales Revenue (Tk)',
                        data: revenueValues,
                        borderColor: '#FF6A00',
                        borderWidth: 3,
                        backgroundColor: '#FF6A00',
                        fill: false,
                        tension: 0, // Sharp spiky angular lines like screenshot
                        pointBackgroundColor: '#ffffff', // White points
                        pointBorderColor: '#FF6A00', // Orange border
                        pointBorderWidth: 2.5,
                        pointRadius: 4.5, // Always visible dots
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Order Count',
                        data: orderCounts,
                        borderColor: '#4f46e5',
                        borderWidth: 2.5,
                        backgroundColor: '#4f46e5',
                        fill: false,
                        tension: 0, // Sharp spiky angular lines like screenshot
                        pointBackgroundColor: '#ffffff', // White points
                        pointBorderColor: '#4f46e5', // Blue border
                        pointBorderWidth: 2,
                        pointRadius: 4.5, // Always visible dots
                        pointHoverRadius: 7,
                        pointHoverBorderWidth: 3,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: isDark ? '#9ca3af' : '#475569',
                            usePointStyle: true,
                            font: { size: 10, weight: 'bold' }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        padding: 10,
                        backgroundColor: 'rgba(75, 85, 99, 0.95)', // Sleek gray tooltip box like screenshot
                        titleColor: '#ffffff',
                        bodyColor: '#e2e8f0',
                        borderColor: 'rgba(75, 85, 99, 0.95)',
                        borderWidth: 1,
                        titleFont: { size: 11, weight: 'black' },
                        bodyFont: { size: 10, weight: 'bold' }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        position: 'left',
                        grid: { borderDash: [4, 4], color: isDark ? '#374151' : '#f1f5f9' },
                        ticks: { 
                            color: isDark ? '#9ca3af' : '#475569',
                            font: { size: 10, weight: 'bold' },
                            callback: value => '৳' + value.toLocaleString()
                        }
                    },
                    y1: {
                        beginAtZero: true,
                        position: 'right',
                        grid: { display: false },
                        ticks: { 
                            color: '#4f46e5',
                            font: { size: 10, weight: 'bold' },
                            stepSize: 1,
                            precision: 0
                        }
                    },
                    x: {
                        grid: { borderDash: [4, 4], color: isDark ? '#374151' : '#f1f5f9' }, // Dashed grid like screenshot
                        ticks: { 
                            autoSkip: true,
                            maxTicksLimit: 15, // Skip alternate days to look extremely clean and avoid overlap
                            color: isDark ? '#9ca3af' : '#475569',
                            font: { size: 10, weight: 'bold' }
                        }
                    }
                }
            }
        });

        // AJAX Table Filtering & Pagination
        const filterForm = document.getElementById('sales-filter-form');
        const tableWrapper = document.getElementById('orders-table-wrapper');

        if (filterForm && tableWrapper) {
            const searchInput = document.getElementById('search-filter');
            const statusSelect = document.getElementById('status-filter');
            let debounceTimer;

            const performAjaxFilter = () => {
                const formData = new FormData(filterForm);
                const queryParams = new URLSearchParams();

                for (const [key, value] of formData.entries()) {
                    if (value !== '') {
                        queryParams.set(key, value);
                    }
                }

                // Preserve start_date and end_date from the active address bar if not present in form
                const currentUrlParams = new URLSearchParams(window.location.search);
                if (currentUrlParams.has('start_date') && !queryParams.has('start_date')) {
                    queryParams.set('start_date', currentUrlParams.get('start_date'));
                }
                if (currentUrlParams.has('end_date') && !queryParams.has('end_date')) {
                    queryParams.set('end_date', currentUrlParams.get('end_date'));
                }

                const url = `${filterForm.action}?${queryParams.toString()}`;

                tableWrapper.style.opacity = '0.5';
                tableWrapper.style.transition = 'opacity 0.15s ease';

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newTable = doc.getElementById('orders-table-wrapper');

                    if (newTable) {
                        tableWrapper.innerHTML = newTable.innerHTML;
                        if (window.lucide) {
                            window.lucide.createIcons();
                        }
                    }



                    history.pushState(null, '', url);
                    tableWrapper.style.opacity = '1';
                })
                .catch(err => {
                    console.error(err);
                    tableWrapper.style.opacity = '1';
                });
            };

            if (searchInput) {
                searchInput.addEventListener('input', () => {
                    clearTimeout(debounceTimer);
                    debounceTimer = setTimeout(performAjaxFilter, 400);
                });
                searchInput.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        clearTimeout(debounceTimer);
                        performAjaxFilter();
                    }
                });
            }

            if (statusSelect) {
                statusSelect.onchange = null;
                statusSelect.addEventListener('change', performAjaxFilter);
            }

            filterForm.addEventListener('submit', (e) => {
                e.preventDefault();
                clearTimeout(debounceTimer);
                performAjaxFilter();
            });

            document.addEventListener('click', (e) => {
                const pageLink = e.target.closest('#orders-table-wrapper nav a') || e.target.closest('#orders-table-wrapper .pagination a');
                const clearLink = e.target.closest('a[title="Clear Table Filters"]');

                if (pageLink || clearLink) {
                    e.preventDefault();
                    const url = pageLink ? pageLink.href : clearLink.href;

                    tableWrapper.style.opacity = '0.5';

                    fetch(url, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newTable = doc.getElementById('orders-table-wrapper');

                        if (newTable) {
                            tableWrapper.innerHTML = newTable.innerHTML;
                            if (window.lucide) {
                                window.lucide.createIcons();
                            }
                        }

                        const newForm = doc.getElementById('sales-filter-form');
                        if (newForm) {
                            const newSearchVal = doc.getElementById('search-filter')?.value || '';
                            const newStatusVal = doc.getElementById('status-filter')?.value || '';
                            
                            if (searchInput) searchInput.value = newSearchVal;
                            if (statusSelect) statusSelect.value = newStatusVal;
                            

                        }

                        history.pushState(null, '', url);
                        tableWrapper.style.opacity = '1';
                    })
                    .catch(err => {
                        console.error(err);
                        tableWrapper.style.opacity = '1';
                    });
                }
            });
        }

        // Global Print Trigger with Premium Loading Overlay
        window.triggerPrintWithLoader = function() {
            const overlay = document.getElementById('print-loading-overlay');
            if (overlay) {
                overlay.style.display = 'flex';
                // Trigger reflow
                overlay.offsetHeight;
                overlay.style.opacity = '1';
            }
            
            // Give 800ms for style calculations and beautiful micro-animations to run
            setTimeout(() => {
                window.print();
            }, 800);
        };

        // Double-Safe Print Header Title Eraser & Performance Boost
        let originalTitle = document.title;
        window.addEventListener('beforeprint', () => {
            originalTitle = document.title;
            document.title = ' ';
            // Turn off Chart.js responsive redrawing & animations during the print pass
            if (window.salesChartInstance) {
                window.salesChartInstance.options.responsive = false;
                window.salesChartInstance.options.animation = false;
                window.salesChartInstance.update('none'); // Update instantly without animation
            }
        });
        window.addEventListener('afterprint', () => {
            document.title = originalTitle;
            
            // Hide the Print Loading Overlay smoothly
            const overlay = document.getElementById('print-loading-overlay');
            if (overlay) {
                overlay.style.opacity = '0';
                setTimeout(() => {
                    overlay.style.display = 'none';
                }, 300);
            }
            
            // Restore Chart.js responsive settings after printing is done/cancelled
            if (window.salesChartInstance) {
                window.salesChartInstance.options.responsive = true;
                window.salesChartInstance.options.animation = true;
                window.salesChartInstance.update();
            }
        });
    });
</script>
@endpush
