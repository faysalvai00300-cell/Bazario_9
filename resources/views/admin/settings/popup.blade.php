@extends('layouts.admin')
@section('title', 'Manage Entry Popups')

@push('styles')
<style>
    /* Rescued premium input styles to match Store Settings and Reviews perfectly */
    #popup-page input[type="text"],
    #popup-page select,
    #popup-page textarea {
        border: 1.5px solid #cbd5e1 !important; /* Premium visible slate border */
        border-radius: 4px !important; /* Sharp professional 4px corners */
        background-color: #ffffff !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
        color: #1e293b !important;
        transition: all 0.2s ease-in-out !important;
        width: 100% !important;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.02) !important;
    }
    
    #popup-page input[type="text"]:focus,
    #popup-page select:focus,
    #popup-page textarea:focus {
        border-color: #FF6A00 !important;
        box-shadow: 0 0 0 4px rgba(255, 106, 0, 0.15) !important;
        outline: none !important;
        background-color: #ffffff !important;
    }

    #popup-page input[type="file"] {
        border: 1.5px solid #cbd5e1 !important;
        border-radius: 4px !important;
        background-color: #ffffff !important;
        padding: 8px 12px !important;
        font-size: 13px !important;
        width: 100% !important;
    }

    #popup-page label {
        font-size: 10px !important;
        font-weight: 850 !important;
        color: #475569 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        margin-bottom: 6px !important;
        display: block !important;
    }
</style>
@endpush

@section('content')

<!-- Alpine.js Page Wrapper with Modal State and Autorecovery on Validation Failure -->
<div id="popup-page" x-data="{ 
    modal: {
        open: {{ $errors->any() ? 'true' : 'false' }},
        title: '{{ old('_method') === 'PUT' ? 'Edit Welcome Popup' : 'Add New Welcome Popup' }}',
        action: '{{ old('_method') === 'PUT' ? route('admin.popup.update', old('id', 0)) : route('admin.popup.store') }}',
        method: '{{ old('_method') === 'PUT' ? 'PUT' : 'POST' }}',
        id: '{{ old('id') }}',
        name: '{{ old('name') }}',
        popup_link: '{{ old('popup_link') }}',
        page_target: '{{ old('page_target', 'all') }}',
        is_active: {{ old('is_active', 1) ? 'true' : 'false' }},
        popup_image: ''
    },
    openCreate() {
        this.modal.open = true;
        this.modal.title = 'Add New Welcome Popup';
        this.modal.action = '{{ route('admin.popup.store') }}';
        this.modal.method = 'POST';
        this.modal.id = '';
        this.modal.name = '';
        this.modal.popup_link = '';
        this.modal.page_target = 'all';
        this.modal.is_active = true;
        this.modal.popup_image = '';
    },
    openEdit(popupObj) {
        this.modal.open = true;
        this.modal.title = 'Edit Welcome Popup';
        this.modal.action = '/admin/show-popup/' + popupObj.id;
        this.modal.method = 'PUT';
        this.modal.id = popupObj.id;
        this.modal.name = popupObj.name || '';
        this.modal.popup_link = popupObj.popup_link || '';
        this.modal.page_target = popupObj.page_target || 'all';
        this.modal.is_active = popupObj.is_active ? true : false;
        this.modal.popup_image = '/storage/' + popupObj.popup_image;
    }
}">

    {{-- ===== SUCCESS/ERROR NOTIFICATIONS ===== --}}
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm flex items-center gap-2" style="border-radius: 4px !important;">
        <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- ===== PREMIUM TOP BANNER HEADER (SHARP 4PX CORNERS) ===== --}}
    <div class="bg-white border border-gray-200 rounded p-5 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4" style="border-radius: 4px !important;">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded flex items-center justify-center" style="width: 3rem; height: 3rem; background-color: #fff7ed !important; color: #FF6A00 !important; border: 1px solid #ffedd5 !important; border-radius: 4px !important;">
                <i data-lucide="sparkles" class="w-6 h-6 animate-pulse"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight leading-none" style="margin: 0; font-family: 'Inter', sans-serif;">Entry Pop Up Setup</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5" style="margin: 0; letter-spacing: 0.05em;">Configure and target multiple welcome popups on different storefront pages</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="location.reload()" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-500 rounded flex items-center justify-center transition border border-gray-200 shadow-sm cursor-pointer" style="border-radius: 4px !important;" title="Reload Page">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
            <button type="button" @click="openCreate()" class="px-6 py-2.5 bg-[#FF6A00] hover:bg-orange-600 text-white rounded text-xs font-black uppercase tracking-widest transition shadow-md border-none cursor-pointer flex items-center gap-2" style="background-color: #FF6A00 !important; color: #ffffff !important; border-radius: 4px !important; letter-spacing: 0.08em;">
                <i data-lucide="plus" class="w-4 h-4"></i> Add New Popup
            </button>
        </div>
    </div>

    {{-- ===== TABLE CARD CONTAINER (SHARP 4PX CORNERS & TOP ORANGE STRIPE) ===== --}}
    <div class="bg-white border overflow-hidden shadow-sm" style="border: 1px solid #e2e8f0 !important; border-top: 4px solid #FF6A00 !important; border-radius: 4px !important;">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[1000px]">
                <thead class="bg-slate-50 border-b border-gray-100">
                    <tr>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/12">Image</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/5">Name</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/4">Show On (Target Page)</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/4">Redirect Link</th>
                        <th class="px-5 py-4 text-left text-[10px] font-black text-slate-400 uppercase tracking-widest w-1/12">Status</th>
                        <th style="text-align: right !important;" class="px-5 py-4 text-[10px] font-black text-slate-400 uppercase tracking-widest pr-6">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach($popups as $popup)
                    <tr class="hover:bg-slate-50/60 transition-colors group">
                        <!-- Popup Image Thumbnail -->
                        <td class="px-5 py-4">
                            <div class="relative w-12 h-12 border border-gray-200 rounded bg-gray-50 flex items-center justify-center overflow-hidden transition-transform hover:scale-105" style="border-radius: 4px !important;">
                                <img src="{{ asset('storage/' . $popup->popup_image) }}" alt="Popup" class="object-cover w-full h-full">
                            </div>
                        </td>

                        <!-- Name -->
                        <td class="px-5 py-4">
                            <span class="text-gray-900 font-extrabold text-[13px]">
                                {{ $popup->name ?? 'Unnamed Popup' }}
                            </span>
                        </td>
                        
                        <!-- Show On Target Page (Stylized Badges) -->
                        <td class="px-5 py-4">
                            @if($popup->page_target === 'home')
                                <span class="px-3 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-amber-50 text-amber-700 border border-amber-200" style="border-radius: 4px !important;">
                                    🏠 Homepage Only
                                </span>
                            @elseif($popup->page_target === 'shop')
                                <span class="px-3 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-rose-50 text-rose-700 border border-rose-200" style="border-radius: 4px !important;">
                                    🛍️ Shop/Products Page
                                </span>
                            @elseif($popup->page_target === 'checkout')
                                <span class="px-3 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200" style="border-radius: 4px !important;">
                                    🛒 Cart/Checkout Page
                                </span>
                            @else
                                <span class="px-3 py-1 rounded text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-700 border border-slate-200" style="border-radius: 4px !important;">
                                    🌍 All Pages
                                </span>
                            @endif
                        </td>
                        
                        <!-- Redirect Link -->
                        <td class="px-5 py-4 font-semibold text-gray-800 text-[12px] truncate max-w-xs" title="{{ $popup->popup_link }}">
                            @if(!empty($popup->popup_link))
                                <code class="bg-gray-50 px-2 py-1 rounded text-gray-600 border border-gray-100">{{ $popup->popup_link }}</code>
                            @else
                                <span class="text-gray-400 italic text-[11px]">No link configured</span>
                            @endif
                        </td>
                        
                        <!-- Status (Active/Inactive) -->
                        <td class="px-5 py-4">
                            @if($popup->is_active)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-green-50 text-green-700 border border-green-200" style="border-radius: 4px !important;">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-600 animate-ping"></span> Active
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-slate-100 text-slate-500 border border-slate-200" style="border-radius: 4px !important;">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        
                        <!-- Actions -->
                        <td class="px-5 py-4 pr-6">
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="openEdit({{ json_encode($popup) }})" class="w-8 h-8 rounded bg-orange-50 text-[#FF6A00] flex items-center justify-center hover:bg-[#FF6A00] hover:text-white transition shadow-sm border border-orange-100 cursor-pointer" style="border-radius: 4px !important;" title="Edit">
                                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                                </button>
                                <a href="{{ route('admin.popup.delete', $popup) }}" onclick="return confirm('নিশ্চিত তো? এই পপ-আপটি ডিলিট হয়ে যাবে।')" class="w-8 h-8 rounded bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" style="border-radius: 4px !important;" title="Delete">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($popups->isEmpty())
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-bold uppercase tracking-wider text-xs">No welcome popups found. Click "Add New Popup" to get started!</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    {{-- ===== CREATE/EDIT MODAL (SHARP 4PX CORNERS & TOP ORANGE STRIPE) ===== --}}
    <div x-show="modal.open" 
         class="fixed inset-0 z-[2000] flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-cloak>
        <div class="bg-white w-full max-w-2xl rounded shadow-2xl overflow-hidden" @click.away="modal.open = false"
             style="border-top: 4px solid #FF6A00 !important; border-radius: 4px !important;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
             
            <!-- Modal Header -->
            <div class="p-5 border-b border-gray-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-xs font-black text-slate-800 uppercase tracking-widest flex items-center gap-2">
                    <i data-lucide="sparkles" class="w-5 h-5 text-orange-500"></i>
                    <span x-text="modal.title"></span>
                </h3>
                <button type="button" @click="modal.open = false" class="text-gray-400 hover:text-gray-600 border-none bg-transparent cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
            
            <!-- Modal Form -->
            <form :action="modal.action" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                <input type="hidden" name="_method" :value="modal.method">
                <input type="hidden" name="id" :value="modal.id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Popup Campaign Name -->
                    <div class="md:col-span-2">
                        <label>Campaign Name *</label>
                        <input type="text" name="name" x-model="modal.name" required 
                            placeholder="e.g. Eid Mega Sale Popup, Eid Campaign">
                    </div>

                    <!-- Target Page (Position / Location) -->
                    <div>
                        <label>Where to Show? (Target Page Position) *</label>
                        <select name="page_target" x-model="modal.page_target" required>
                            <option value="all">🌍 All Pages</option>
                            <option value="home">🏠 Homepage Only</option>
                            <option value="shop">🛍️ Shop/Products Page Only</option>
                            <option value="checkout">🛒 Cart/Checkout Page Only</option>
                        </select>
                    </div>

                    <!-- Redirect Link -->
                    <div>
                        <label>Popup Redirect Link (Optional)</label>
                        <input type="text" name="popup_link" x-model="modal.popup_link" 
                            placeholder="e.g. /products/polo-t-shirt-zdAlT or https://google.com">
                    </div>

                    <!-- Current Active Image Preview (Dynamic Display) -->
                    <template x-if="modal.popup_image">
                        <div class="md:col-span-2 bg-slate-50/80 p-4 border border-slate-200 rounded flex items-center gap-4 shadow-sm" style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important;">
                            <div class="relative w-24 h-24 border border-gray-200 rounded overflow-hidden bg-white shadow-sm flex items-center justify-center p-1" style="border-radius: 4px !important; flex-shrink: 0;">
                                <img :src="modal.popup_image" alt="Current Banner" class="object-contain w-full h-full transition duration-300">
                            </div>
                            <div class="flex-grow">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded text-[9px] font-black uppercase tracking-wider bg-orange-50 text-[#FF6A00] border border-orange-200/80 mb-2" style="border-radius: 4px !important;">
                                    🖼️ Current Active Banner
                                </span>
                                <p class="text-[11px] text-slate-500 font-bold leading-normal mb-1">This is the welcome banner currently displayed to customers on targeted pages.</p>
                                <span class="text-[9px] text-slate-400 font-black uppercase tracking-wider block">To change this image, select a new file below.</span>
                            </div>
                        </div>
                    </template>

                    <!-- Banner Image Upload -->
                    <div class="md:col-span-2">
                        <label>Upload Popup Banner Image *</label>
                        <input type="file" name="popup_image" accept="image/*" :required="modal.method === 'POST'">
                        <span class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5 block">Recommended size: Portrait or Square layout. Leave empty when editing to keep current image.</span>
                    </div>

                    <!-- Active/Inactive status toggle -->
                    <div class="md:col-span-2">
                        <label class="flex items-start gap-3.5 cursor-pointer p-4 bg-slate-50 border rounded hover:bg-orange-50/40 transition-all select-none" style="background-color: #f8fafc !important; border: 1px solid #e2e8f0 !important; border-radius: 4px !important; margin: 0;">
                            <input type="checkbox" name="is_active" value="1" x-model="modal.is_active" class="w-5 h-5 text-[#FF6A00] rounded border-gray-300 focus:ring-[#FF6A00] cursor-pointer mt-0.5" style="accent-color: #FF6A00 !important;">
                            <div>
                                <span class="text-xs text-slate-800 font-extrabold uppercase tracking-wider block">Activate this Welcome Popup</span>
                                <span class="text-[10px] text-slate-400 font-bold block mt-0.5 uppercase tracking-wide">Toggle this to show or hide the welcome promo popup.</span>
                            </div>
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
