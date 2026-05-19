@extends('layouts.admin')
@section('title', 'Payment Gateway Settings')

@section('content')

{{-- ===== BULLETPROOF CUSTOM CSS SWITCHES (BYPASSES JIT COMPILATION DEPS) ===== --}}
<style>
    /* Bulletproof premium custom switches */
    .switch-capsule {
        position: relative !important;
        display: inline-block !important;
        width: 38px !important;
        height: 20px !important;
        background-color: #cbd5e1 !important; /* Bold, high-contrast slate-300 gray */
        border-radius: 9999px !important;
        transition: background-color 0.2s ease-in-out !important;
        cursor: pointer !important;
        border: 1.5px solid #cbd5e1 !important;
    }
    
    .switch-knob {
        position: absolute !important;
        top: 1px !important;
        left: 1px !important;
        width: 15px !important;
        height: 15px !important;
        background-color: #ffffff !important;
        border-radius: 50% !important;
        transition: transform 0.2s ease-in-out !important;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3) !important;
    }
    
    /* Strictly force layout to bypass global display: block !important label styles */
    .switch-label-container {
        display: inline-flex !important;
        align-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
        cursor: pointer !important;
        height: 20px !important; /* Matches switch capsule height exactly */
    }
    
    /* Checked switch background color */
    .switch-checkbox:checked + .switch-capsule {
        background-color: var(--active-color, #2563eb) !important;
        border-color: var(--active-color, #2563eb) !important;
    }
    
    /* Checked switch knob translation */
    .switch-checkbox:checked + .switch-capsule .switch-knob {
        transform: translateX(18px) !important;
    }
    
    /* Text labels dynamic visibility and vertical alignment */
    .status-active-label {
        display: none !important;
        line-height: 1 !important;
        align-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 20px !important;
    }
    
    .status-disabled-label {
        display: inline-flex !important;
        line-height: 1 !important;
        align-items: center !important;
        margin: 0 !important;
        padding: 0 !important;
        height: 20px !important;
    }
    
    .switch-checkbox:checked ~ .status-active-label {
        display: inline-flex !important;
    }
    
    .switch-checkbox:checked ~ .status-disabled-label {
        display: none !important;
    }
    
    /* Premium, Realistic elevated Card styles */
    .admin-card {
        border-radius: 4px !important;
        background-color: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        /* Layered premium shadow + fine outer stroke */
        box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02), 0 0 0 1px rgba(15, 23, 42, 0.03) !important;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }
    
    .admin-card:hover {
        border-color: #cbd5e1 !important;
        /* Expanded realistic float shadow on hover */
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.08), 0 10px 10px -5px rgba(15, 23, 42, 0.04), 0 0 0 1px rgba(15, 23, 42, 0.05) !important;
        transform: translateY(-2px) !important;
    }
    
    /* Premium background tints for Payment Gateway cards */
    .bkash-card {
        background-color: #fff5f8 !important; /* Extremely soft, premium pink tint */
        border-top: 4px solid #D12053 !important;
    }
    
    .nagad-card {
        background-color: #fffaf4 !important; /* Extremely soft, premium orange tint */
        border-top: 4px solid #F7931E !important;
    }
    
    .ssl-card {
        background-color: #f5f9ff !important; /* Extremely soft, premium light blue tint */
        border-top: 4px solid #2563eb !important;
    }
    
    /* High-end recessed input fields - STRICTLY FORCE 4PX RADIUS & SOFT SLATE-200 BORDER DEFEATING GLOBAL STYLES */
    #payment-page .bkash-input,
    #payment-page .nagad-input,
    #payment-page .ssl-input,
    #payment-page input[type="text"], 
    #payment-page input[type="email"], 
    #payment-page input[type="url"], 
    #payment-page input[type="password"], 
    #payment-page select, 
    #payment-page textarea {
        border-radius: 4px !important;
        border: 1px solid #e2e8f0 !important; /* Soft elegant premium slate-200 instead of harsh dark gray/black! */
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, 0.02) !important; /* Elegant subtle inset shadow */
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        background-color: #ffffff !important;
        padding: 10px 14px !important;
        font-size: 13px !important;
        color: #334155 !important; /* Softer luxurious text color instead of absolute black */
        outline: none !important;
        width: 100% !important;
    }
    
    #payment-page .bkash-input:hover,
    #payment-page .nagad-input:hover,
    #payment-page .ssl-input:hover,
    #payment-page input[type="text"]:hover, 
    #payment-page input[type="email"]:hover, 
    #payment-page input[type="url"]:hover, 
    #payment-page input[type="password"]:hover, 
    #payment-page select:hover, 
    #payment-page textarea:hover {
        border-color: #cbd5e1 !important;
    }
    
    #payment-page .bkash-input:focus,
    #payment-page .nagad-input:focus,
    #payment-page .ssl-input:focus,
    #payment-page input[type="text"]:focus, 
    #payment-page input[type="email"]:focus, 
    #payment-page input[type="url"]:focus, 
    #payment-page input[type="password"]:focus, 
    #payment-page select:focus, 
    #payment-page textarea:focus {
        border-color: #7b3fc4 !important; /* Sophisticated Brand purple focus border */
        box-shadow: 0 0 0 3px rgba(123, 63, 196, 0.12), inset 0 1px 2px rgba(15, 23, 42, 0.02) !important;
    }
    
    /* Unified Brand Purple Save Buttons */
    .payment-save-btn {
        background: linear-gradient(135deg, #7b3fc4, #5b2a99) !important;
        border-radius: 4px !important;
        color: #ffffff !important;
        transition: all 0.2s ease-in-out !important;
    }
    
    .payment-save-btn:hover {
        background: linear-gradient(135deg, #8a4fd4, #6b3ab0) !important;
        transform: translateY(-1px) !important;
        box-shadow: 0 4px 12px rgba(123, 63, 196, 0.2) !important;
    }
    
    .payment-save-btn:active {
        transform: translateY(0) !important;
        scale: 0.98 !important;
    }
</style>

<div id="payment-page">
    
    {{-- ===== SUCCESS/ERROR NOTIFICATIONS ===== --}}
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm flex items-center gap-2" style="border-radius: 4px !important;">
        <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
        {{ session('success') }}
    </div>
    @endif

    {{-- ===== PREMIUM TOP HEADER (MATCHES ALL ORDERS/REVIEWS) ===== --}}
    <div class="page-header shadow-sm mb-6" style="border-radius: 4px !important; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02) !important;">
        <div class="flex items-center gap-4">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="width: 2.25rem; height: 2.25rem; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="shield-check" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight leading-none" style="margin: 0;">Payment Gateway Settings</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5" style="margin: 0; letter-spacing: 0.05em;">Configure individual API credentials and active status for merchant gateway accounts</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="location.reload()" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-500 border border-gray-200 shadow-sm flex items-center justify-center transition cursor-pointer" style="border-radius: 8px !important;" title="Reload Page">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    {{-- ===== GATEWAYS GRID ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch mb-8">
        
        <!-- bKash Configuration Box (Top Pink Stripe) -->
        <div class="admin-card bkash-card flex flex-col h-full shadow-sm">
            <form action="{{ route('admin.settings.payment.update') }}" method="POST" class="flex flex-col h-full">
                @csrf
                @method('PUT')
                <div class="p-6 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-pink-200/30">
                            <div class="flex items-center gap-5">
                                <div class="w-9 h-9 flex items-center justify-center bg-white shadow-sm shrink-0" style="background-color: #ffffff !important; border: none !important; border-radius: 4px !important;">
                                    <img src="https://download.logo.wine/logo/BKash/BKash-Logo.wine.png" 
                                         onerror="this.src='https://raw.githubusercontent.com/faysa1mahamudpo/payment-gateways/main/bkash.png'; this.onerror=null;" 
                                         class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">bKash Merchant</h3>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Checkout API Integration</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="is_bkash_active" value="0">
                                    <input type="checkbox" name="is_bkash_active" value="1" {{ old('is_bkash_active', $settings->is_bkash_active ?? false) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #D12053 !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Disabled</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #D12053 !important;">Active</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">App Key</label>
                                <input type="text" name="bkash_app_key" value="{{ old('bkash_app_key', $settings->bkash_app_key ?? '') }}" placeholder="Enter bKash App Key" class="bkash-input">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">App Secret</label>
                                <input type="password" name="bkash_app_secret" value="{{ old('bkash_app_secret', $settings->bkash_app_secret ?? '') }}" placeholder="Enter bKash App Secret" class="bkash-input">
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Username</label>
                                    <input type="text" name="bkash_username" value="{{ old('bkash_username', $settings->bkash_username ?? '') }}" placeholder="Merchant User" class="bkash-input">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Password</label>
                                    <input type="password" name="bkash_password" value="{{ old('bkash_password', $settings->bkash_password ?? '') }}" placeholder="Merchant Pass" class="bkash-input">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-pink-200/30">
                        <button type="submit" class="payment-save-btn w-full text-[10px] font-black uppercase tracking-widest py-3 shadow-md border-none cursor-pointer flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Save bKash Configuration
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Nagad Configuration Box (Top Orange Stripe) -->
        <div class="admin-card nagad-card flex flex-col h-full shadow-sm">
            <form action="{{ route('admin.settings.payment.update') }}" method="POST" class="flex flex-col h-full">
                @csrf
                @method('PUT')
                <div class="p-6 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-orange-200/30">
                            <div class="flex items-center gap-5">
                                <div class="w-9 h-9 flex items-center justify-center bg-white shadow-sm shrink-0" style="background-color: #ffffff !important; border: none !important; border-radius: 4px !important;">
                                    <img src="https://download.logo.wine/logo/Nagad/Nagad-Logo.wine.png" 
                                         onerror="this.src='https://raw.githubusercontent.com/faysa1mahamudpo/payment-gateways/main/nagad.png'; this.onerror=null;" 
                                         class="w-full h-full object-contain">
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">Nagad Gateway</h3>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Merchant API Integration</p>
                                </div>
                            </div>
                            <div class="flex items-center">
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="is_nagad_active" value="0">
                                    <input type="checkbox" name="is_nagad_active" value="1" {{ old('is_nagad_active', $settings->is_nagad_active ?? false) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #F7931E !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Disabled</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #F7931E !important;">Active</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="space-y-5">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Merchant ID</label>
                                    <input type="text" name="nagad_merchant_id" value="{{ old('nagad_merchant_id', $settings->nagad_merchant_id ?? '') }}" placeholder="Nagad ID" class="nagad-input">
                                </div>
                                <div>
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Nagad Number</label>
                                    <input type="text" name="nagad_merchant_number" value="{{ old('nagad_merchant_number', $settings->nagad_merchant_number ?? '') }}" placeholder="017XXXXXXXX" class="nagad-input">
                                </div>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Public Key</label>
                                <textarea name="nagad_public_key" placeholder="Paste Nagad Public Key here" class="nagad-input w-full font-mono text-[10px] h-[64px]" style="resize: none;">{{ old('nagad_public_key', $settings->nagad_public_key ?? '') }}</textarea>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Private Key</label>
                                <textarea name="nagad_private_key" placeholder="Paste Nagad Private Key here" class="nagad-input w-full font-mono text-[10px] h-[64px]" style="resize: none;">{{ old('nagad_private_key', $settings->nagad_private_key ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-orange-200/30">
                        <button type="submit" class="payment-save-btn w-full text-[10px] font-black uppercase tracking-widest py-3 shadow-md border-none cursor-pointer flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Save Nagad Configuration
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- SSLCommerz Configuration Box (Top Blue Stripe) -->
        <div class="admin-card ssl-card flex flex-col h-full shadow-sm">
            <form action="{{ route('admin.settings.payment.update') }}" method="POST" class="flex flex-col h-full">
                @csrf
                @method('PUT')
                <div class="p-6 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-blue-200/30">
                            <div class="flex items-center gap-5">
                                <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #2563eb !important; border: none !important; border-radius: 4px !important;">
                                    <i data-lucide="shield-check" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">SSLCommerz</h3>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Visa / Mastercard Portal</p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2">
                                <!-- Sandbox Mode Switch -->
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="ssl_is_test" value="0">
                                    <input type="checkbox" name="ssl_is_test" value="1" {{ old('ssl_is_test', $settings->ssl_is_test ?? true) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #2563eb !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Live Mode</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #2563eb !important;">Sandbox</span>
                                </label>
                                
                                <!-- Live Active Status Switch -->
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="is_ssl_active" value="0">
                                    <input type="checkbox" name="is_ssl_active" value="1" {{ old('is_ssl_active', $settings->is_ssl_active ?? false) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #2563eb !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Disabled</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #2563eb !important;">Active</span>
                                </label>
                            </div>
                        </div>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Store ID</label>
                                <input type="text" name="ssl_store_id" value="{{ old('ssl_store_id', $settings->ssl_store_id ?? '') }}" placeholder="Enter SSL Store ID" class="ssl-input">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Store Password</label>
                                <input type="password" name="ssl_store_password" value="{{ old('ssl_store_password', $settings->ssl_store_password ?? '') }}" placeholder="Enter Store Password" class="ssl-input">
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-blue-200/30">
                        <button type="submit" class="payment-save-btn w-full text-[10px] font-black uppercase tracking-widest py-3 shadow-md border-none cursor-pointer flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Save SSLCommerz Configuration
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>
</div>

@endsection
