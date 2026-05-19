@extends('layouts.admin')
@section('title', 'IP Blocking Management')
@section('content')

<div class="min-h-screen bg-[#f5f6f8] -m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8" x-data="{}">
    
    <!-- Sticky Top Actions & Search Header (All Orders Style) -->
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap items-center gap-5">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                    
                    <span class="text-xs font-black text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-red-600 rounded-full animate-pulse"></span>
                        Firewall & IP Shield
                    </span>
                </div>
                
                <div class="flex items-center gap-5">
                    <form action="{{ route('admin.ip-blocks.index') }}" method="GET">
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                x-on:input.debounce.500ms="$el.form.submit()"
                                placeholder="Search IP or Reason..." 
                                class="border border-gray-200 rounded pl-4 pr-10 py-1.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/20 w-80 transition-all">
                            <i data-lucide="search" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Layout Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mt-6">
        
        <!-- Left Side: Block Form Card (Settings Accent Style) -->
        <div class="lg:col-span-1">
            <div class="bg-white border border-gray-200 border-t-4 border-t-[#e11d48] rounded shadow-sm p-6 space-y-6">
                <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest flex items-center gap-2.5 pb-3 border-b border-gray-100">
                    <div class="w-8 h-8 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #e11d48 !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="shield-alert" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                    </div>
                    Block New IP Address
                </h3>
                
                <form action="{{ route('admin.ip-blocks.store') }}" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-500 mb-2 tracking-widest">IP Address</label>
                        <input type="text" name="ip_address" required placeholder="e.g., 192.168.1.1" 
                            class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all">
                        @error('ip_address') <p class="text-red-500 text-xs mt-2 font-medium">{{ $message }}</p> @enderror
                    </div>
                    
                    <div>
                        <label class="block text-[10px] font-black uppercase text-gray-500 mb-2 tracking-widest">Reason (Optional)</label>
                        <textarea name="reason" placeholder="e.g., Spamming or malicious activity" 
                            class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-red-500/20 transition-all h-32"></textarea>
                    </div>

                    <button type="submit" class="w-full bg-[#e11d48] hover:bg-rose-700 text-white font-bold py-2.5 rounded text-[12px] uppercase tracking-wider transition-all flex items-center justify-center gap-2 shadow-md cursor-pointer border-none">
                        <i data-lucide="lock" class="w-4 h-4"></i> Confirm & Block IP
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Side: Blocked List Table Card (All Orders Style) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
                
                <!-- Card Header -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50/50 flex items-center justify-between">
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #475569 !important; border: none !important; border-radius: 4px !important;">
                            <i data-lucide="shield-x" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                        </div>
                        Currently Blocked Addresses
                    </h3>
                    <span class="px-2.5 py-0.5 bg-red-50 border border-red-200 text-red-600 text-[10px] font-black rounded-full uppercase tracking-tighter shadow-sm">
                        {{ count($blockedIps) }} Active
                    </span>
                </div>
                
                <!-- Table View -->
                <div class="overflow-x-auto custom-scrollbar">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-200">
                            <tr class="border-b border-gray-300">
                                <th class="px-6 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">IP ADDRESS</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">REASON</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">DATE BLOCKED</th>
                                <th class="px-6 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 text-right pr-10">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse($blockedIps as $block)
                            <tr class="hover:bg-indigo-50/50 even:bg-gray-50 border-b-2 border-gray-200 transition-colors group">
                                <td class="px-6 py-6 font-mono font-bold text-gray-900 text-xs">
                                    {{ $block->ip_address }}
                                </td>
                                <td class="px-6 py-6 text-xs text-gray-600 font-semibold">
                                    {{ $block->reason ?: 'No reason provided' }}
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center gap-1.5 text-gray-900">
                                        <i data-lucide="calendar" class="w-3.5 h-3.5 text-indigo-500"></i>
                                        <span class="text-[11px] font-black tracking-tighter">{{ $block->created_at->format('d M, Y') }}</span>
                                    </div>
                                    <div class="text-[10px] text-gray-400 font-bold pl-5">{{ $block->created_at->format('h:i A') }}</div>
                                </td>
                                <td class="px-6 py-6 text-right pr-10">
                                    <form action="{{ route('admin.ip-blocks.destroy', $block) }}" method="POST" onsubmit="return confirm('Allow this IP again?')" class="inline-block">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 rounded bg-green-50 text-green-600 flex items-center justify-center hover:bg-green-600 hover:text-white transition shadow-sm border-none cursor-pointer" title="Unblock IP">
                                            <i data-lucide="unlock" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-16 text-center">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <div class="w-12 h-12 text-white rounded-full flex items-center justify-center shadow-md relative z-10" style="border-radius: 50% !important; background-color: #10b981 !important; border: none !important;">
                                            <i data-lucide="shield-check" class="w-6 h-6" style="color: #ffffff !important;"></i>
                                        </div>
                                        <p class="text-sm font-bold text-gray-900">Security status clear</p>
                                        <p class="text-xs text-gray-400 italic font-medium">No IP addresses currently blocked.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination Control -->
                @if($blockedIps->hasPages())
                <div class="p-6 bg-gray-50 border-t border-gray-150 flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-xs text-gray-400 font-medium">
                        Showing {{ $blockedIps->firstItem() }} to {{ $blockedIps->lastItem() }} of {{ $blockedIps->total() }} blocked IPs
                    </div>
                    <div class="pagination-custom">
                        {{ $blockedIps->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .pagination-custom nav { display: flex; gap: 0.25rem; }
</style>

@endsection
