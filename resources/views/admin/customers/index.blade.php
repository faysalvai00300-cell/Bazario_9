@extends('layouts.admin')
@section('title', 'Customers List')
@section('content')

<div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
    <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
        <div class="flex flex-wrap items-center justify-between gap-6">
            <div class="flex flex-wrap items-center gap-5">
                <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Customers ({{ $customers->total() }})</h2>
                
                <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100" title="Reload Page">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </button>
            </div>
            
            <div class="flex items-center gap-5">
                <form action="{{ route('admin.customers.index') }}" method="GET">
                    <div class="relative w-80 shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                        <input type="text" name="search" value="{{ request('search') }}" 
                            placeholder="Search Customers..." 
                            style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important;"
                            class="w-full h-[34px] rounded pl-4 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-0">
                        <i data-lucide="search" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse min-w-[1200px]">
            <thead class="bg-gray-200">
                <tr class="border-b border-gray-300">
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">CUSTOMER NAME</th>
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">EMAIL / PHONE</th>
                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">JOINED AT</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">LAST IP</th>
                    <th class="px-4 py-4 text-center text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">TOTAL ORDERS</th>
                    <th class="px-4 py-4 text-right pr-12 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">ACTIONS</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @foreach($customers as $customer)
                <tr class="hover:bg-indigo-50/50 even:bg-gray-50 border-b border-gray-200 transition-colors group">
                    <td class="px-4 py-6">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded bg-orange-100 text-orange-600 font-bold flex items-center justify-center text-sm flex-shrink-0">
                                <i data-lucide="user" class="w-5 h-5"></i>
                            </div>
                            <span class="font-bold text-gray-900 text-[13px]">{{ $customer->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-6">
                        <div class="flex flex-col">
                            <span class="text-[13px] font-black text-gray-900">{{ $customer->email ?? 'N/A' }}</span>
                            <span class="text-[11px] text-gray-500 font-bold">{{ $customer->phone ?? 'N/A' }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-6">
                        <div class="flex items-center gap-1.5 text-gray-900">
                            <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-500"></i>
                            <span class="text-[12px] font-black tracking-tighter">{{ $customer->created_at->format('d M, Y') }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-6 text-center">
                        @if($customer->last_ip)
                            <span class="font-mono text-[10px] bg-gray-50 px-2 py-1 rounded border border-gray-200">{{ $customer->last_ip }}</span>
                        @else
                            <span class="text-gray-300">-</span>
                        @endif
                    </td>
                    <td class="px-4 py-6 text-center">
                        <span class="text-[14px] font-black text-indigo-600">{{ $customer->orders_count }}</span>
                    </td>
                    <td class="px-4 py-6 text-right pr-8">
                        <div class="flex justify-end gap-2">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm border border-blue-100" title="View Order History">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('⚠️ Are you sure you want to delete this customer? This action cannot be undone.')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-8 h-8 rounded bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if(isset($guestResults) && $guestResults->isNotEmpty())
                    <tr class="bg-gray-100">
                        <td colspan="6" class="px-4 py-3 text-[10px] font-black text-gray-400 uppercase tracking-widest">Guest Customers (No Account Found)</td>
                    </tr>
                    @foreach($guestResults as $guest)
                    <tr class="hover:bg-indigo-50/50 border-b border-gray-200 transition-colors border-l-4 border-orange-400">
                        <td class="px-4 py-6">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded bg-gray-100 text-gray-400 font-bold flex items-center justify-center text-sm flex-shrink-0">
                                    <i data-lucide="user-minus" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <span class="font-bold text-gray-600 text-[13px]">{{ $guest->name }}</span>
                                    <span class="ml-2 px-1.5 py-0.5 bg-gray-100 text-gray-500 text-[8px] rounded uppercase font-black">Guest</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-6">
                            <span class="text-[13px] font-black text-gray-900">{{ $guest->phone }}</span>
                        </td>
                        <td class="px-4 py-6">
                            <div class="flex items-center gap-1.5 text-gray-400">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                <span class="text-[12px] font-black tracking-tighter">{{ $guest->created_at->format('d M, Y') }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-6 text-center">
                            <span class="text-gray-300">-</span>
                        </td>
                        <td class="px-4 py-6 text-center">
                            <span class="text-[14px] font-black text-orange-600">{{ $guest->orders_count }}</span>
                        </td>
                        <td class="px-4 py-6 text-right pr-8">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.customers.show', 'guest') }}?phone={{ $guest->phone }}" class="w-8 h-8 rounded bg-orange-50 text-orange-600 flex items-center justify-center hover:bg-orange-600 hover:text-white transition shadow-sm border border-orange-100" title="View Guest History">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
    <div class="p-4 border-t border-gray-200">
        {{ $customers->links() }}
    </div>
</div>

@endsection
