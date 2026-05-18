@extends('layouts.admin')
@section('title', 'Edit Review')
@section('content')

<div style="padding-top: 120px !important; padding-bottom: 60px !important;">
    <div class="bg-white rounded border border-gray-200 shadow-sm p-8 max-w-3xl mx-auto">
        <!-- Beautiful Header inside the Box -->
        <div class="flex items-center justify-between pb-6 mb-6 border-b border-gray-100">
            <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                <i data-lucide="star" class="w-4 h-4 text-indigo-600"></i>
                রিভিউ এডিট করুন
            </h3>
            <a href="{{ route('admin.reviews.index') }}" class="text-gray-500 hover:text-gray-900 text-[11px] font-bold uppercase tracking-wider flex items-center gap-1 group">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5 group-hover:-translate-x-1 transition-transform"></i> Back to Reviews
            </a>
        </div>

        <form action="{{ route('admin.reviews.update', $review) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <!-- Customer Name -->
                <div>
                    <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">কাস্টমার নাম *</label>
                    <input type="text" name="reviewer_name" required value="{{ old('reviewer_name', $review->reviewer_name) }}" 
                        class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('reviewer_name') border-red-500 @enderror">
                    @error('reviewer_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Rating -->
                <div>
                    <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রেটিং *</label>
                    <select name="rating" required class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all bg-white">
                        <option value="5" {{ old('rating', $review->rating) == 5 ? 'selected' : '' }}>★★★★★ (5)</option>
                        <option value="4" {{ old('rating', $review->rating) == 4 ? 'selected' : '' }}>★★★★☆ (4)</option>
                        <option value="3" {{ old('rating', $review->rating) == 3 ? 'selected' : '' }}>★★★☆☆ (3)</option>
                        <option value="2" {{ old('rating', $review->rating) == 2 ? 'selected' : '' }}>★★☆☆☆ (2)</option>
                        <option value="1" {{ old('rating', $review->rating) == 1 ? 'selected' : '' }}>★☆☆☆☆ (1)</option>
                    </select>
                    @error('rating') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Review Title -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রিভিউ শিরোনাম *</label>
                    <input type="text" name="title" required value="{{ old('title', $review->title) }}" 
                        class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('title') border-red-500 @enderror">
                    @error('title') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Review Body -->
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রিভিউ বিবরণ *</label>
                    <textarea name="body" required rows="5" 
                        class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all resize-none @error('body') border-red-500 @enderror">{{ old('body', $review->body) }}</textarea>
                    @error('body') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Footer Buttons -->
            <div class="flex justify-end gap-3 mt-8">
                <a href="{{ route('admin.reviews.index') }}" class="px-6 py-2 rounded border border-gray-200 text-gray-700 text-[12px] font-bold hover:bg-gray-50 transition shadow-sm">Cancel</a>
                <button type="submit" class="px-8 py-2 rounded text-white text-[12px] font-bold transition-all hover:scale-[1.02] active:scale-95 shadow-sm border-none cursor-pointer" 
                    style="background-color: #FF6A00 !important;">
                    Update Review
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
