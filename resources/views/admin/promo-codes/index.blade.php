@extends('layouts.admin')
@section('title', 'Promo Codes Management')
@section('content')

<!-- Alpine.js Page Wrapper with Modal State and Autorecovery on Validation Failure -->
<div x-data="{ 
    modal: {
        open: {{ $errors->any() ? 'true' : 'false' }},
        title: '{{ old('_method') === 'PUT' ? 'Edit Promo Code' : 'Create Promo Code' }}',
        action: '{{ old('_method') === 'PUT' ? route('admin.promo-codes.update', old('id', 0)) : route('admin.promo-codes.store') }}',
        method: '{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}',
        id: '{{ old('id') }}',
        code: '{{ old('code') }}',
        type: '{{ old('type', 'percentage') }}',
        value: '{{ old('value') }}',
        min_order: '{{ old('min_order') }}',
        max_discount: '{{ old('max_discount') }}',
        usage_limit: '{{ old('usage_limit') }}',
        expires_at: '{{ old('expires_at') }}',
        is_active: {{ old('is_active', 1) ? 'true' : 'false' }}
    },
    openCreate() {
        this.modal.open = true;
        this.modal.title = 'Create Promo Code';
        this.modal.action = '{{ route('admin.promo-codes.store') }}';
        this.modal.method = 'POST';
        this.modal.id = '';
        this.modal.code = '';
        this.modal.type = 'percentage';
        this.modal.value = '';
        this.modal.min_order = '';
        this.modal.max_discount = '';
        this.modal.usage_limit = '';
        this.modal.expires_at = '';
        this.modal.is_active = true;
    },
    openEdit(codeObj) {
        this.modal.open = true;
        this.modal.title = 'Edit Promo Code';
        this.modal.action = '/admin/promo-codes/' + codeObj.id;
        this.modal.method = 'PUT';
        this.modal.id = codeObj.id;
        this.modal.code = codeObj.code;
        this.modal.type = codeObj.type;
        this.modal.value = codeObj.value;
        this.modal.min_order = codeObj.min_order || '';
        this.modal.max_discount = codeObj.max_discount || '';
        this.modal.usage_limit = codeObj.usage_limit || '';
        this.modal.expires_at = codeObj.expires_at ? codeObj.expires_at.split('T')[0] : '';
        this.modal.is_active = !!codeObj.is_active;
    }
}">
    <!-- Sticky Single-line Action Header -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 shadow-sm border border-gray-100" style="border-radius: 4px !important;">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                        <i data-lucide="ticket-percent" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                    </div>
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Promo Codes</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" style="border-radius: 4px !important;" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Add & Search -->
                <div class="flex items-center gap-5">
                    <button type="button" @click="openCreate()" class="bg-[#e11d48] text-white px-5 py-1.5 flex items-center gap-2 text-[12px] font-bold hover:bg-rose-700 transition shadow-sm border-none cursor-pointer" style="border-radius: 4px !important;">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add New Code
                    </button>
                    
                    <form action="{{ route('admin.promo-codes.index') }}" method="GET">
                        <div class="relative w-80 shrink-0 bg-[#f1f5f9] focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important;">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search by code..." 
                                style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important; border-radius: 4px !important;"
                                class="w-full h-[34px] pl-4 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-0">
                            <i data-lucide="search" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card Container -->
    <div class="bg-white shadow-sm border border-gray-200 overflow-hidden" style="border-radius: 4px !important;">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-gray-200">
                    <tr class="border-b border-gray-300">
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Code</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Type & Value</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Min Order</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Usage</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Valid Until</th>
                        <th style="text-align: center !important;" class="px-4 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Status</th>
                        <th style="text-align: right !important; padding-right: 1.5rem !important;" class="px-4 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach($promoCodes as $code)
                    <tr class="hover:bg-indigo-50/50 even:bg-gray-50 border-b-2 border-gray-200 transition-colors group">
                        <!-- Code Column -->
                        <td class="px-4 py-6">
                            <span class="inline-block px-3 py-1 bg-gray-100 text-gray-800 font-mono font-bold rounded border border-gray-200 tracking-wider">
                                {{ $code->code }}
                            </span>
                        </td>
                        
                        <!-- Type & Value -->
                        <td class="px-4 py-6 font-black text-gray-900">
                            @if($code->type === 'percentage')
                                <span class="text-indigo-600 text-[14px]">{{ $code->value }}% OFF</span>
                                @if($code->max_discount)
                                <span class="block text-[10px] text-gray-400 font-bold uppercase tracking-tighter mt-0.5">Up to ৳{{ number_format($code->max_discount) }}</span>
                                @endif
                            @elseif($code->type === 'free_shipping')
                                <span class="text-pink-600 text-[14px]">Free Delivery</span>
                            @else
                                <span class="text-emerald-600 text-[14px]">৳{{ number_format($code->value) }} OFF</span>
                            @endif
                        </td>
                        
                        <!-- Min Order -->
                        <td class="px-4 py-6 text-gray-700 font-black text-[13px]">
                            {{ $code->min_order ? '৳' . number_format($code->min_order) : 'None' }}
                        </td>
                        
                        <!-- Usage -->
                        <td class="px-4 py-6">
                            <div class="flex items-baseline gap-1">
                                <span class="text-gray-900 font-black text-[13px]">{{ $code->usage_count }}</span>
                                <span class="text-gray-400 text-[10px] font-bold">/ {!! $code->usage_limit ?? '&infin;' !!}</span>
                            </div>
                        </td>
                        
                        <!-- Valid Until -->
                        <td class="px-4 py-6 text-[12px] font-bold text-gray-600">
                            @if($code->expires_at)
                                @if($code->isExpired())
                                    <span class="px-2 py-0.5 rounded text-[9px] font-black uppercase tracking-tighter bg-rose-100 text-rose-600 border border-rose-200 shadow-sm">Expired</span>
                                @else
                                    <span class="text-gray-900">{{ $code->expires_at->format('d M, Y') }}</span>
                                @endif
                            @else
                                <span class="text-xs text-gray-400 font-medium">Never</span>
                            @endif
                        </td>
                        
                        <!-- Status Capsule -->
                        <td class="px-4 py-6 text-center">
                            <div class="flex justify-center">
                                <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded tracking-tighter shadow-sm w-20 text-center inline-block
                                    {{ $code->is_active ? 'bg-green-100 text-green-600 border border-green-200' : 'bg-rose-100 text-rose-600 border border-rose-200' }}">
                                    {{ $code->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-4 py-6 pr-6">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="openEdit({{ json_encode($code) }})" class="w-8 h-8 text-white flex items-center justify-center transition shadow-sm cursor-pointer" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                </button>
                                <form action="{{ route('admin.promo-codes.destroy', $code) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this code?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-8 h-8 text-white flex items-center justify-center transition shadow-sm cursor-pointer" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;" title="Delete">
                                        <i data-lucide="trash-2" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($promoCodes->isEmpty())
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500 font-bold">No promo codes found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($promoCodes->hasPages())
        <div class="p-4 border-t border-gray-100 bg-gray-50">
            {{ $promoCodes->links() }}
        </div>
        @endif
    </div>

    <!-- Beautiful Modern Create/Edit Modal directly inside Main Page -->
    <div x-show="modal.open" 
         class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-cloak>
        <div class="bg-white w-full max-w-2xl shadow-2xl overflow-hidden" @click.away="modal.open = false"
             style="border-radius: 4px !important;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <!-- Modal Header -->
            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                    <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="ticket" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                    </span>
                    <span x-text="modal.title"></span>
                </h3>
                <button type="button" @click="modal.open = false" class="text-gray-400 hover:text-gray-600 border-none bg-transparent cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <!-- Modal Form -->
            <form :action="modal.action" method="POST" class="p-6">
                @csrf
                <input type="hidden" name="_method" :value="modal.method">
                <input type="hidden" name="id" :value="modal.id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Code -->
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Code <span class="text-red-500">*</span></label>
                        <input type="text" name="code" x-model="modal.code" 
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm uppercase font-mono tracking-widest focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('code') border-red-500 @enderror" 
                            style="border-radius: 4px !important;"
                            placeholder="e.g. SUMMER50" required>
                        @error('code')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Discount Type -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Discount Type <span class="text-red-500">*</span></label>
                        <select name="type" x-model="modal.type" class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" style="border-radius: 4px !important;">
                            <option value="percentage">Percentage (%)</option>
                            <option value="fixed">Fixed Amount (Tk)</option>
                            <option value="free_shipping">Free Delivery</option>
                        </select>
                    </div>

                    <!-- Discount Value -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Discount Value <span class="text-red-500">*</span></label>
                        <input type="number" name="value" x-model="modal.value" step="0.01" 
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('value') border-red-500 @enderror" style="border-radius: 4px !important;" required>
                        @error('value')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Minimum Order Amount -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Minimum Order Amount (Tk)</label>
                        <input type="number" name="min_order" x-model="modal.min_order" step="0.01"
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" style="border-radius: 4px !important;">
                    </div>

                    <!-- Maximum Discount -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Maximum Discount (Tk)</label>
                        <input type="number" name="max_discount" x-model="modal.max_discount" step="0.01"
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" style="border-radius: 4px !important;">
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-tighter mt-1">Leave empty for no limit (percentage only)</p>
                    </div>

                    <!-- Usage Limit -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Usage Limit</label>
                        <input type="number" name="usage_limit" x-model="modal.usage_limit"
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" style="border-radius: 4px !important;">
                        <p class="text-gray-400 text-[10px] font-bold uppercase tracking-tighter mt-1">Total times this code can be used store-wide</p>
                    </div>

                    <!-- Expiry Date -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Expiry Date</label>
                        <input type="date" name="expires_at" x-model="modal.expires_at"
                            class="w-full border border-gray-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all" style="border-radius: 4px !important;">
                    </div>

                    <!-- Active Status Checkbox -->
                    <div class="md:col-span-2 flex items-center gap-3 p-4 bg-orange-50/30 border border-orange-100/50" style="border-radius: 4px !important;">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" id="is_active" value="1" x-model="modal.is_active" 
                            class="w-5 h-5 rounded border-gray-300 text-orange-600 focus:ring-orange-500/20 focus:ring-offset-0 cursor-pointer">
                        <label for="is_active" class="font-black text-[11px] text-gray-900 uppercase tracking-wider cursor-pointer">Activate Promo Code</label>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="p-4 bg-gray-50 -mx-6 -mb-6 mt-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" @click="modal.open = false" class="px-5 py-2 text-xs font-bold text-gray-500 hover:text-gray-700 uppercase tracking-wider bg-transparent border-none cursor-pointer">Cancel</button>
                    <button type="submit" class="px-8 py-2 text-white text-[12px] font-bold transition-all hover:scale-[1.02] active:scale-95 shadow-sm border-none cursor-pointer" 
                        style="background-color: #FF6A00 !important; border-radius: 4px !important;">
                        Confirm & Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>

@endsection
