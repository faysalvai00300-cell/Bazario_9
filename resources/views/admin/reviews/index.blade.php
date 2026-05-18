@extends('layouts.admin')
@section('title', 'Manage Reviews')
@section('content')

<!-- Alpine.js Page Wrapper with Modal State and Autorecovery on Validation Failure -->
<div x-data="{ 
    modal: {
        open: {{ $errors->any() ? 'true' : 'false' }},
        title: '{{ old('_method') === 'PUT' ? 'রিভিউ এডিট করুন' : 'নতুন রিভিউ যোগ করুন' }}',
        action: '{{ old('_method') === 'PUT' ? route('admin.reviews.update', old('id', 0)) : route('admin.reviews.store') }}',
        method: '{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}',
        id: '{{ old('id') }}',
        reviewer_name: '{{ old('reviewer_name') }}',
        rating: '{{ old('rating', '') }}',
        title_val: '{{ old('title') }}',
        body: '{{ old('body') }}'
    },
    openCreate() {
        this.modal.open = true;
        this.modal.title = 'নতুন রিভিউ যোগ করুন';
        this.modal.action = '{{ route('admin.reviews.store') }}';
        this.modal.method = 'POST';
        this.modal.id = '';
        this.modal.reviewer_name = '';
        this.modal.rating = '';
        this.modal.title_val = '';
        this.modal.body = '';
    },
    openEdit(reviewObj) {
        this.modal.open = true;
        this.modal.title = 'রিভিউ এডিট করুন';
        this.modal.action = '/admin/reviews/' + reviewObj.id;
        this.modal.method = 'PUT';
        this.modal.id = reviewObj.id;
        this.modal.reviewer_name = reviewObj.reviewer_name || '';
        this.modal.rating = reviewObj.rating || '';
        this.modal.title_val = reviewObj.title || '';
        this.modal.body = reviewObj.body || '';
    }
}">
    <!-- Sticky Single-line Action Header -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-5">
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Reviews</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Add & Search -->
                <div class="flex items-center gap-5">
                    <button type="button" @click="openCreate()" class="bg-[#e11d48] text-white px-5 py-1.5 rounded flex items-center gap-2 text-[12px] font-bold hover:bg-rose-700 transition shadow-sm border-none cursor-pointer">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i> Add New Review
                    </button>
                    
                    <form action="{{ route('admin.reviews.index') }}" method="GET">
                        <div class="relative w-80 shrink-0 bg-[#f1f5f9] rounded focus-within:ring-2 focus-within:ring-blue-500/20 transition-all" style="border: 1px solid rgba(0,0,0,0.15) !important;">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Search reviews..." 
                                style="border: 0px !important; background-color: #f1f5f9 !important; outline: none !important; box-shadow: none !important;"
                                class="w-full h-[34px] rounded pl-4 pr-10 text-sm text-gray-700 focus:outline-none focus:ring-0">
                            <i data-lucide="search" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card Container -->
    <div class="bg-white rounded shadow-sm border border-gray-200 overflow-hidden">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-gray-200">
                    <tr class="border-b border-gray-300">
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 w-1/5">Reviewer</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 w-1/6">Rating</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 w-1/5">Title</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 w-1/4">Description</th>
                        <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100 w-1/8">Date</th>
                        <th style="text-align: right !important; padding-right: 1.5rem !important;" class="px-4 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @foreach($reviews as $review)
                    <tr class="hover:bg-indigo-50/50 even:bg-gray-50 border-b-2 border-gray-200 transition-colors group">
                        <!-- Reviewer Name -->
                        <td class="px-4 py-6">
                            <span class="text-gray-900 font-black text-[13px]">
                                {{ $review->reviewer_name ?? 'Anonymous' }}
                            </span>
                        </td>
                        
                        <!-- Rating (Golden Stars) -->
                        <td class="px-4 py-6">
                            <div class="flex items-center gap-0.5">
                                @for($s = 1; $s <= 5; $s++)
                                    <span class="text-[16px] {{ $s <= $review->rating ? 'text-amber-400 font-black' : 'text-gray-200' }}">★</span>
                                @endfor
                            </div>
                        </td>
                        
                        <!-- Title -->
                        <td class="px-4 py-6 font-black text-gray-900 text-[13px]">
                            {{ $review->title }}
                        </td>
                        
                        <!-- Description -->
                        <td class="px-4 py-6 text-gray-700 text-[12px] font-medium max-w-xs truncate" title="{{ $review->body }}">
                            {{ $review->body }}
                        </td>
                        
                        <!-- Date -->
                        <td class="px-4 py-6 text-[11px] font-bold text-gray-500">
                            {{ $review->created_at->diffForHumans() }}
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-4 py-6 pr-6">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="openEdit({{ json_encode($review) }})" class="w-8 h-8 rounded bg-blue-50 text-blue-600 flex items-center justify-center hover:bg-blue-600 hover:text-white transition shadow-sm border border-blue-100 cursor-pointer" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <a href="{{ route('admin.reviews.delete', $review) }}" onclick="return confirm('নিশ্চিত তো? এই রিভিউটি ডিলিট হয়ে যাবে।')" class="w-8 h-8 rounded bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Delete">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($reviews->isEmpty())
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 font-bold">No reviews found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Beautiful Modern Create/Edit Modal directly inside Main Page -->
    <div x-show="modal.open" 
         class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-cloak>
        <div class="bg-white w-full max-w-2xl rounded shadow-2xl overflow-hidden" @click.away="modal.open = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <!-- Modal Header -->
            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-gray-50">
                <h3 class="text-sm font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                    <i data-lucide="star" class="w-5 h-5 text-indigo-600"></i>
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
                    <!-- Customer Name -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">কাস্টমার নাম *</label>
                        <input type="text" name="reviewer_name" x-model="modal.reviewer_name" required 
                            class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('reviewer_name') border-red-500 @enderror" 
                            placeholder="e.g. Ahmed Rahman">
                        @error('reviewer_name')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Rating -->
                    <div>
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রেটিং *</label>
                        <select name="rating" x-model="modal.rating" required class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all bg-white">
                            <option value="">-- বেছে নিন --</option>
                            <option value="5">★★★★★ (5)</option>
                            <option value="4">★★★★☆ (4)</option>
                            <option value="3">★★★☆☆ (3)</option>
                            <option value="2">★★☆☆☆ (2)</option>
                            <option value="1">★☆☆☆☆ (1)</option>
                        </select>
                        @error('rating')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Review Title -->
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রিভিউ শিরোনাম *</label>
                        <input type="text" name="title" x-model="modal.title_val" required 
                            class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all @error('title') border-red-500 @enderror" 
                            placeholder="e.g. Excellent Product!">
                        @error('title')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Review Body -->
                    <div class="md:col-span-2">
                        <label class="block text-[10px] font-black text-gray-900 uppercase tracking-widest mb-1.5">রিভিউ বিবরণ *</label>
                        <textarea name="body" x-model="modal.body" required rows="4" 
                            class="w-full border border-gray-200 rounded px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-orange-500/20 focus:border-orange-500 transition-all resize-none @error('body') border-red-500 @enderror" 
                            placeholder="রিভিউ লিখুন..."></textarea>
                        @error('body')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="p-4 bg-gray-50 -mx-6 -mb-6 mt-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" @click="modal.open = false" class="px-5 py-2 text-xs font-bold text-gray-500 hover:text-gray-700 uppercase tracking-wider bg-transparent border-none cursor-pointer">Cancel</button>
                    <button type="submit" class="px-8 py-2 rounded text-white text-[12px] font-bold transition-all hover:scale-[1.02] active:scale-95 shadow-sm border-none cursor-pointer" 
                        style="background-color: #FF6A00 !important;">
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
