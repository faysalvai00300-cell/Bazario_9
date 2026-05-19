@extends('layouts.admin')
@section('title', 'TikTok Pixel & Events API')
@section('content')

<style>
    /* Absolute Style Reset to bypass the admin dashboard global label styles */
    #tiktok-settings-container label {
        text-transform: none !important;
        color: inherit !important;
        letter-spacing: normal !important;
        margin-bottom: 0 !important;
        font-weight: inherit !important;
    }
    
    /* Make sure placeholder text contrast is high */
    .tt-dark-input::placeholder {
        color: #94a3b8 !important;
    }

    /* Set border radius of all save buttons to a sleek, premium, sharper 4px */
    #tiktok-settings-container button[type="submit"] {
        border-radius: 4px !important;
    }

    /* Premium TT Card Header Styling */
    .tt-header-card {
        padding: 14px 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        border-bottom: 1px solid #e2e8f0 !important;
        transition: all 0.2s ease-in-out !important;
    }

    .tt-header-card h3 {
        font-size: 13px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin: 0 !important;
        line-height: 1.1 !important;
    }

    .tt-header-card p {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin-top: 5px !important;
        margin-bottom: 0 !important;
        line-height: 1.3 !important;
    }

    .header-tt-pixel {
        background-color: #fff1f2 !important;
        border-bottom: 1px solid #ffe4e6 !important;
    }

    .header-tt-capi {
        background-color: #e6fffc !important;
        border-bottom: 1px solid #ccfff9 !important;
    }

    @keyframes pulse-highlight {
        0% {
            box-shadow: 0 0 0 0px rgba(249, 115, 22, 0.6);
            border-color: #f97316 !important;
            background-color: rgba(254, 243, 199, 0.4) !important;
        }
        50% {
            box-shadow: 0 0 0 8px rgba(249, 115, 22, 0.3);
            border-color: #ea580c !important;
            background-color: rgba(254, 243, 199, 0.85) !important;
        }
        100% {
            box-shadow: 0 0 0 0px rgba(249, 115, 22, 0);
            border-color: #f97316 !important;
            background-color: rgba(254, 243, 199, 0.4) !important;
        }
    }
    .highlight-pulse-box {
        animation: pulse-highlight 2s infinite ease-in-out !important;
        border: 1.5px solid #f97316 !important;
        outline: none !important;
    }

    @keyframes pulse-card-highlight {
        0% {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03), 0 0 0 0px rgba(249, 115, 22, 0.6) !important;
            border-color: #f97316 !important;
        }
        50% {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03), 0 0 0 15px rgba(249, 115, 22, 0.25) !important;
            border-color: #ea580c !important;
        }
        100% {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03), 0 0 0 0px rgba(249, 115, 22, 0) !important;
            border-color: #f97316 !important;
        }
    }
    .highlight-card-pulse {
        animation: pulse-card-highlight 2s infinite ease-in-out !important;
        border-color: #f97316 !important;
    }
</style>

<div id="tiktok-settings-container">
    <!-- Sticky Single-line Action Header (Same as Facebook Pixel & All Orders) -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap items-center gap-5">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i>
                    </button>
                    
                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-rose-500 rounded-full animate-pulse"></span>
                        TikTok Pixel & Events API Settings
                    </span>
                </div>
                
                {{-- ===== QUICK UTILITY LINKS ===== --}}
                <div class="flex items-center gap-3">
                    <a href="https://ads.tiktok.com/" target="_blank" class="px-4 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition shadow-sm cursor-pointer">
                        <i data-lucide="sliders" style="width: 14px; height: 14px;" class="text-slate-500"></i> TikTok Ads Manager
                    </a>
                    <a href="https://developers.tiktok.com/" target="_blank" class="px-4 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition shadow-sm cursor-pointer">
                        <i data-lucide="code-2" style="width: 14px; height: 14px;" class="text-slate-500"></i> TikTok Developers
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded text-sm flex items-center gap-2 shadow-sm">
        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- TikTok Pixel Box -->
        <div class="border border-gray-200 rounded-[16px] overflow-hidden"
             style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; border-left: 4px solid #fe2c55 !important; background-color: #fff8f8 !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
            <form action="{{ route('admin.tiktok-pixel.update') }}" method="POST" class="flex-1 flex flex-col m-0">
                @csrf
                <!-- Hidden field to preserve TikTok Access Token when saving Pixel ID -->
                <input type="hidden" name="tiktok_access_token" value="{{ old('tiktok_access_token', $settings->tiktok_access_token ?? '') }}">
                
                <!-- Card Header -->
                <div class="tt-header-card header-tt-pixel">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center bg-black text-white" style="border: none !important;">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" style="color: #ffffff !important; display: block;"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.03 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.9-.32-1.9-.39-2.81-.12-.76.24-1.45.65-1.95 1.25-.6.69-.95 1.6-.9 2.52.05 1.24.78 2.4 1.83 3.01.89.51 1.94.7 2.96.53 1.05-.15 2-.73 2.57-1.6.43-.63.63-1.39.63-2.17V.02z"/></svg>
                        </div>
                        <div>
                            <h3 style="color: #9f1239 !important;">TikTok Pixel</h3>
                            <p style="color: #6b7280 !important;">Frontend user activity tracking</p>
                        </div>
                    </div>
                    @if($settings->tiktok_pixel_id ?? false)
                        <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Active
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-rose-50 text-rose-700 text-[10px] font-black uppercase tracking-wider border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            Inactive
                        </span>
                    @endif
                </div>
                
                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col justify-between border-t border-gray-200" style="background-color: #fff8f8 !important;">
                    <div class="space-y-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">TikTok Pixel ID</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#fe2c55]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#fe2c55]/40">
                                <i data-lucide="code" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="tiktok_pixel_id" value="{{ old('tiktok_pixel_id', $settings->tiktok_pixel_id ?? '') }}" placeholder="e.g. CCO7O7RC77B6G..."
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 tt-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                            <p class="text-[10px] text-gray-500 mt-2 font-semibold">Enter your TikTok Pixel ID to enable frontend tracking.</p>
                        </div>
                    </div>

                    <div class="pt-4 mt-6 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer" style="background-color: #fe2c55 !important;">
                            <i data-lucide="save" style="width: 14px; height: 14px; stroke-width: 2.5;"></i> Save Pixel ID
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- TikTok Events API Box -->
        <div class="border border-gray-200 rounded-[16px] overflow-hidden"
             style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; border-left: 4px solid #0d9488 !important; background-color: #f5fffe !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
            <form action="{{ route('admin.tiktok-pixel.update') }}" method="POST" class="flex-1 flex flex-col m-0">
                @csrf
                <!-- Hidden field to preserve TikTok Pixel ID when saving Events API token -->
                <input type="hidden" name="tiktok_pixel_id" value="{{ old('tiktok_pixel_id', $settings->tiktok_pixel_id ?? '') }}">
                
                <!-- Card Header -->
                <div class="tt-header-card header-tt-capi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center text-white text-[10px] font-black uppercase tracking-wider bg-[#EE1D52]" style="border: none !important;">
                            API
                        </div>
                        <div>
                            <h3 style="color: #0f766e !important;">Events API</h3>
                            <p style="color: #6b7280 !important;">Server-side event tracking</p>
                        </div>
                    </div>
                    @if($settings->tiktok_access_token ?? false)
                        <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            Active
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-rose-50 text-rose-700 text-[10px] font-black uppercase tracking-wider border border-rose-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                            Inactive
                        </span>
                    @endif
                </div>
                
                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col justify-between border-t border-gray-200" style="background-color: #f5fffe !important;">
                    <div class="space-y-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Access Token (Server-Side)</label>
                            <div class="flex items-start w-full border rounded focus-within:ring-2 focus-within:ring-[#0d9488]/50 focus-within:border-transparent transition-all px-3 py-2 bg-white border-[#0d9488]/40">
                                <i data-lucide="shield-check" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px; margin-top: 3px;"></i>
                                <textarea name="tiktok_access_token" rows="3" placeholder="Enter Access Token..."
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-0.5 tt-dark-input resize-y"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">{{ old('tiktok_access_token', $settings->tiktok_access_token ?? '') }}</textarea>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-2 font-semibold leading-relaxed">Required for server-side tracking. Generate from TikTok Ads Manager.</p>
                        </div>
                    </div>

                    <div class="pt-4 mt-6 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer" style="background-color: #0d9488 !important;">
                            <i data-lucide="save" style="width: 14px; height: 14px; stroke-width: 2.5;"></i> Save Token
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('highlight')) {
            const fields = document.querySelectorAll('input[type="text"], input[type="password"], textarea');
            const cardSet = new Set();
            
            fields.forEach(field => {
                // Highlight input wrapper/field
                const wrapper = field.closest('.border');
                const fieldTarget = (wrapper && wrapper.querySelectorAll('input, textarea').length === 1) ? wrapper : field;
                fieldTarget.classList.add('highlight-pulse-box');
                
                // Track outer card box container
                const card = field.closest('.border-gray-200') || field.closest('.border');
                if (card && card !== fieldTarget) {
                    cardSet.add(card);
                }
                
                // Clear highlight on focus
                field.addEventListener('focus', function() {
                    fieldTarget.classList.remove('highlight-pulse-box');
                    fieldTarget.style.borderColor = '';
                    fieldTarget.style.boxShadow = '';
                    fieldTarget.style.backgroundColor = '';
                    
                    if (card) {
                        card.classList.remove('highlight-card-pulse');
                        card.style.borderColor = '';
                        card.style.boxShadow = '';
                    }
                });
            });
            
            // Highlight all containing cards
            cardSet.forEach(card => {
                card.classList.add('highlight-card-pulse');
            });
            
            // Scroll to the first field and focus it
            if (fields.length > 0) {
                setTimeout(() => {
                    fields[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    fields[0].focus();
                }, 400);
            }
        }
    });
</script>
@endpush
@endsection
