@extends('layouts.admin')
@section('title', 'Middle Banners Management')
@section('content')

    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-3 rounded shadow-sm border border-gray-300" style="border-radius: 4px !important;">
            <div class="flex flex-wrap xl:flex-nowrap items-center justify-between gap-4">
                
                {{-- Left: Title + Filters --}}
                <div class="flex items-center gap-4 flex-1 overflow-x-auto no-scrollbar">
                    <h3 class="text-[12px] font-black text-gray-800 flex items-center gap-1.5 uppercase tracking-wide shrink-0 mr-2">
                        <i data-lucide="image" class="w-4 h-4 text-rose-500"></i>
                        <span>Banners</span>
                        <span class="text-[9px] font-bold bg-rose-50 text-rose-600 px-1.5 py-0.5 rounded ml-1">{{ $banners->count() }}</span>
                    </h3>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer shrink-0" title="Reload Page" style="border-radius: 4px !important;">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>

                    <form action="{{ route('admin.middle-banners.index') }}" method="GET" class="flex items-center gap-4 flex-1 min-w-max">
                        <!-- Search -->
                        <div class="relative group w-[180px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-rose-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important;">
                            <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important;"
                                class="w-full h-[34px] rounded pl-3 pr-8 text-[13px] text-gray-700 focus:outline-none focus:ring-0">
                        </div>

                        <!-- Device Selector -->
                        <div class="relative w-[130px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-rose-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important;">
                            <select name="device" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">All Devices</option>
                                <option value="pc" {{ request('device') == 'pc' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Show on PC</option>
                                <option value="mobile" {{ request('device') == 'mobile' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Show on Mobile</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Status Selector -->
                        <div class="relative w-[120px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-rose-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important;">
                            <select name="status" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Active</option>
                                <option value="hidden" {{ request('status') == 'hidden' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Hidden</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit" class="bg-rose-600 hover:bg-rose-700 text-white w-9 h-9 rounded transition-all flex items-center justify-center shadow-sm cursor-pointer border-none" title="Apply Filters" style="border-radius: 4px !important;">
                                <i data-lucide="filter" class="w-4 h-4"></i>
                            </button>
                            @if(request()->anyFilled(['search', 'device', 'status']))
                                <a href="{{ route('admin.middle-banners.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 w-9 h-9 rounded transition-all flex items-center justify-center border border-slate-200 shadow-sm cursor-pointer" title="Clear Filters" style="border-radius: 4px !important; text-decoration: none;">
                                    <i data-lucide="rotate-ccw" class="w-4 h-4"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-3 shrink-0 border-l border-gray-100 pl-4 ml-auto">
                    <div class="px-3 py-1.5 bg-rose-50 text-[9px] font-black uppercase tracking-widest text-rose-600 rounded-sm border border-rose-100 hidden xl:block">
                        HOMEPAGE CAMPAIGN DISPLAY
                    </div>
                    <a href="{{ route('admin.middle-banners.create') }}" class="px-5 py-2 bg-[#e11d48] text-white rounded text-sm font-bold flex items-center gap-1.5 hover:bg-rose-700 transition shadow-sm border-none cursor-pointer" style="border-radius: 4px !important; text-decoration: none;">
                        <i data-lucide="plus" class="w-4 h-4 text-white"></i> Add Middle Banner
                    </a>
                </div>

            </div>
        </div>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach($banners as $banner)
    <div class="bg-white rounded border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group p-4 gap-4 dark:bg-gray-800 dark:border-gray-700">
        
        <!-- Banner Image Preview  -->
        <div class="relative w-full h-40 rounded overflow-hidden bg-gray-100 dark:bg-gray-900 border border-slate-200 dark:border-slate-700/50 group-hover:border-[#FF6A00]/50 transition-all duration-300">
            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex flex-col justify-center p-6 text-white">
                @if($banner->badge_text)
                <span class="bg-[#FF6A00] text-white text-[10px] font-bold px-2 py-0.5 rounded-full uppercase tracking-widest mb-1 inline-block w-fit">{{ $banner->badge_text }}</span>
                @endif
                <h3 class="text-xl font-black mb-1 leading-tight">{!! $banner->title !!}</h3>
            </div>

            <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.middle-banners.edit', $banner) }}" class="p-2 bg-white text-blue-600 rounded shadow-md hover:bg-blue-50 dark:bg-gray-900 dark:text-blue-400 dark:hover:bg-gray-800">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                </a>
                <form action="{{ route('admin.middle-banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 bg-white text-red-600 rounded shadow-md hover:bg-red-50 dark:bg-gray-900 dark:text-red-400 dark:hover:bg-gray-800">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="flex items-center justify-between text-sm">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-1.5 font-medium {{ $banner->is_active ? 'text-green-600' : 'text-red-500' }} dark:{{ $banner->is_active ? 'text-green-400' : 'text-red-400' }}">
                    <span class="w-2 h-2 rounded-full {{ $banner->is_active ? 'bg-green-500' : 'bg-red-500' }}"></span>
                    {{ $banner->is_active ? 'Active' : 'Hidden' }}
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @if($banners->isEmpty())
    <div class="col-span-full bg-white rounded-2xl border border-gray-100 p-12 text-center text-gray-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400">
        No middle banners added yet.
    </div>
    @endif
</div>

@endsection
