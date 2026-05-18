@extends('layouts.admin')
@section('title', 'Advanced Statistics & Analytics')
@section('content')

<div>
    <!-- Sticky Single-line Action Header (Same as All Orders & Sales Report) -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-5">
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Advanced Analytics</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Right Side: Date Filter & Live Visitors Pulse Badge -->
                <div class="flex items-center gap-4">
                    <!-- Date Filter Dropdown with Alpine.js Presets -->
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
                            } else if (preset === 'last_30') {
                                start = new Date();
                                start.setDate(today.getDate() - 29);
                                end = new Date();
                            } else if (preset === 'this_month') {
                                start = new Date(today.getFullYear(), today.getMonth(), 1);
                                end = new Date();
                            } else if (preset === 'lifetime') {
                                start = new Date(2025, 0, 1); // Earliest start date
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
                            <span class="text-[10px] text-indigo-600 font-black ml-1 uppercase">
                                ({{ $startDate->format('d M') }} - {{ $endDate->format('d M') }})
                            </span>
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400 ml-1"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" x-cloak @click.away="open = false" 
                            class="absolute right-0 mt-2 w-64 bg-white rounded shadow-xl border border-gray-200 z-[3000] py-2 text-[12px]">
                            
                            <!-- Presets -->
                            <div class="px-2 py-1 space-y-0.5">
                                <button @click="setPreset('today'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>Today</span>
                                    <span class="text-[10px] text-gray-400">Today</span>
                                </button>
                                <button @click="setPreset('yesterday'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>Yesterday</span>
                                    <span class="text-[10px] text-gray-400">1 day ago</span>
                                </button>
                                <button @click="setPreset('last_7'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>Last 7 Days</span>
                                    <span class="text-[10px] text-gray-400">7 days</span>
                                </button>
                                <button @click="setPreset('last_30'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>Last 30 Days</span>
                                    <span class="text-[10px] text-gray-400">30 days</span>
                                </button>
                                <button @click="setPreset('this_month'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>This Month</span>
                                    <span class="text-[10px] text-gray-400">This month</span>
                                </button>
                                <button @click="setPreset('lifetime'); open = false;" class="w-full text-left px-3 py-2 rounded hover:bg-orange-50 hover:text-orange-600 transition font-bold flex items-center justify-between cursor-pointer border-none bg-transparent">
                                    <span>Lifetime / All-time</span>
                                    <span class="text-[10px] text-gray-400">All-time</span>
                                </button>
                            </div>

                            <!-- Custom Range Form -->
                            <div class="px-4 py-2.5 border-t border-gray-100 mt-2">
                                <span class="block text-[10px] text-gray-400 uppercase font-black mb-2 tracking-widest">Custom Range</span>
                                <form x-ref="dateForm" action="{{ route('admin.advanced.index') }}" method="GET" class="space-y-2">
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
                                    <button type="submit" class="w-full bg-orange-500 text-white rounded py-2 text-[11px] font-black hover:bg-orange-600 transition mt-2 shadow-sm shadow-orange-200 uppercase tracking-wider cursor-pointer border-none">
                                        Apply Range
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Clear Filter Link if custom range active -->
                    @if(request()->has('start_date') || request()->has('end_date'))
                        <a href="{{ route('admin.advanced.index') }}" class="bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 w-9 h-9 rounded transition flex items-center justify-center shadow-sm" title="Clear Date Filter">
                            <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                        </a>
                    @endif

                    <div class="flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-600 border border-green-200 rounded text-xs font-bold animate-pulse shadow-sm">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        <span id="live-visitor-count" class="font-black">{{ number_format($visitorStats['live']) }}</span> Visitors Online
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Analytics Stats Grid (Unified Borders & Shadow) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
        <!-- Visitors Card -->
        <div class="bg-white p-6 rounded shadow-sm border border-gray-200 hover:shadow transition-all duration-300 group relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-orange-500/5 -mr-12 -mt-12 rounded-full"></div>
            <div class="flex items-center justify-between mb-6 relative">
                <div class="w-14 h-14 rounded bg-orange-50 text-orange-600 flex items-center justify-center group-hover:bg-orange-600 group-hover:text-white transition-all duration-300 border border-orange-100/50">
                    <i data-lucide="users" class="w-6 h-6"></i>
                </div>
                <div class="text-right">
                    <span class="text-[9px] uppercase font-black text-orange-600 tracking-widest px-2.5 py-1 bg-orange-50 rounded border border-orange-100/50">{{ __('Active Now') }}</span>
                    <p class="text-2xl font-black text-gray-900 mt-2">{{ number_format($visitorStats['live']) }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm border-b pb-2 border-gray-100 bg-indigo-50/50 px-2 py-1 rounded">
                    <span class="text-indigo-900 font-black text-[11px] uppercase tracking-wider">In Chosen Period</span>
                    <span class="font-black text-indigo-700 text-[13px]">{{ number_format($visitorStats['range_unique']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm border-b pb-2 border-gray-100">
                    <span class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">{{ __('Unique Today') }}</span>
                    <span class="font-black text-gray-900">{{ number_format($visitorStats['today']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">{{ __('Total Lifetime') }}</span>
                    <span class="font-black text-gray-900">{{ number_format($visitorStats['total']) }}</span>
                </div>
            </div>
        </div>

        <!-- Sales Card -->
        <div class="bg-white p-6 rounded shadow-sm border border-gray-200 hover:shadow transition-all duration-300 group relative overflow-hidden">
            <div class="absolute top-0 right-0 w-32 h-32 bg-green-500/5 -mr-12 -mt-12 rounded-full"></div>
            <div class="flex items-center justify-between mb-6 relative">
                <div class="w-14 h-14 rounded bg-green-50 text-green-600 flex items-center justify-center group-hover:bg-green-600 group-hover:text-white transition-all duration-300 border border-green-100/50">
                    <i data-lucide="banknote" class="w-6 h-6"></i>
                </div>
                <div class="text-right">
                    <span class="text-[9px] uppercase font-black text-green-600 tracking-widest px-2.5 py-1 bg-green-50 rounded border border-green-100/50">{{ __('Live Sales') }}</span>
                    <p class="text-2xl font-black text-gray-900 mt-2">৳{{ number_format($salesStats['sales_today']) }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm border-b pb-2 border-gray-100 bg-green-50 px-2 py-1 rounded">
                    <span class="text-green-950 font-black text-[11px] uppercase tracking-wider">In Chosen Period</span>
                    <span class="font-black text-green-700 text-[13px]">৳{{ number_format($salesStats['range_sales']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm border-b pb-2 border-gray-100">
                    <span class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">{{ __('Weekly Revenue') }}</span>
                    <span class="font-black text-green-600">৳{{ number_format($salesStats['sales_weekly']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-500 font-bold text-[11px] uppercase tracking-wider">{{ __('Total Revenue') }}</span>
                    <span class="font-black text-gray-900">৳{{ number_format($salesStats['total_sales']) }}</span>
                </div>
            </div>
        </div>

        <!-- Orders Card -->
        <div class="p-6 rounded shadow-sm border border-gray-800 hover:shadow transition-all duration-300 group relative overflow-hidden text-white bg-gradient-to-br from-[#111827] to-[#1f2937]">
            <div class="flex items-center justify-between mb-6 relative">
                <div class="w-14 h-14 rounded bg-white/10 text-orange-400 flex items-center justify-center group-hover:bg-orange-500 group-hover:text-white transition-all duration-300 border border-white/5">
                    <i data-lucide="shopping-bag" class="w-6 h-6"></i>
                </div>
                <div class="text-right">
                    <span class="text-[9px] uppercase font-black text-orange-400 tracking-widest px-2.5 py-1 bg-white/10 rounded border border-white/10">{{ __('Performance') }}</span>
                    <p class="text-2xl font-black mt-2">{{ number_format($salesStats['total_orders']) }}</p>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm border-b border-white/10 pb-2 bg-white/5 px-2 py-1 rounded">
                    <span class="text-orange-400 font-black text-[11px] uppercase tracking-wider">In Chosen Period</span>
                    <span class="font-black text-orange-300 text-[13px]">{{ number_format($salesStats['range_orders']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm border-b border-white/10 pb-2">
                    <span class="text-gray-400 font-bold text-[11px] uppercase tracking-wider">{{ __('Orders Today') }}</span>
                    <span class="font-black text-white">{{ number_format($salesStats['orders_today']) }}</span>
                </div>
                <div class="flex justify-between items-center text-sm">
                    <span class="text-gray-400 font-bold text-[11px] uppercase tracking-wider">{{ __('Total Orders') }}</span>
                    <span class="font-black text-white">{{ number_format($salesStats['total_orders']) }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Visitor Chart Card (Unified Borders & Shadow) -->
    <div class="bg-white p-6 sm:p-8 rounded shadow-sm border border-gray-200 mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest flex items-center gap-2">
                <i data-lucide="bar-chart-3" class="w-4 h-4 text-[#FF6A00]"></i> Traffic Trends (Last 30 Days)
            </h3>
            <div class="flex items-center gap-4 text-[10px] font-black uppercase tracking-wider text-gray-400">
                <div class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 bg-[#FF6A00] rounded-full"></span> Unique Visitors</div>
            </div>
        </div>
        <div class="relative h-[350px] w-full">
            <canvas id="visitorChart"></canvas>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    const visCtx = document.getElementById('visitorChart').getContext('2d');
    const visData = @json($visitorChartData);
    
    const gradient = visCtx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, '#FF6A00');
    gradient.addColorStop(1, '#FFAC71');

    new Chart(visCtx, {
        type: 'bar',
        data: {
            labels: visData.map(d => d.day),
            datasets: [{
                label: 'Unique Visitors',
                data: visData.map(d => d.count),
                backgroundColor: gradient,
                hoverBackgroundColor: '#FF7A1A',
                borderRadius: 4,
                barThickness: 'flex',
                maxBarThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { 
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#111827',
                    padding: 12,
                    titleFont: { size: 13, weight: 'bold' },
                    bodyFont: { size: 12 },
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Visitors: ' + context.raw.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { 
                        color: '#f3f4f6',
                        drawBorder: false
                    }, 
                    ticks: { 
                        stepSize: 1, 
                        color: '#9ca3af',
                        font: { size: 11 }
                    } 
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { 
                        color: '#9ca3af',
                        font: { size: 10 },
                        autoSkip: true,
                        maxRotation: 0
                    } 
                }
            }
        }
    });
    
    // Real-time Live Visitor update
    (function() {
        async function updateLiveVisitors() {
            try {
                const response = await fetch('{{ route("admin.stats-ping") }}');
                const data = await response.json();
                if (data.live_visitors !== undefined) {
                    const el = document.getElementById('live-visitor-count');
                    if (el) el.innerText = data.live_visitors.toLocaleString();
                }
            } catch (e) { console.error('Live sync error'); }
        }
        setInterval(updateLiveVisitors, 10000); // 10 seconds
    })();
</script>
@endpush
