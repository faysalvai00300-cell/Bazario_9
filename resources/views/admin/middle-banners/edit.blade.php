@extends('layouts.admin')
@section('title', 'Edit Middle Banner')
@section('content')

<div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
    <div class="bg-white p-3 rounded shadow-sm border border-gray-300" style="border-radius: 4px !important;">
        <div class="flex flex-wrap items-center justify-between gap-6">
            {{-- Left Side: Title & Reload --}}
            <div class="flex items-center gap-4">
                <h3 class="text-[12px] font-black text-gray-800 flex items-center gap-1.5 uppercase tracking-wide shrink-0 mr-2">
                    <i data-lucide="image" class="w-4 h-4 text-rose-500"></i>
                    <span>Banners</span>
                </h3>

                <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload Page" style="border-radius: 4px !important;">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </button>
            </div>
            
            {{-- Right Side: Back Button & Title Indicator --}}
            <div class="flex items-center gap-4 ml-auto">
                <a href="{{ route('admin.middle-banners.index') }}" class="px-4 py-1.5 bg-slate-800 text-white rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-900 transition shadow-sm cursor-pointer" style="text-decoration: none; border-radius: 4px !important; border: none !important;">
                    <i data-lucide="arrow-left" class="w-3.5 h-3.5 text-white"></i> Back to Middle Banners
                </a>
                
                <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                    <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
                    Edit Middle Banner
                </span>
            </div>
        </div>
    </div>
</div>

<div class="bg-white border border-gray-200 shadow-sm overflow-hidden max-w-5xl mx-auto dark:bg-gray-800 dark:border-gray-700" style="border-radius: 4px !important; border-top: 4px solid #FF6A00 !important;">
    <div class="px-5 py-3 border-b border-gray-100 bg-white dark:bg-gray-850">
        <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest dark:text-white">Middle Banner Details</span>
    </div>
    
    <form action="{{ route('admin.middle-banners.update', $banner) }}" method="POST" enctype="multipart/form-data" class="p-6">
        @csrf
        @method('PUT')
        
        @if ($errors->any())
        <div class="mb-5 p-4 rounded bg-red-50 border border-red-100 dark:bg-red-900/20 dark:border-red-900/30">
            <ul class="list-disc list-inside text-sm text-red-600 dark:text-red-400">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Left Column: Media / Image --}}
            <div class="space-y-5">
                <div>
                    <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Banner Image URL</label>
                    <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                        <i data-lucide="link" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                        <input type="url" name="image_url" id="image_url_input" value="{{ old('image_url', $banner->image && Str::startsWith($banner->image, 'http') ? $banner->image : '') }}" 
                            placeholder="https://example.com/banner.jpg"
                            class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                            style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                    </div>
                    <p class="text-gray-400 text-[10px] font-semibold mt-1.5 dark:text-gray-500">Provide an image URL, or upload an image file below.</p>
                </div>

                <div>
                    <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Banner Image</label>
                    <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                        <i data-lucide="image" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                        <input type="file" name="image" id="image_input" accept="image/*"
                            class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-[11px] file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 dark:file:bg-orange-900/30 dark:file:text-orange-400"
                            style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                    </div>
                    <p class="text-gray-400 text-[10px] font-semibold mt-1.5 dark:text-gray-500">Recommended size: 1200x300px (Wide), max 3MB.</p>

                    <!-- Image Preview Area -->
                    <div id="image_preview_container" class="mt-3 {{ $banner->image ? '' : 'hidden' }}">
                        <img id="image_preview" src="{{ $banner->image_url }}" alt="Banner Preview" class="h-32 w-full object-cover rounded border-2 border-dashed border-[#FF6A00]/50 p-1.5 bg-orange-50 dark:bg-orange-900/20">
                    </div>
                </div>
            </div>

            {{-- Right Column: Input Texts & Settings --}}
            <div class="space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-4">
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Title (Heading)</label>
                        <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                            <i data-lucide="type" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="title" value="{{ old('title', $banner->title) }}" 
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Subtitle / Description</label>
                        <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                            <i data-lucide="align-left" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" 
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Badge Text (e.g. Limited Offer)</label>
                        <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                            <i data-lucide="tag" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" 
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Button Text</label>
                        <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                            <i data-lucide="mouse-pointer" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" 
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] font-black uppercase text-gray-650 mb-1.5 block tracking-widest dark:text-gray-300">Link URL</label>
                        <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-orange-500/50 focus-within:border-transparent transition-all px-3 py-1 bg-white dark:bg-gray-900 dark:border-gray-700">
                            <i data-lucide="external-link" class="text-slate-400 dark:text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="link" value="{{ old('link', $banner->link) }}" 
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 dark:text-white"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-orange-200/30">
                    <div class="bg-orange-50 border border-dashed border-[#FF6A00]/50 p-4 rounded space-y-3 dark:bg-orange-950/20 dark:border-orange-500/30">
                        <div class="flex items-center gap-3">
                            <input type="hidden" name="show_on_desktop" value="0">
                            <input type="checkbox" name="show_on_desktop" id="show_on_desktop" value="1" {{ old('show_on_desktop', $banner->show_on_desktop) ? 'checked' : '' }} 
                                class="w-4 h-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500 dark:bg-gray-850 dark:border-gray-700">
                            <div class="flex items-center gap-2 cursor-pointer">
                                <i data-lucide="monitor" class="w-4 h-4 text-[#FF6A00] dark:text-orange-400"></i>
                                <label for="show_on_desktop" class="text-[12px] font-bold text-gray-750 cursor-pointer dark:text-gray-300" style="display: inline !important; margin: 0 !important; padding: 0 !important;">Show on PC</label>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <input type="hidden" name="show_on_mobile" value="0">
                            <input type="checkbox" name="show_on_mobile" id="show_on_mobile" value="1" {{ old('show_on_mobile', $banner->show_on_mobile) ? 'checked' : '' }} 
                                class="w-4 h-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500 dark:bg-gray-850 dark:border-gray-700">
                            <div class="flex items-center gap-2 cursor-pointer">
                                <i data-lucide="smartphone" class="w-4 h-4 text-[#FF6A00] dark:text-orange-400"></i>
                                <label for="show_on_mobile" class="text-[12px] font-bold text-gray-750 cursor-pointer dark:text-gray-300" style="display: inline !important; margin: 0 !important; padding: 0 !important;">Show on Mobile</label>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 pt-2 border-t border-orange-200/40 dark:border-orange-900/30">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} 
                                class="w-4 h-4 rounded border-gray-300 text-orange-600 focus:ring-orange-500 dark:bg-gray-850 dark:border-gray-700">
                            <div class="flex items-center gap-2 cursor-pointer">
                                <i data-lucide="sparkles" class="w-4 h-4 text-[#FF6A00] dark:text-orange-400"></i>
                                <label for="is_active" class="text-[12px] font-bold text-gray-750 cursor-pointer dark:text-gray-300" style="display: inline !important; margin: 0 !important; padding: 0 !important;">Display Active Promo</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-8 pt-4 border-t border-orange-200/30">
            <a href="{{ route('admin.middle-banners.index') }}" class="px-6 py-2.5 rounded border border-gray-200 text-gray-700 font-semibold hover:bg-gray-50 transition dark:border-gray-700 dark:text-gray-400 dark:hover:bg-gray-900 flex items-center gap-1.5 text-xs">
                <i data-lucide="x-circle" class="w-4 h-4"></i> Cancel
            </a>
            <button type="submit" class="admin-primary-btn px-6 py-2.5 rounded font-bold transition-colors shadow-sm flex items-center gap-1.5 text-xs cursor-pointer">
                <i data-lucide="save" class="w-4 h-4"></i> Update Middle Banner
            </button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    const imageUrlInput = document.getElementById('image_url_input');
    const imageInput = document.getElementById('image_input');
    const previewContainer = document.getElementById('image_preview_container');
    const previewImage = document.getElementById('image_preview');

    function updatePreview() {
        if (imageInput.files && imageInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('hidden');
            }
            reader.readAsDataURL(imageInput.files[0]);
        } else if (imageUrlInput.value.trim() !== '') {
            previewImage.src = imageUrlInput.value.trim();
            previewContainer.classList.remove('hidden');
        } else {
            // Restore default banner image if editing
            const originalUrl = "{{ $banner->image_url ?? '' }}";
            if (originalUrl) {
                previewImage.src = originalUrl;
                previewContainer.classList.remove('hidden');
            } else {
                previewImage.src = '';
                previewContainer.classList.add('hidden');
            }
        }
    }

    imageInput.addEventListener('change', updatePreview);
    imageUrlInput.addEventListener('input', updatePreview);
    imageUrlInput.addEventListener('change', updatePreview);
</script>
@endpush

@endsection
