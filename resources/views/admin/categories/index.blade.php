@extends('layouts.admin')
@section('title', 'Categories Management')
@section('content')

    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-3 rounded shadow-sm border border-gray-300">
            <div class="flex flex-wrap xl:flex-nowrap items-center justify-between gap-4">
                
                {{-- Left: Title + Filters --}}
                <div class="flex items-center gap-4 flex-1 overflow-x-auto no-scrollbar">
                    <h3 class="text-[13px] font-black text-gray-800 flex items-center gap-1.5 uppercase tracking-wide shrink-0 hidden 2xl:flex">
                        <i data-lucide="folder" class="w-4 h-4 text-indigo-500"></i>
                        <span>Categories</span>
                        <span class="text-[9px] font-bold bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded ml-1">{{ $categories->count() }}</span>
                    </h3>
                    
                    <form action="{{ route('admin.categories.index') }}" method="GET" class="flex items-center gap-5 flex-1 min-w-max">
                        @if(request()->has('target_page'))
                            <input type="hidden" name="target_page" value="{{ request('target_page') }}">
                        @endif

                        <!-- Search -->
                        <div class="relative group w-[180px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important;"
                                class="w-full h-[34px] rounded pl-3 pr-8 text-[13px] text-gray-700 focus:outline-none focus:ring-0">
                        </div>

                        <!-- Target Gender Selector -->
                        <div class="relative w-[130px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="gender" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">All Genders</option>
                                <option value="Men" {{ request('gender') == 'Men' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Men</option>
                                <option value="Women" {{ request('gender') == 'Women' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Women</option>
                                <option value="Kids" {{ request('gender') == 'Kids' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Kids</option>
                                <option value="Sports" {{ request('gender') == 'Sports' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Sports</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Status Selector -->
                        <div class="relative w-[120px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="status" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Inactive</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white w-9 h-9 rounded transition-all flex items-center justify-center shadow-sm" title="Apply Filters">
                                <i data-lucide="filter" class="w-4.5 h-4.5"></i>
                            </button>
                            @if(request()->anyFilled(['search', 'gender', 'status']))
                                <a href="{{ route('admin.categories.index', request()->has('target_page') ? ['target_page' => request('target_page')] : []) }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 w-9 h-9 rounded transition-all flex items-center justify-center border border-slate-200 shadow-sm" title="Clear Filters">
                                    <i data-lucide="rotate-ccw" class="w-4.5 h-4.5"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-3 shrink-0 border-l border-gray-100 pl-4 ml-auto">
                    <a href="{{ route('admin.categories.create', request()->has('target_page') ? ['target_page' => request('target_page')] : []) }}"
                        class="px-5 py-2.5 bg-[#4f46e5] text-white rounded text-sm font-bold flex items-center gap-2 hover:bg-indigo-700 transition shadow-sm whitespace-nowrap">
                        <i data-lucide="plus" class="w-4.5 h-4.5 text-white"></i> Add Category
                    </a>
                </div>

            </div>
        </div>
    </div>

    <div class="bg-white rounded border border-gray-300 shadow-sm overflow-hidden dark:bg-gray-800 dark:border-gray-700">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600 min-w-[800px] dark:text-gray-300">
                <thead class="bg-gray-50 text-[10px] uppercase text-gray-400 font-black tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-4 w-16">Image</th>
                        <th class="px-4 py-4">Category</th>
                        <th class="px-4 py-4">Products</th>
                        <th class="px-4 py-4">Homepage Position</th>
                        <th class="px-4 py-4">Sort Order</th>
                        <th class="px-4 py-4">Gender</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors dark:hover:bg-gray-700/50">
                            <td class="px-4 py-4">
                                <img src="{{ $category->image_url }}" class="w-10 h-10 rounded object-cover bg-gray-50 border border-gray-200 shadow-sm" alt="{{ $category->name }}">
                            </td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider" style="background: {{ $category->color }}15; color: {{ $category->color }}">
                                    {{ $category->name }}
                                </span>
                            </td>
                            <td class="px-4 py-4 font-bold text-gray-700 dark:text-gray-300">{{ $category->products_count }}</td>
                            <td class="px-4 py-4">
                                @if($category->target_page)
                                    <span class="text-[10px] font-bold px-2 py-0.5 bg-blue-50 text-blue-600 border border-blue-100 rounded dark:bg-blue-900/20 dark:text-blue-400">
                                        Page {{ $category->target_page }} : Box {{ $category->target_box }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">None</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-gray-500">{{ $category->sort_order }}</td>
                            <td class="px-4 py-4">
                                @if($category->target_gender && is_array($category->target_gender))
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($category->target_gender as $g)
                                            <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded">
                                                {{ $g }}
                                            </span>
                                        @endforeach
                                    </div>
                                @elseif($category->target_gender)
                                     <span class="text-[9px] font-extrabold uppercase px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded">
                                        {{ $category->target_gender }}
                                    </span>
                                @else
                                    <span class="text-gray-300">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $category->is_active ? 'bg-green-500/10 text-green-600 border border-green-200' : 'bg-rose-500/10 text-rose-600 border border-rose-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $category->is_active ? 'bg-green-500' : 'bg-rose-500' }}"></span>
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.categories.edit', $category) }}" class="w-8 h-8 flex items-center justify-center text-white transition shadow-sm" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                    </a>
                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="w-8 h-8 flex items-center justify-center text-white transition shadow-sm border-none cursor-pointer" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;" title="Delete">
                                            <i data-lucide="trash-2" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
