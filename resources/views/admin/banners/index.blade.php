@extends('layouts.admin')
@section('title', 'Banners Management')
@section('content')

    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 shadow-sm border border-gray-100" style="border-radius: 4px !important;">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap items-center gap-4">
                    <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                        <i data-lucide="image" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                    </div>
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Hero Slider Banners</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" style="border-radius: 4px !important;" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>
                
                <div class="flex items-center gap-5">
                    <a href="{{ route('admin.banners.create') }}" class="px-5 py-1.5 bg-[#e11d48] text-white text-[12px] font-bold flex items-center gap-1.5 hover:bg-rose-700 transition shadow-sm border-none cursor-pointer" style="border-radius: 4px !important;">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add Hero Banner
                    </a>
                </div>
            </div>
        </div>
    </div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    @foreach($banners as $banner)
    <div class="bg-white border border-slate-200 shadow-sm hover:shadow-md transition-all duration-300 flex flex-col group p-4 gap-4 dark:bg-gray-800 dark:border-gray-700" style="border-radius: 4px !important;">
        
        <!-- Banner Image Preview in Admin -->
        <div class="relative w-full h-40 overflow-hidden bg-gray-100 dark:bg-gray-900 border border-slate-200 dark:border-slate-700/50 group-hover:border-[#FF6A00]/50 transition-all duration-300" style="border-radius: 4px !important;">
            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-black/40 flex flex-col justify-center p-6 text-white">
                <h3 class="text-xl font-black mb-1 leading-tight">{{ $banner->title }}</h3>
            </div>

            <div class="absolute top-2 right-2 flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <a href="{{ route('admin.banners.edit', $banner) }}" class="p-2 text-white shadow-md hover:bg-blue-600 transition duration-200 cursor-pointer" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Edit Banner">
                    <i data-lucide="edit-3" class="w-4 h-4" style="color: #ffffff !important;"></i>
                </a>
                <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" onsubmit="return confirm('Delete this banner?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-2 text-white shadow-md hover:bg-red-600 transition duration-200 cursor-pointer" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;" title="Delete Banner">
                        <i data-lucide="trash-2" class="w-4 h-4" style="color: #ffffff !important;"></i>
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
                <div class="h-4 w-px bg-gray-200 dark:bg-gray-700"></div>
                <div class="flex items-center gap-3 text-gray-500 dark:text-gray-400">
                    <i data-lucide="monitor" class="w-4 h-4 {{ $banner->show_on_desktop ? 'text-blue-500' : 'opacity-20' }}" title="Show on PC"></i>
                    <i data-lucide="smartphone" class="w-4 h-4 {{ $banner->show_on_mobile ? 'text-blue-500' : 'opacity-20' }}" title="Show on Mobile"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @if($banners->isEmpty())
    <div class="col-span-full bg-white border border-gray-100 p-12 text-center text-gray-500 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-400" style="border-radius: 4px !important;">
        No banners added yet.
    </div>
    @endif
</div>

@endsection
