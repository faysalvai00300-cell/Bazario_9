@extends('layouts.admin')
@section('title', 'Products Management')
@section('content')

    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-3 rounded shadow-sm border border-gray-300">
            <div class="flex flex-wrap xl:flex-nowrap items-center justify-between gap-4">
                
                {{-- Left: Title + Filters --}}
                <div class="flex items-center gap-4 flex-1 overflow-x-auto no-scrollbar">
                    <h3 class="text-[13px] font-black text-gray-800 flex items-center gap-1.5 uppercase tracking-wide shrink-0 hidden 2xl:flex">
                        <i data-lucide="package" class="w-4 h-4 text-indigo-500"></i>
                        <span>Products</span>
                        <span class="text-[9px] font-bold bg-indigo-50 text-indigo-600 px-1.5 py-0.5 rounded ml-1">{{ $products->total() }}</span>
                    </h3>
                    
                    <form action="{{ route('admin.products.index') }}" method="GET" class="flex items-center gap-5 flex-1 min-w-max">
                        <!-- Search -->
                        <div class="relative group w-[150px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <div class="absolute inset-y-0 right-0 pr-2 flex items-center pointer-events-none">
                                <i data-lucide="search" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..." style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important;"
                                class="w-full h-[34px] rounded pl-3 pr-8 text-[13px] text-gray-700 focus:outline-none focus:ring-0">
                        </div>

                        <!-- Category Page -->
                        <div class="relative w-[130px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="target_page" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">Category Pages</option>
                                <option value="1" {{ request('target_page') == '1' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Page 1</option>
                                <option value="2" {{ request('target_page') == '2' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Page 2</option>
                                <option value="3" {{ request('target_page') == '3' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Page 3</option>
                                <option value="4" {{ request('target_page') == '4' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Page 4</option>
                                <option value="5" {{ request('target_page') == '5' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Page 5</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Category -->
                        <div class="relative w-[125px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="category_id" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="relative w-[100px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="status" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Active</option>
                                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Inactive</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Stock Status -->
                        <div class="relative w-[100px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="stock_status" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">Stock</option>
                                <option value="instock" {{ request('stock_status') == 'instock' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">In Stock</option>
                                <option value="lowstock" {{ request('stock_status') == 'lowstock' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Low Stock</option>
                                <option value="outofstock" {{ request('stock_status') == 'outofstock' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Out</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Type Flags -->
                        <div class="relative w-[100px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="type" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="" style="background-color: #ffffff; color: #374151;">Types</option>
                                <option value="new" {{ request('type') == 'new' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">New</option>
                                <option value="featured" {{ request('type') == 'featured' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Featured</option>
                                <option value="top_sell" {{ request('type') == 'top_sell' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Top Sell</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center px-2 pointer-events-none">
                                <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400"></i>
                            </div>
                        </div>

                        <!-- Sorting -->
                        <div class="relative w-[105px] shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <select name="sort" onchange="this.form.submit()" style="border: 0px !important; background-color: #f1f5f9 !important; -webkit-appearance: none; -moz-appearance: none; appearance: none; outline: none !important; box-shadow: none !important;" class="w-full h-[34px] pl-2.5 pr-7 text-[12px] text-gray-700 font-medium focus:outline-none focus:ring-0 cursor-pointer">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Latest</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Lowest</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }} style="background-color: #ffffff; color: #374151;">Highest</option>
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
                            <a href="{{ route('admin.products.index') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-600 w-9 h-9 rounded transition-all flex items-center justify-center border border-slate-200 shadow-sm" title="Clear Filters">
                                <i data-lucide="rotate-ccw" class="w-4.5 h-4.5"></i>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-3 shrink-0 border-l border-gray-100 pl-4 ml-auto">
                    <span class="text-[10px] text-gray-400 font-black uppercase tracking-widest hidden xl:block mr-1">Actions:</span>
                    <button type="button" id="bulk-delete-btn" onclick="confirmBulkDelete()" disabled
                        class="px-5 py-2.5 bg-[#e11d48] text-white rounded text-sm font-bold flex items-center gap-2 hover:bg-rose-700 transition shadow-sm opacity-50 cursor-not-allowed relative">
                        <i data-lucide="trash-2" class="w-4.5 h-4.5"></i> Delete
                        <span id="selected-count" class="hidden absolute -top-2 -right-2 bg-rose-600 text-white text-[9px] font-black w-4.5 h-4.5 rounded flex items-center justify-center shadow-sm">0</span>
                    </button>
                    <a href="{{ route('admin.products.create') }}"
                        class="px-5 py-2.5 bg-[#4f46e5] text-white rounded text-sm font-bold flex items-center gap-2 hover:bg-indigo-700 transition shadow-sm whitespace-nowrap">
                        <i data-lucide="plus" class="w-4.5 h-4.5 text-white"></i> Add Product
                    </a>
                </div>

            </div>
        </div>
    </div>

    <form id="bulk-delete-form" action="{{ route('admin.products.bulk-delete') }}" method="POST" class="hidden">
        @csrf
    </form>

    <div class="bg-white rounded border border-gray-300 shadow-sm overflow-hidden" x-data="{
        toggleStatus(id, field, el) {
            const originalBg = el.className;
            // Visual feedback - opacity during request
            el.style.opacity = '0.5';
            
            fetch(`${window.location.origin}/admin/products/${id}/toggle-status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ field: field })
            })
            .then(res => {
                if (!res.ok) throw new Error('Server returned ' + res.status);
                return res.json();
            })
            .then(data => {
                el.style.opacity = '1';
                if (data.success) {
                    if (data.value) {
                        el.classList.remove('bg-gray-200');
                        el.classList.add('bg-green-500');
                        el.querySelector('.toggle-dot').style.transform = 'translateX(100%)';
                    } else {
                        el.classList.remove('bg-green-500');
                        el.classList.add('bg-gray-200');
                        el.querySelector('.toggle-dot').style.transform = 'translateX(0)';
                    }
                } else {
                    console.error('Toggle failed:', data.message);
                    alert('Error: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(err => {
                el.style.opacity = '1';
                console.error('Fetch error:', err);
                alert('Connection error. Please try again.');
            });
        }
    }">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-gray-600 min-w-[1000px]">
                <thead class="bg-gray-50 text-[10px] uppercase text-gray-400 font-black tracking-widest border-b border-gray-100">
                    <tr>
                        <th class="px-4 py-4 w-10 text-center">
                            <input type="checkbox" id="select-all" class="rounded border-gray-300 text-orange-500 focus:ring-orange-500 cursor-pointer">
                        </th>
                        <th class="px-4 py-4">Product</th>
                        <th class="px-4 py-4">Category</th>
                        <th class="px-4 py-4">Price</th>
                        <th class="px-4 py-4 text-center">Stock</th>
                        <th class="px-4 py-4 text-center">New</th>
                        <th class="px-4 py-4 text-center">Featured</th>
                        <th class="px-4 py-4 text-center">Top Sell</th>
                        <th class="px-4 py-4 text-center">Status</th>
                        <th class="px-4 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 text-center">
                                <input type="checkbox" name="product_ids[]" value="{{ $product->id }}" class="product-checkbox rounded border-gray-300 text-orange-500 focus:ring-orange-500 cursor-pointer">
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $product->thumbnail_url }}" class="w-10 h-10 rounded object-cover bg-gray-50 border border-gray-200">
                                    <div class="min-w-0">
                                        <div class="font-bold text-gray-900 truncate max-w-[200px]">{{ $product->name }}</div>
                                        <div class="text-[10px] text-gray-400 mt-0.5 truncate">{{ $product->sku }} | {{ $product->brand }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5 max-w-[150px]">
                                    @if($product->category)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider shrink-0" style="background: {{ $product->category->color }}15; color: {{ $product->category->color }}">
                                            {{ $product->category->name }}
                                        </span>
                                    @endif
                                    @foreach($product->linkedCategories as $linkedCat)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border border-dashed shrink-0" style="border-color: {{ $linkedCat->color }}; color: {{ $linkedCat->color }}; background: {{ $linkedCat->color }}08" title="Linked Category">
                                            {{ $linkedCat->name }}
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="font-bold text-gray-900">৳{{ number_format($product->effective_price) }}</div>
                                @if($product->effective_price < $product->price)
                                    <div class="text-[11px] text-gray-400 line-through">৳{{ number_format($product->price) }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-center">
                                @if($product->stock > 10)
                                    <span class="text-green-600 font-black text-[12px]">{{ $product->stock }}</span>
                                @elseif($product->stock > 0)
                                    <span class="text-orange-500 font-black text-[12px]">{{ $product->stock }}</span>
                                @else
                                    <span class="text-red-500 font-black text-[12px] uppercase">Out</span>
                                @endif
                            </td>
                            
                            <!-- Toggle Columns -->
                            @foreach(['is_new', 'is_featured', 'is_top_sell', 'is_active'] as $field)
                            <td class="px-4 py-4 text-center">
                                <button @click="toggleStatus('{{ $product->id }}', '{{ $field }}', $el)" 
                                    class="w-8 h-4 rounded-full relative transition-colors duration-200 focus:outline-none {{ $product->$field ? 'bg-green-500' : 'bg-gray-200' }}">
                                    <div class="toggle-dot absolute top-0.5 left-0.5 w-3 h-3 bg-white rounded-full transition-transform duration-200" 
                                        style="transform: {{ $product->$field ? 'translateX(100%)' : 'translateX(0)' }}"></div>
                                </button>
                            </td>
                            @endforeach

                            <td class="px-4 py-4 text-right">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="w-8 h-8 flex items-center justify-center text-white transition shadow-sm" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Edit">
                                        <i data-lucide="edit" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                    </a>
                                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Are you sure?')">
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
        <div class="p-4 border-t border-gray-100">
            {{ $products->links() }}
        </div>
    </div>

@endsection

@push('scripts')
<script>
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.product-checkbox');
    const bulkDeleteBtn = document.getElementById('bulk-delete-btn');
    const selectedCount = document.getElementById('selected-count');
    const bulkDeleteForm = document.getElementById('bulk-delete-form');

    function updateBulkDeleteVisibility() {
        const checkedCount = document.querySelectorAll('.product-checkbox:checked').length;
        if (checkedCount > 0) {
            bulkDeleteBtn.disabled = false;
            bulkDeleteBtn.classList.remove('bg-gray-100', 'text-gray-400', 'border-gray-200', 'cursor-not-allowed');
            bulkDeleteBtn.classList.add('bg-red-600', 'text-white', 'border-red-600', 'shadow-lg', 'shadow-red-500/20');
            selectedCount.textContent = checkedCount;
            selectedCount.classList.remove('hidden');
        } else {
            bulkDeleteBtn.disabled = true;
            bulkDeleteBtn.classList.add('bg-gray-100', 'text-gray-400', 'border-gray-200', 'cursor-not-allowed');
            bulkDeleteBtn.classList.remove('bg-red-600', 'text-white', 'border-red-600', 'shadow-lg', 'shadow-red-500/20');
            selectedCount.textContent = '0';
            selectedCount.classList.add('hidden');
        }
    }

    selectAll.addEventListener('change', function () {
        checkboxes.forEach(cb => cb.checked = selectAll.checked);
        updateBulkDeleteVisibility();
    });

    checkboxes.forEach(cb => cb.addEventListener('change', updateBulkDeleteVisibility));

    function confirmBulkDelete() {
        if (confirm('Delete ' + document.querySelectorAll('.product-checkbox:checked').length + ' products?')) {
            const checkedIds = Array.from(document.querySelectorAll('.product-checkbox:checked')).map(cb => cb.value);
            bulkDeleteForm.querySelectorAll('input[name="ids[]"]').forEach(el => el.remove());
            checkedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'ids[]'; input.value = id;
                bulkDeleteForm.appendChild(input);
            });
            bulkDeleteForm.submit();
        }
    }
</script>
@endpush