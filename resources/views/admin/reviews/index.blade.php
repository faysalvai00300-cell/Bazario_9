@extends('layouts.admin')
@section('title', 'Manage Reviews')

@push('styles')
<style>
    /* Rescued premium input styles specifically for Reviews management */
    #reviews-page input[type="text"],
    #reviews-page select,
    #reviews-page textarea {
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 4px !important; /* Sharp, extremely professional 4px border-radius */
        background-color: #ffffff !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
        color: #1e293b !important;
        transition: all 0.2s ease-in-out !important;
        width: 100% !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.02) !important;
    }
    
    #reviews-page input[type="text"]:focus,
    #reviews-page select:focus,
    #reviews-page textarea:focus {
        border-color: #FF6A00 !important;
        box-shadow: 0 0 0 4px rgba(255, 106, 0, 0.1) !important;
        outline: none !important;
        background-color: #ffffff !important;
    }

    #reviews-page label {
        font-size: 10px !important;
        font-weight: 800 !important;
        color: #64748b !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        margin-bottom: 6px !important;
        display: block !important;
    }

    #reviews-page input::placeholder {
        color: #64748b !important;
        font-weight: 600 !important;
        opacity: 1 !important;
    }


    /* Premium custom toggle switch track */
    .toggle-switch-track {
        width: 38px !important;
        height: 22px !important;
        background-color: #f1f5f9 !important;
        border: 2px solid #cbd5e1 !important;
        border-radius: 9999px !important;
        position: relative !important;
        transition: all 0.2s ease-in-out !important;
        display: inline-block !important;
    }
    
    /* The white knob */
    .toggle-switch-track::after {
        content: "" !important;
        position: absolute !important;
        top: 2px !important;
        left: 2px !important;
        width: 14px !important;
        height: 14px !important;
        background-color: #ffffff !important;
        border-radius: 50% !important;
        transition: all 0.2s ease-in-out !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.1) !important;
    }
    
    /* Checked state track */
    .toggle-switch-checkbox:checked + .toggle-switch-track {
        background-color: #FF6A00 !important;
        border-color: #FF6A00 !important;
    }
    
    /* Checked state knob sliding */
    .toggle-switch-checkbox:checked + .toggle-switch-track::after {
        left: 18px !important;
    }
</style>
@endpush

@section('content')

<!-- Alpine.js Page Wrapper with Modal State and Autorecovery on Validation Failure -->
<div id="reviews-page" x-data="{ 
    modal: {
        open: {{ $errors->any() ? 'true' : 'false' }},
        title: '{{ old('_method') === 'PUT' ? 'রিভিউ এডিট করুন' : 'নতুন রিভিউ যোগ করুন' }}',
        action: '{{ old('_method') === 'PUT' ? route('admin.reviews.update', old('id', 0)) : route('admin.reviews.store') }}',
        method: '{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}',
        id: '{{ old('id') }}',
        reviewer_name: '{{ old('reviewer_name') }}',
        rating: '{{ old('rating', '') }}',
        title_val: '{{ old('title') }}',
        body: '{{ old('body') }}',
        is_approved: true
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
        this.modal.is_approved = true;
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
        this.modal.is_approved = !!reviewObj.is_approved;
    }
}">

    {{-- ===== PREMIUM TOP BANNER HEADER (SHARP 4PX CORNERS) ===== --}}
    <div class="bg-white border border-gray-100 rounded p-5 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 bg-orange-50 text-[#FF6A00] rounded flex items-center justify-center border border-orange-100">
                <i data-lucide="star" class="w-6 h-6 animate-pulse"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight leading-none">Customer Reviews</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5">Manage and moderate your site's rating and reviews</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="location.reload()" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-500 rounded flex items-center justify-center transition border border-gray-200 shadow-sm cursor-pointer" title="Reload Page">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
            <button type="button" @click="openCreate()" class="px-6 py-2.5 bg-[#FF6A00] hover:bg-orange-600 text-white rounded text-xs font-black uppercase tracking-widest transition shadow-md border-none cursor-pointer flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i> Add New Review
            </button>
        </div>
    </div>

    {{-- ===== SEARCH & ACTION BAR ===== --}}
    <div class="bg-white rounded border border-gray-100 shadow-sm p-4 mb-6 flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-2">
            <span class="text-[11px] font-black text-slate-700 uppercase tracking-widest">Search & Filters</span>
        </div>
        
        <form action="{{ route('admin.reviews.index') }}" method="GET" class="w-full sm:w-auto">
            <div class="relative w-full sm:w-80 shrink-0 bg-[#f8fafc] rounded border border-slate-300 focus-within:border-[#FF6A00] focus-within:ring-4 focus-within:ring-orange-500/10 transition-all">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Search reviews..." 
                    style="border: 0px !important; background-color: transparent !important; outline: none !important; box-shadow: none !important;"
                    class="w-full h-[38px] rounded pl-4 pr-10 text-sm text-slate-800 font-semibold focus:outline-none focus:ring-0">
                <i data-lucide="search" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-slate-500"></i>
            </div>
        </form>
    </div>

    {{-- ===== TABLE CARD CONTAINER (SHARP 4PX CORNERS & TOP ORANGE STRIPE) ===== --}}
    <div class="bg-white border overflow-hidden shadow-sm" style="border: 1px solid #e2e8f0 !important; border-top: 4px solid #FF6A00 !important; border-radius: 4px !important;">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-slate-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/5">Reviewer</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-[12%]">Rating</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/5">Title</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/4">Description</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-[10%]">Status</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/8">Date</th>
                        <th style="text-align: right !important;" class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($reviews as $review)
                    <tr class="hover:bg-slate-50/60 transition-colors group">
                        <!-- Reviewer Name -->
                        <td class="px-5 py-5">
                            <span class="text-gray-900 font-extrabold text-[13px]">
                                {{ $review->reviewer_name ?? 'Anonymous' }}
                            </span>
                        </td>
                        
                        <!-- Rating (Golden Stars) -->
                        <td class="px-5 py-5">
                            <div class="flex items-center gap-0.5">
                                @for($s = 1; $s <= 5; $s++)
                                    <span class="text-[16px] {{ $s <= $review->rating ? 'text-amber-400 font-bold' : 'text-slate-200' }}">★</span>
                                @endfor
                            </div>
                        </td>
                        
                        <!-- Title -->
                        <td class="px-5 py-5 font-bold text-gray-900 text-[13px]">
                            {{ $review->title }}
                        </td>
                        
                        <!-- Description -->
                        <td class="px-5 py-5 text-gray-600 text-[12px] font-medium max-w-xs truncate" title="{{ $review->body }}">
                            {{ $review->body }}
                        </td>
                        
                        <!-- Status Toggle Switch -->
                        <td class="px-5 py-5">
                            <div class="flex items-center gap-3">
                                <form action="{{ route('admin.reviews.toggle', $review) }}" method="POST" class="inline-block">
                                    @csrf
                                    <label class="relative inline-flex items-center cursor-pointer select-none">
                                        <input type="checkbox" name="is_approved" 
                                            {{ $review->is_approved ? 'checked' : '' }} 
                                            onchange="this.form.submit()" 
                                            class="sr-only toggle-switch-checkbox">
                                        <div class="toggle-switch-track"></div>
                                    </label>
                                </form>
                                <span class="text-[10px] font-extrabold uppercase tracking-wider {{ $review->is_approved ? 'text-emerald-500' : 'text-slate-400' }}">
                                    {{ $review->is_approved ? 'Active' : 'Inactive' }}
                                </span>
                            </div>
                        </td>
                        
                        <!-- Date -->
                        <td class="px-5 py-5 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                            {{ $review->created_at->diffForHumans() }}
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-5 py-5 pr-6">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="openEdit({{ json_encode($review) }})" class="w-8 h-8 rounded bg-orange-50 text-[#FF6A00] flex items-center justify-center hover:bg-[#FF6A00] hover:text-white transition shadow-sm border border-orange-100 cursor-pointer" title="Edit">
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
                        <td colspan="7" class="px-6 py-12 text-center text-gray-400 font-bold uppercase tracking-wider text-xs">No reviews found.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== CRETE/EDIT MODAL (SHARP 4PX CORNERS & TOP ORANGE STRIPE) ===== --}}
    <div x-show="modal.open" 
         class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-cloak>
        <div class="bg-white w-full max-w-2xl border-t-4 border-t-[#FF6A00] rounded shadow-2xl overflow-hidden" @click.away="modal.open = false"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
             
            <!-- Modal Header -->
            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <i data-lucide="star" class="w-5 h-5 text-orange-500"></i>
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

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Customer Name -->
                    <div>
                        <label>কাস্টমার নাম *</label>
                        <input type="text" name="reviewer_name" x-model="modal.reviewer_name" required 
                            class="@error('reviewer_name') border-red-500 @enderror" 
                            placeholder="e.g. Ahmed Rahman">
                        @error('reviewer_name')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Rating -->
                    <div>
                        <label>রেটিং *</label>
                        <select name="rating" x-model="modal.rating" required>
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
                        <label>রিভিউ শিরোনাম *</label>
                        <input type="text" name="title" x-model="modal.title_val" required 
                            class="@error('title') border-red-500 @enderror" 
                            placeholder="e.g. Excellent Product!">
                        @error('title')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Review Body -->
                    <div class="md:col-span-2">
                        <label>রিভিউ বিবরণ *</label>
                        <textarea name="body" x-model="modal.body" required rows="4" 
                            class="resize-none @error('body') border-red-500 @enderror" 
                            placeholder="রিভিউ লিখুন..."></textarea>
                        @error('body')<p class="text-red-500 text-xs mt-1 font-bold">{{ $message }}</p>@enderror
                    </div>

                    <!-- Status Toggle Checkbox -->
                    <div class="md:col-span-2 flex items-center gap-2 mt-2">
                        <label class="flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="checkbox" name="is_approved" x-model="modal.is_approved" value="1"
                                class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-500">
                            <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Active review (ওয়েবসাইটে দেখাবে)</span>
                        </label>
                    </div>
                </div>

                <!-- Footer Buttons -->
                <div class="p-4 bg-slate-50 -mx-6 -mb-6 mt-6 flex justify-end gap-3 border-t border-gray-100">
                    <button type="button" @click="modal.open = false" class="px-5 py-2 text-xs font-extrabold text-slate-400 hover:text-slate-600 uppercase tracking-wider bg-transparent border-none cursor-pointer">Cancel</button>
                    <button type="submit" class="px-8 py-2 rounded text-white text-[10px] font-black uppercase tracking-widest transition-all hover:scale-[1.02] active:scale-95 shadow-md border-none cursor-pointer" 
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
