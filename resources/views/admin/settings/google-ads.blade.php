@extends('layouts.admin')
@section('title', 'Google Ads Settings')
@section('content')

{{-- ===== STICKY TOP ACTION BAR ===== --}}
<div style="position:sticky;top:64px;z-index:50;background:#f5f6f8;padding-top:12px;padding-bottom:12px;margin-top:-12px;margin-bottom:16px;">
    <div class="bg-white border border-gray-200 shadow-sm px-5 py-3" style="border-radius: 4px !important;">
        <div class="flex flex-wrap items-center justify-between gap-4">
            {{-- Left: Page Title with brand icon --}}
            <div class="flex items-center gap-4">
                <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                    <i data-lucide="settings" class="w-4 h-4" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                </div>
                <div>
                    <span class="text-[14px] font-black text-gray-900 uppercase tracking-tight">Google Ads API Settings</span>
                    <span class="block text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5">Manage Google Ads API Credentials</span>
                </div>
            </div>

            {{-- Right: Actions --}}
            <div class="flex items-center gap-3">
                <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100" style="border-radius: 4px !important;" title="Reload Page">
                    <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm flex items-center gap-2" style="border-radius: 4px !important;">
    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
    <span class="font-bold">{{ session('success') }}</span>
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-5xl mx-auto">
    <!-- Google Ads Credentials Box -->
    <div class="bg-white border border-gray-200 shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700 transition-colors md:col-span-2" style="border-radius: 4px !important;">
        <form action="{{ route('admin.google-ads.update') }}" method="POST" class="h-full flex flex-col">
            @csrf
            
            <div class="flex-1 space-y-6">
                <div class="flex items-center justify-between border-b border-gray-100 pb-3 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <div class="flex items-center justify-center" style="width: 28px; height: 28px; background-color: #ea4335 !important; border: none !important; border-radius: 4px !important;">
                            <i data-lucide="globe" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                        </div>
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest dark:text-white">Google Ads API Credentials</h3>
                    </div>
                    @if($settings->google_ads_developer_token ?? false)
                        <span class="flex items-center gap-1.5 px-2.5 py-1 text-[9px] font-black uppercase tracking-widest" style="background-color: #dcfce7 !important; color: #15803d !important; border: 1.5px solid #86efac !important; border-radius: 4px !important;">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-600 animate-pulse"></span>
                            Active
                        </span>
                    @else
                        <span class="flex items-center gap-1.5 px-2.5 py-1 text-[9px] font-black uppercase tracking-widest" style="background-color: #fee2e2 !important; color: #dc2626 !important; border: 1.5px solid #fca5a5 !important; border-radius: 4px !important;">
                            <span class="w-1.5 h-1.5 rounded-full bg-red-600"></span>
                            Inactive
                        </span>
                    @endif
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] font-black text-gray-900 uppercase tracking-widest mb-2 block dark:text-gray-300">Client ID</label>
                        <input type="text" name="google_ads_client_id" value="{{ old('google_ads_client_id', $settings->google_ads_client_id ?? '') }}" placeholder="Enter Google Client ID"
                            style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;"
                            class="w-full bg-white px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white shadow-sm font-semibold">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-900 uppercase tracking-widest mb-2 block dark:text-gray-300">Client Secret</label>
                        <input type="password" name="google_ads_client_secret" value="{{ old('google_ads_client_secret', $settings->google_ads_client_secret ?? '') }}" placeholder="Enter Google Client Secret"
                            style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;"
                            class="w-full bg-white px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white shadow-sm font-semibold">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-900 uppercase tracking-widest mb-2 block dark:text-gray-300">Developer Token</label>
                        <input type="text" name="google_ads_developer_token" value="{{ old('google_ads_developer_token', $settings->google_ads_developer_token ?? '') }}" placeholder="Enter Developer Token"
                            style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;"
                            class="w-full bg-white px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white shadow-sm font-semibold">
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-gray-900 uppercase tracking-widest mb-2 block dark:text-gray-300">Manager Account ID (MCC)</label>
                        <input type="text" name="google_ads_manager_id" value="{{ old('google_ads_manager_id', $settings->google_ads_manager_id ?? '') }}" placeholder="e.g. 123-456-7890"
                            style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;"
                            class="w-full bg-white px-4 py-3 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 dark:bg-gray-900 dark:border-gray-600 dark:text-white shadow-sm font-semibold">
                    </div>
                </div>
                
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wide leading-relaxed">These credentials are required to fetch real-time analytics from Google Ads API. Make sure your Google Cloud project has the Google Ads API enabled.</p>
            </div>

            <div class="pt-6 mt-6 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                <button type="submit" class="w-full sm:w-auto px-10 py-3 text-xs font-black text-white uppercase tracking-widest transition-all shadow-md cursor-pointer flex items-center justify-center gap-2"
                        style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;">
                    <i data-lucide="save" class="w-4 h-4" style="color: #ffffff !important;"></i> SAVE CREDENTIALS
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<style>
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
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }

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
