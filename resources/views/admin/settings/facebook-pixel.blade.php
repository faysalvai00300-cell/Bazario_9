@extends('layouts.admin')
@section('title', 'Facebook Pixel & CAPI')
@section('content')

<style>
    /* Absolute Style Reset to bypass the admin dashboard global label styles */
    #facebook-settings-container label {
        text-transform: none !important;
        color: inherit !important;
        letter-spacing: normal !important;
        margin-bottom: 0 !important;
        font-weight: inherit !important;
    }
    
    /* Make sure placeholder text contrast is high */
    .fb-dark-input::placeholder {
        color: #94a3b8 !important;
    }

    /* Set border radius of all save buttons to a sleek, premium, sharper 4px */
    #facebook-settings-container button[type="submit"] {
        border-radius: 4px !important;
    }

    /* Premium FB Card Header Styling */
    .fb-header-card {
        padding: 14px 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        border-bottom: 1px solid #e2e8f0 !important;
        transition: all 0.2s ease-in-out !important;
    }

    .fb-header-card h3 {
        font-size: 13px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin: 0 !important;
        line-height: 1.1 !important;
    }

    .fb-header-card p {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin-top: 5px !important;
        margin-bottom: 0 !important;
        line-height: 1.3 !important;
    }

    .header-fb-pixel {
        background-color: #eff6ff !important;
        border-bottom: 1px solid #dbeafe !important;
    }

    .header-fb-capi {
        background-color: #ecfdf5 !important;
        border-bottom: 1px solid #d1fae5 !important;
    }

    .header-fb-marketing {
        background-color: #f5f3ff !important;
        border-bottom: 1px solid #ddd6fe !important;
    }

    .fb-header-marketing-grid {
        display: grid !important;
        grid-template-columns: repeat(1, minmax(0, 1fr)) !important;
        gap: 16px !important;
        align-items: center !important;
    }
    @media (min-width: 768px) {
        .fb-header-marketing-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
            gap: 24px !important;
        }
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

<div id="facebook-settings-container">
    <!-- Sticky Single-line Action Header (Same as All Orders & Profile Settings) -->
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
                        Facebook Pixel & CAPI Settings
                    </span>
                </div>
                
                {{-- ===== QUICK UTILITY LINKS ===== --}}
                <div class="flex items-center gap-3">
                    <a href="https://business.facebook.com/events_manager2/" target="_blank" class="px-4 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition shadow-sm cursor-pointer">
                        <i data-lucide="sliders" style="width: 14px; height: 14px;" class="text-slate-500"></i> Events Manager
                    </a>
                    <a href="https://developers.facebook.com/" target="_blank" class="px-4 py-1.5 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition shadow-sm cursor-pointer">
                        <i data-lucide="code-2" style="width: 14px; height: 14px;" class="text-slate-500"></i> FB Developers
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
        <!-- Facebook Pixel Box -->
        <div class="border border-gray-200 rounded-[16px] overflow-hidden"
             style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; border-left: 4px solid #3b82f6 !important; background-color: #f8faff !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
            <form action="{{ route('admin.facebook-pixel.update') }}" method="POST" class="flex-1 flex flex-col m-0">
                @csrf
                <!-- Hidden field to preserve CAPI token when saving Pixel ID -->
                <input type="hidden" name="facebook_access_token" value="{{ old('facebook_access_token', $settings->facebook_access_token ?? '') }}">
                
                <!-- Card Header -->
                <div class="fb-header-card header-fb-pixel">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center text-white" style="background-color: #1877f2 !important; border: none !important;">
                            <svg viewBox="0 0 24 24" fill="currentColor" style="width: 18px; height: 18px; color: #ffffff !important; display: block;">
                                <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 4.84 3.44 8.87 8 9.8V15H8v-3h2V9.5C10 7.57 11.57 6 13.5 6H16v3h-2c-.55 0-1 .45-1 1V12h3v3h-3v6.8c4.56-.93 8-4.96 8-9.8z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 style="color: #1e3a8a !important;">Facebook Pixel</h3>
                            <p style="color: #6b7280 !important;">Frontend user activity tracking</p>
                        </div>
                    </div>
                    @if($settings->facebook_pixel_id)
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
                <div class="p-5 flex-1 flex flex-col justify-between border-t border-gray-200" style="background-color: #f8faff !important;">
                    <div class="space-y-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Facebook Pixel ID</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#3b82f6]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#3b82f6]/40">
                                <i data-lucide="code" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="facebook_pixel_id" value="{{ old('facebook_pixel_id', $settings->facebook_pixel_id ?? '') }}" placeholder="e.g. 123456789012345"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 fb-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                            <p class="text-[10px] text-gray-500 mt-2 font-semibold">Enter your Pixel ID to enable frontend tracking.</p>
                        </div>
                    </div>

                    <div class="pt-4 mt-6 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer" style="background-color: #3b82f6 !important;">
                            <i data-lucide="save" style="width: 14px; height: 14px; stroke-width: 2.5;"></i> Save Pixel ID
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Conversions API Box -->
        <div class="border border-gray-200 rounded-[16px] overflow-hidden"
             style="display: flex; flex-direction: column; justify-content: space-between; height: 100%; border-left: 4px solid #10b981 !important; background-color: #f6fdfa !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
            <form action="{{ route('admin.facebook-pixel.update') }}" method="POST" class="flex-1 flex flex-col m-0">
                @csrf
                <!-- Hidden field to preserve Pixel ID when saving CAPI token -->
                <input type="hidden" name="facebook_pixel_id" value="{{ old('facebook_pixel_id', $settings->facebook_pixel_id ?? '') }}">
                
                <!-- Card Header -->
                <div class="fb-header-card header-fb-capi">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center text-white text-[10px] font-black uppercase tracking-wider" style="background-color: #10b981 !important; border: none !important;">
                            API
                        </div>
                        <div>
                            <h3 style="color: #065f46 !important;">Conversions API (CAPI)</h3>
                            <p style="color: #6b7280 !important;">Server-side event tracking</p>
                        </div>
                    </div>
                    @if($settings->facebook_access_token)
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
                <div class="p-5 flex-1 flex flex-col justify-between border-t border-gray-200" style="background-color: #f6fdfa !important;">
                    <div class="space-y-4">
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">CAPI Access Token</label>
                            <div class="flex items-start w-full border rounded focus-within:ring-2 focus-within:ring-[#10b981]/50 focus-within:border-transparent transition-all px-3 py-2 bg-white border-[#10b981]/40">
                                <i data-lucide="shield-check" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px; margin-top: 3px;"></i>
                                <textarea name="facebook_access_token" rows="3" placeholder="EAAB..."
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-0.5 fb-dark-input resize-y"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">{{ old('facebook_access_token', $settings->facebook_access_token ?? '') }}</textarea>
                            </div>
                            <p class="text-[10px] text-gray-500 mt-2 font-semibold leading-relaxed">Required for server-side event tracking. Generate from Events Manager.</p>
                        </div>
                    </div>

                    <div class="pt-4 mt-6 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer" style="background-color: #10b981 !important;">
                            <i data-lucide="save" style="width: 14px; height: 14px; stroke-width: 2.5;"></i> Save CAPI Token
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="mt-8">
        <!-- Ads Manager & Marketing API Box -->
        <div class="border border-gray-200 rounded-[16px] overflow-hidden"
             style="border-left: 4px solid #8b5cf6 !important; background-color: #faf9ff !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
            <form action="{{ route('admin.facebook-pixel.update') }}" method="POST" autocomplete="off" class="m-0">
                @csrf
                <!-- Dummy inputs to fool Chrome Autofill and prevent automatic injection -->
                <input type="text" style="display:none;" autocomplete="username" />
                <input type="password" style="display:none;" autocomplete="current-password" />

                <!-- Preserve other fields -->
                <input type="hidden" name="facebook_pixel_id" value="{{ old('facebook_pixel_id', $settings->facebook_pixel_id ?? '') }}">
                <input type="hidden" name="facebook_access_token" value="{{ old('facebook_access_token', $settings->facebook_access_token ?? '') }}">
                
                <!-- Card Header -->
                <div class="fb-header-card header-fb-marketing fb-header-marketing-grid">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center text-white text-[10px] font-black uppercase tracking-wider" style="background-color: #8b5cf6 !important; border: none !important;">
                            API
                        </div>
                        <div>
                            <h3 style="color: #4c1d95 !important;">Facebook Marketing API</h3>
                            <p style="color: #6b7280 !important;">Ads Manager & Campaigns analytical integration</p>
                        </div>
                    </div>
                    
                    <!-- Explanation Badge in English -->
                    <div class="hidden md:flex items-start gap-2.5 w-full" style="background-color: #faf5ff !important; border: 1px solid #f3e8ff !important; border-left: 3px solid #7c3aed !important; padding: 10px 14px !important; border-radius: 0px !important; box-shadow: 0 4px 15px rgba(124, 58, 237, 0.02) !important;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="text-violet-600 flex-shrink-0" style="width: 15px; height: 15px; margin-top: 2px;">
                            <circle cx="12" cy="12" r="10"></circle>
                            <line x1="12" y1="16" x2="12" y2="12"></line>
                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                        </svg>
                        <p style="margin: 0 !important; font-size: 11.5px !important; color: #1e1b4b !important; font-weight: 550 !important; line-height: 1.45 !important; text-transform: none !important; letter-spacing: normal !important; text-align: left;">
                            <span class="font-bold block uppercase text-[9.5px] tracking-wider text-violet-700 mb-0.5">What happens if activated?</span>
                            Enables automated product catalog syncing, live campaign performance reporting, and ads ROI analytics directly inside your store's dashboard.
                        </p>
                    </div>
                </div>

                <div class="p-6 border-t border-gray-200 space-y-6" style="background-color: #faf9ff !important;">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Facebook App ID</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#8b5cf6]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#8b5cf6]/40">
                                <i data-lucide="app-window" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="facebook_app_id" value="{{ old('facebook_app_id', $settings->facebook_app_id ?? '') }}" placeholder="e.g. 567890123456789" autocomplete="off"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 fb-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Facebook App Secret</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#8b5cf6]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#8b5cf6]/40">
                                <i data-lucide="lock" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="password" name="facebook_app_secret" value="{{ old('facebook_app_secret', $settings->facebook_app_secret ?? '') }}" placeholder="••••••••••••••••" autocomplete="new-password"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 fb-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Facebook Ad Account ID</label>
                        <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#8b5cf6]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#8b5cf6]/40">
                            <i data-lucide="user" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                            <input type="text" name="facebook_ad_account_id" value="{{ old('facebook_ad_account_id', $settings->facebook_ad_account_id ?? '') }}" placeholder="e.g. 123456789 (Enter without 'act_' prefix)" autocomplete="off"
                                class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 fb-dark-input"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                        </div>
                        <p class="text-[10px] text-gray-500 mt-2 font-semibold">Enter your Ad Account ID without 'act_' prefix.</p>
                    </div>

                    <div class="pt-4 border-t border-gray-200 flex justify-end">
                        <button type="submit" class="px-5 py-2.5 bg-[#8b5cf6] hover:bg-violet-700 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer" style="background-color: #8b5cf6;">
                            <i data-lucide="save" style="width: 14px; height: 14px; stroke-width: 2.5;"></i> Save Marketing API Settings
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
