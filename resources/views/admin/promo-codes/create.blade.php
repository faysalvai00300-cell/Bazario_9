@extends('layouts.admin')
@section('title', isset($promoCode) ? 'Edit Promo Code' : 'Create Promo Code')
@section('content')

<div style="padding-top: 120px !important; padding-bottom: 60px !important;">
    <div class="bg-white rounded border border-gray-200 shadow-sm p-8 max-w-3xl mx-auto">
    <!-- Beautiful Header inside the Box -->
    <div class="flex items-center justify-between pb-6 mb-6 border-b border-gray-100">
        <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
            <i data-lucide="ticket" class="w-4 h-4 text-indigo-600"></i>
            {{ isset($promoCode) ? 'Edit Promo Code' : 'Create Promo Code' }}
        </h3>
        <a href="{{ route('admin.promo-codes.index') }}" class="text-gray-500 hover:text-gray-900 text-[11px] font-bold uppercase tracking-wider flex items-center gap-1 group">
            <i data-lucide="arrow-left" class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform"></i> Back to Codes
        </a>
    </div>

    <form action="{{ isset($promoCode) ? route('admin.promo-codes.update', $promoCode) : route('admin.promo-codes.store') }}" method="POST">
        @csrf
        @if(isset($promoCode)) @method('PUT') @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- Code Field -->
            <div class="md:col-span-2">
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Code <span class="text-red-500">*</span></label>
                <input type="text" name="code" value="{{ old('code', $promoCode->code ?? '') }}" 
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm uppercase font-mono tracking-widest focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('code') border-red-500 @enderror" 
                    placeholder="e.g. SUMMER50" required>
                @error('code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Discount Type -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Discount Type <span class="text-red-500">*</span></label>
                <select name="type" class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
                    <option value="percentage" {{ old('type', $promoCode->type ?? '') === 'percentage' ? 'selected' : '' }}>Percentage (%)</option>
                    <option value="fixed" {{ old('type', $promoCode->type ?? '') === 'fixed' ? 'selected' : '' }}>Fixed Amount (Tk)</option>
                    <option value="free_shipping" {{ old('type', $promoCode->type ?? '') === 'free_shipping' ? 'selected' : '' }}>Free Delivery</option>
                </select>
            </div>

            <!-- Discount Value -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Discount Value <span class="text-red-500">*</span></label>
                <input type="number" name="value" value="{{ old('value', $promoCode->value ?? '') }}" step="0.01" 
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('value') border-red-500 @enderror" required>
                @error('value')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>

            <!-- Minimum Order Amount -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Minimum Order Amount (Tk)</label>
                <input type="number" name="min_order" value="{{ old('min_order', $promoCode->min_order ?? '') }}" step="0.01"
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
            </div>

            <!-- Maximum Discount -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Maximum Discount (Tk)</label>
                <input type="number" name="max_discount" value="{{ old('max_discount', $promoCode->max_discount ?? '') }}" step="0.01"
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-tighter mt-1">Leave empty for no limit (percentage only)</p>
            </div>

            <!-- Usage Limit -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Usage Limit</label>
                <input type="number" name="usage_limit" value="{{ old('usage_limit', $promoCode->usage_limit ?? '') }}"
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
                <p class="text-gray-400 text-[10px] font-bold uppercase tracking-tighter mt-1">Total times this code can be used store-wide</p>
            </div>

            <!-- Expiry Date -->
            <div>
                <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">Expiry Date</label>
                <input type="date" name="expires_at" value="{{ old('expires_at', isset($promoCode) && $promoCode->expires_at ? $promoCode->expires_at->format('Y-m-d') : '') }}"
                    class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all">
            </div>

            <!-- Active Status Checkbox -->
            <div class="md:col-span-2 flex items-center gap-3 p-4 bg-orange-50/30 rounded border border-orange-100/50">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $promoCode->is_active ?? true) ? 'checked' : '' }} 
                    class="w-5 h-5 rounded border-gray-300 text-orange-600 focus:ring-orange-500/20 focus:ring-offset-0 cursor-pointer">
                <label for="is_active" class="font-black text-[11px] text-gray-900 uppercase tracking-wider cursor-pointer">Activate Promo Code</label>
            </div>
        </div>

        <!-- Buttons Container -->
        <div class="flex justify-end gap-3 mt-8">
            <a href="{{ route('admin.promo-codes.index') }}" class="px-6 py-2 rounded border border-gray-200 text-gray-700 text-[12px] font-bold hover:bg-gray-50 transition shadow-sm">Cancel</a>
            <button type="submit" class="px-8 py-2 rounded text-white text-[12px] font-bold transition-all hover:scale-[1.02] active:scale-95 shadow-sm border-none cursor-pointer" 
                style="background-color: #FF6A00 !important;">
                {{ isset($promoCode) ? 'Update Code' : 'Create Code' }}
            </button>
        </div>
    </form>
</div>
</div>

@endsection
