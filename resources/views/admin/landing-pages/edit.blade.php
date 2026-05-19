@extends('layouts.admin')
@section('title', 'Edit Landing Page')
@section('content')

<style>
    #lp-edit-form label { text-transform: none !important; letter-spacing: normal !important; font-weight: inherit !important; color: inherit !important; margin-bottom: 0 !important; }
    .lp-input { width: 100% !important; border: 1.5px solid #e5e7eb !important; border-radius: 4px !important; padding: 9px 12px !important; font-size: 13px !important; outline: none !important; background: #fff !important; color: #111827 !important; transition: border-color 0.15s, box-shadow 0.15s !important; }
    .lp-input:focus { border-color: #7b3fc4 !important; box-shadow: 0 0 0 3px rgba(123,63,196,0.08) !important; }
    .lp-textarea { width: 100% !important; border: 1.5px solid #e5e7eb !important; border-radius: 4px !important; padding: 9px 12px !important; font-size: 13px !important; outline: none !important; background: #fff !important; color: #111827 !important; resize: vertical; min-height: 100px; transition: border-color 0.15s, box-shadow 0.15s !important; }
    .lp-textarea:focus { border-color: #7b3fc4 !important; box-shadow: 0 0 0 3px rgba(123,63,196,0.08) !important; }
    .section-label { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: #7b3fc4; }
    .field-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.07em; color: #6b7280; margin-bottom: 6px; display: block; }
    .field-hint  { font-size: 10px; color: #9ca3af; font-weight: 600; margin-top: 4px; }
</style>

<div id="lp-edit-form">

    {{-- Sticky Header --}}
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.landing-pages.index') }}"
                       class="w-9 h-9 bg-gray-100 text-gray-600 rounded flex items-center justify-center hover:bg-gray-200 transition border border-gray-200">
                        <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i>
                    </a>
                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-purple-500 rounded-full animate-pulse"></span>
                        Edit Landing Page
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ url('campaign/' . $landingPage->slug) }}" target="_blank"
                       class="px-4 py-2 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition">
                        <i data-lucide="external-link" style="width: 13px; height: 13px;"></i> Preview
                    </a>
                    <button form="editForm" type="submit"
                            class="px-5 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-2 transition shadow-sm border-none cursor-pointer"
                            style="background: linear-gradient(135deg, #7b3fc4, #5b2a99); box-shadow: 0 4px 14px rgba(123,63,196,0.35);">
                        <i data-lucide="save" style="width: 14px; height: 14px;"></i> Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.landing-pages.update', $landingPage) }}" method="POST" enctype="multipart/form-data" id="editForm">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left --}}
            <div class="lg:col-span-2 space-y-5">

                {{-- Basic Info --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #7b3fc4;">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded flex items-center justify-center text-white" style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">
                            <i data-lucide="layout-template" style="width: 14px; height: 14px;"></i>
                        </div>
                        <span class="section-label">Page Information</span>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="field-label">Page Title <span class="text-red-500">*</span></label>
                            <div class="flex items-center border border-gray-200 rounded overflow-hidden focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-100 transition px-3 py-1 bg-white" style="border-radius: 4px;">
                                <i data-lucide="type" class="flex-shrink-0 mr-2 text-purple-400" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="title" value="{{ old('title', $landingPage->title) }}" required
                                       class="w-full text-sm text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5"
                                       style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important;">
                            </div>
                        </div>
                        <div>
                            <label class="field-label">URL Slug</label>
                            <div class="flex items-center border border-gray-200 rounded overflow-hidden focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-100 transition px-3 py-1 bg-white" style="border-radius: 4px;">
                                <span class="text-[11px] text-gray-400 font-mono flex-shrink-0 mr-1 whitespace-nowrap">{{ url('campaign') }}/</span>
                                <input type="text" name="slug" value="{{ old('slug', $landingPage->slug) }}"
                                       class="w-full text-sm text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 font-mono"
                                       style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important;">
                            </div>
                        </div>
                        <div>
                            <label class="field-label">Page Description</label>
                            <textarea name="description" rows="3" class="lp-textarea">{{ old('description', $landingPage->description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Campaign Config --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #10b981;">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded flex items-center justify-center text-white" style="background: linear-gradient(135deg, #10b981, #059669);">
                            <i data-lucide="megaphone" style="width: 14px; height: 14px;"></i>
                        </div>
                        <span class="section-label" style="color: #059669;">Campaign Settings</span>
                    </div>
                    <div class="p-5 space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="field-label">Promo Code</label>
                                <div class="flex items-center border border-gray-200 rounded overflow-hidden focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-100 transition px-3 py-1 bg-white" style="border-radius: 4px;">
                                    <i data-lucide="ticket" class="flex-shrink-0 mr-2 text-emerald-400" style="width: 14px; height: 14px;"></i>
                                    <input type="text" name="promo_code" value="{{ old('promo_code', $landingPage->promo_code) }}"
                                           class="w-full text-sm text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 font-mono uppercase"
                                           style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important;">
                                </div>
                            </div>
                            <div>
                                <label class="field-label">WhatsApp Number</label>
                                <div class="flex items-center border border-gray-200 rounded overflow-hidden focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-100 transition px-3 py-1 bg-white" style="border-radius: 4px;">
                                    <i data-lucide="message-circle" class="flex-shrink-0 mr-2" style="width: 14px; height: 14px; color: #25d366;"></i>
                                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $landingPage->whatsapp_number) }}"
                                           class="w-full text-sm text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5"
                                           style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important;">
                                </div>
                            </div>
                        </div>
                        <div>
                            <label class="field-label">CTA Button Text</label>
                            <div class="flex items-center border border-gray-200 rounded overflow-hidden focus-within:border-purple-500 focus-within:ring-2 focus-within:ring-purple-100 transition px-3 py-1 bg-white" style="border-radius: 4px;">
                                <i data-lucide="mouse-pointer-click" class="flex-shrink-0 mr-2 text-purple-400" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="cta_text" value="{{ old('cta_text', $landingPage->cta_text) }}"
                                       class="w-full text-sm text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5"
                                       style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important;">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #6366f1;">
                    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-8 h-8 rounded flex items-center justify-center text-white" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                            <i data-lucide="search" style="width: 14px; height: 14px;"></i>
                        </div>
                        <span class="section-label" style="color: #4f46e5;">SEO Settings</span>
                    </div>
                    <div class="p-5 space-y-4">
                        <div>
                            <label class="field-label">Meta Title</label>
                            <input type="text" name="meta_title" value="{{ old('meta_title', $landingPage->meta_title) }}" class="lp-input">
                        </div>
                        <div>
                            <label class="field-label">Meta Description</label>
                            <textarea name="meta_description" rows="2" class="lp-textarea">{{ old('meta_description', $landingPage->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right --}}
            <div class="space-y-5">

                {{-- Stats Badge --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px;">
                    <div class="p-5 grid grid-cols-2 gap-3">
                        <div class="bg-purple-50 rounded p-3 text-center border border-purple-100">
                            <p class="text-xl font-black text-purple-700">{{ number_format($landingPage->view_count) }}</p>
                            <p class="text-[10px] font-black text-purple-500 uppercase tracking-widest mt-1">Page Views</p>
                        </div>
                        <div class="bg-emerald-50 rounded p-3 text-center border border-emerald-100">
                            <p class="text-xl font-black text-emerald-700">{{ $landingPage->is_active ? 'Live' : 'Off' }}</p>
                            <p class="text-[10px] font-black text-emerald-500 uppercase tracking-widest mt-1">Status</p>
                        </div>
                    </div>
                </div>

                {{-- Publish Card --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #f59e0b;">
                    <div class="px-5 py-3 border-b border-gray-100">
                        <span class="text-[10px] font-black text-amber-700 uppercase tracking-widest">Publish Settings</span>
                    </div>
                    <div class="p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-bold text-gray-800">Active Status</p>
                                <p class="field-hint mt-0.5">Make this page publicly accessible</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', $landingPage->is_active) ? 'checked' : '' }}>
                                <div class="w-10 h-5 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-purple-600"></div>
                            </label>
                        </div>
                    </div>
                    <div class="px-5 py-4 border-t border-gray-100 flex gap-2">
                        <button type="submit" form="editForm"
                                class="flex-1 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center justify-center gap-2 transition shadow-sm border-none cursor-pointer"
                                style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">
                            <i data-lucide="save" style="width: 13px; height: 13px;"></i> Save
                        </button>
                        <a href="{{ route('admin.landing-pages.index') }}"
                           class="flex-1 py-2 bg-gray-100 text-gray-600 text-[11px] font-black uppercase tracking-wider rounded flex items-center justify-center gap-2 hover:bg-gray-200 transition border border-gray-200">
                            <i data-lucide="x-circle" style="width: 13px; height: 13px;"></i> Cancel
                        </a>
                    </div>
                </div>

                {{-- Hero Image --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px;">
                    <div class="px-5 py-3 border-b border-gray-100">
                        <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Hero Image</span>
                    </div>
                    <div class="p-5">
                        @if($landingPage->hero_image)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $landingPage->hero_image) }}" alt="Hero" class="w-full rounded object-cover" style="max-height: 120px;">
                        </div>
                        @endif
                        <div class="border-2 border-dashed border-gray-200 rounded p-4 text-center hover:border-purple-300 transition cursor-pointer" onclick="document.getElementById('heroImageInput').click()">
                            <div id="imagePreview" class="mb-3 hidden">
                                <img id="previewImg" src="" alt="Preview" class="mx-auto max-h-24 rounded object-contain">
                            </div>
                            <i data-lucide="upload" class="w-6 h-6 text-gray-300 mx-auto mb-1"></i>
                            <p class="text-[11px] font-bold text-gray-500">Click to replace image</p>
                        </div>
                        <input type="file" name="hero_image" id="heroImageInput" accept="image/*" class="hidden" onchange="previewImage(this)">
                    </div>
                </div>

                {{-- Colors --}}
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px;">
                    <div class="px-5 py-3 border-b border-gray-100">
                        <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Page Colors</span>
                    </div>
                    <div class="p-5 space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="field-label mb-0">Background</label>
                            <input type="color" name="bg_color" value="{{ old('bg_color', $landingPage->bg_color ?? '#ffffff') }}"
                                   class="w-10 h-8 rounded cursor-pointer border border-gray-200" style="padding: 2px;">
                        </div>
                        <div class="flex items-center justify-between">
                            <label class="field-label mb-0">Accent Color</label>
                            <input type="color" name="accent_color" value="{{ old('accent_color', $landingPage->accent_color ?? '#FF6A00') }}"
                                   class="w-10 h-8 rounded cursor-pointer border border-gray-200" style="padding: 2px;">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
