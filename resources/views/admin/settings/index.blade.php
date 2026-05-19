@extends('layouts.admin')
@section('title', 'Site Settings')

@push('styles')
<style>
    /* Bulletproof Responsive 2-Column Sidebar Layout */
    .settings-container {
        display: flex;
        flex-direction: row;
        gap: 24px;
        align-items: flex-start;
        width: 100%;
        overflow-x: hidden !important; /* Absolutely prevent horizontal scrolling */
    }
    
    .settings-nav-sidebar {
        width: 300px;
        flex-shrink: 0;
        overflow-x: hidden !important; /* Absolutely prevent horizontal scrolling */
    }
    
    /* Add a sleek vertical line to the right of Settings Navigation sidebar on desktop */
    @media (min-width: 1024px) {
        .settings-nav-sidebar {
            border-right: 1.5px solid #e2e8f0 !important; /* Light slate gray border line */
            padding-right: 24px !important;
        }
    }
    
    .settings-content-pane {
        flex-grow: 1;
        min-width: 0; /* Prevents flex items from overflowing */
    }
    
    /* Responsive stacking for tablets and mobile devices */
    @media (max-width: 1023px) {
        .settings-container {
            flex-direction: column;
            gap: 20px;
        }
        .settings-nav-sidebar {
            width: 100%;
            border-right: none !important;
            padding-right: 0 !important;
        }
    }

    /* Completely rescue input borders specifically for the settings form to override app.css */
    #settings-form input[type="text"], 
    #settings-form input[type="email"], 
    #settings-form input[type="number"], 
    #settings-form input[type="url"], 
    #settings-form input[type="password"],
    #settings-form textarea,
    #settings-form select {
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
    
    #settings-form input:focus, 
    #settings-form textarea:focus,
    #settings-form select:focus {
        border-color: #FF6A00 !important;
        box-shadow: 0 0 0 4px rgba(255, 106, 0, 0.1) !important;
        outline: none !important;
        background-color: #ffffff !important;
    }

    /* Prevent Chrome/Edge Autofill from forcing ugly yellow/blue backgrounds on prefilled inputs */
    #settings-form input:-webkit-autofill,
    #settings-form input:-webkit-autofill:hover, 
    #settings-form input:-webkit-autofill:focus, 
    #settings-form input:-webkit-autofill:active {
        -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
        -webkit-text-fill-color: #1e293b !important;
        transition: background-color 5000s ease-in-out 0s !important;
    }

    #settings-form label {
        font-size: 10px !important;
        font-weight: 800 !important;
        color: #64748b !important;
        text-transform: uppercase !important;
        letter-spacing: 0.1em !important;
        margin-bottom: 6px !important;
        display: block !important;
    }

    /* Premium Header Card Base Styling */
    .premium-header-card {
        display: block !important;
        padding: 16px 20px !important;
        border-radius: 4px !important;
        margin-bottom: 24px !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02) !important;
        transition: all 0.2s ease-in-out !important;
    }
    
    .premium-header-card h3 {
        font-size: 13px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin: 0 !important;
        display: flex !important;
        align-items: center !important;
        gap: 8px !important;
        line-height: 1 !important;
    }
    
    .premium-header-card p {
        font-size: 10px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin-top: 6px !important;
        margin-bottom: 0 !important;
        line-height: 1.5 !important;
    }

    .header-card-general {
        background-color: #f5f3ff !important;
        border: 1px solid #ddd6fe !important;
    }
    
    .header-card-payments {
        background-color: #fff1f2 !important;
        border: 1px solid #fecdd3 !important;
    }
    
    .header-card-delivery {
        background-color: #f0fdf4 !important;
        border: 1px solid #dcfce7 !important;
    }
    
    .header-card-seo {
        background-color: #ecfeff !important;
        border: 1px solid #cffafe !important;
    }
    
    .header-card-social {
        background-color: #f0f9ff !important;
        border: 1px solid #e0f2fe !important;
    }
    
    .header-card-location {
        background-color: #e0e7ff !important;
        border: 1px solid #c7d2fe !important;
    }
    
    .header-card-profile {
        background-color: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
    }
    
    .header-card-slider {
        background-color: #fff7ed !important;
        border: 1px solid #ffedd5 !important;
    }
</style>
@endpush

@section('content')

<div id="settings-form" x-data="{ 
    activeTab: (new URLSearchParams(window.location.search)).get('tab') || localStorage.getItem('bazario_settings_active_tab') || 'general', 
    showForgotForm: false 
}" x-init="$watch('activeTab', value => localStorage.setItem('bazario_settings_active_tab', value))">

    {{-- ===== SUCCESS/ERROR NOTIFICATIONS ===== --}}
    @if(session('success'))
    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm flex items-center gap-2">
        <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm flex items-center gap-2">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- ===== PREMIUM TOP BANNER HEADER (SHARP 4PX CORNERS) ===== --}}
    <div class="bg-white border border-gray-100 p-5 shadow-sm mb-6 flex flex-wrap items-center justify-between gap-4" style="border-radius: 4px !important;">
        <div class="flex items-center gap-4">
            <div class="shadow-sm" style="width: 48px; height: 48px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                <i data-lucide="sliders" style="width: 20px; height: 20px; color: #ffffff !important;"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight leading-none">Store Preferences</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5">Manage global configuration, payments & socials</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="location.reload()" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-500 flex items-center justify-center transition border border-gray-200 shadow-sm cursor-pointer" style="border-radius: 4px !important;" title="Reload Settings">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
            <button type="button" @click="document.getElementById('form-' + activeTab).submit()" class="px-6 py-2.5 bg-[#FF6A00] hover:bg-orange-600 text-white text-xs font-black uppercase tracking-widest transition shadow-md border-none cursor-pointer flex items-center gap-2" style="border-radius: 4px !important;">
                <i data-lucide="save" class="w-4 h-4"></i> Save Settings
            </button>
        </div>
    </div>

    {{-- ===== BULLETPROOF SIDEBAR TAB LAYOUT ===== --}}
    <div class="settings-container">
        
        {{-- ============ LEFT NAVIGATION MENU (PREMIUM BRIGHT CARD THEME) ============ --}}
        {{-- ============ LEFT NAVIGATION MENU (PREMIUM LUXURY LIGHT ICE-BLUE THEME) ============ --}}
        <div class="settings-nav-sidebar">
            <div class="rounded px-4.5 pt-5 pb-4.5 shadow-sm space-y-1.5 border" style="background-color: #f4f6fc !important; border-color: #dbe2ef !important;">
                <span class="text-[9px] font-black uppercase tracking-widest px-3 mb-2.5 block" style="color: #64748b !important;">Settings Navigation</span>
                
                {{-- TAB 1: General Info --}}
                <button type="button" @click="activeTab = 'general'" 
                    :style="activeTab === 'general' 
                        ? 'background-color: #f5f3ff !important; color: #7c3aed !important; font-weight: 800 !important; border-left: 3px solid #7c3aed !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="store" class="w-4 h-4" :style="activeTab === 'general' ? 'color: #7c3aed !important;' : 'color: #64748b !important;'"></i>
                    <span>General Store</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 3: Delivery Charges & Areas --}}
                <button type="button" @click="activeTab = 'delivery'" 
                    :style="activeTab === 'delivery' 
                        ? 'background-color: #f0fdf4 !important; color: #059669 !important; font-weight: 800 !important; border-left: 3px solid #059669 !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="truck" class="w-4 h-4" :style="activeTab === 'delivery' ? 'color: #059669 !important;' : 'color: #64748b !important;'"></i>
                    <span>Delivery Settings</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 4: Global SEO --}}
                <button type="button" @click="activeTab = 'seo'" 
                    :style="activeTab === 'seo' 
                        ? 'background-color: #ecfeff !important; color: #0891b2 !important; font-weight: 800 !important; border-left: 3px solid #0891b2 !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="search" class="w-4 h-4" :style="activeTab === 'seo' ? 'color: #0891b2 !important;' : 'color: #64748b !important;'"></i>
                    <span>Global SEO</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 5: Social & Marketing --}}
                <button type="button" @click="activeTab = 'social'" 
                    :style="activeTab === 'social' 
                        ? 'background-color: #f0f9ff !important; color: #0284c7 !important; font-weight: 800 !important; border-left: 3px solid #0284c7 !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="share-2" class="w-4 h-4" :style="activeTab === 'social' ? 'color: #0284c7 !important;' : 'color: #64748b !important;'"></i>
                    <span>Social & Links</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 6: Location & Address --}}
                <button type="button" @click="activeTab = 'location'" 
                    :style="activeTab === 'location' 
                        ? 'background-color: #e0e7ff !important; color: #4338ca !important; font-weight: 800 !important; border-left: 3px solid #4338ca !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="map-pin" class="w-4 h-4" :style="activeTab === 'location' ? 'color: #4338ca !important;' : 'color: #64748b !important;'"></i>
                    <span>Store Address</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 7: Admin Profile Settings --}}
                <button type="button" @click="activeTab = 'profile'" 
                    :style="activeTab === 'profile' 
                        ? 'background-color: #f1f5f9 !important; color: #475569 !important; font-weight: 800 !important; border-left: 3px solid #475569 !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="user-cog" class="w-4 h-4" :style="activeTab === 'profile' ? 'color: #475569 !important;' : 'color: #64748b !important;'"></i>
                    <span>Profile Settings</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 2: Mobile Payments --}}
                <button type="button" @click="activeTab = 'payments'" 
                    :style="activeTab === 'payments' 
                        ? 'background-color: #fff1f2 !important; color: #e11d48 !important; font-weight: 800 !important; border-left: 3px solid #e11d48 !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="smartphone" class="w-4 h-4" :style="activeTab === 'payments' ? 'color: #e11d48 !important;' : 'color: #64748b !important;'"></i>
                    <span>Mobile Payments</span>
                </button>

                <div class="h-[1px] bg-[#dbe2ef] opacity-80 my-0.5 mx-1"></div>

                {{-- TAB 8: Product Slider --}}
                <button type="button" @click="activeTab = 'slider'" 
                    :style="activeTab === 'slider' 
                        ? 'background-color: #fff7ed !important; color: #ea580c !important; font-weight: 800 !important; border-left: 3px solid #ea580c !important; border-top-left-radius: 0px !important; border-bottom-left-radius: 0px !important;' 
                        : 'color: #475569 !important; font-weight: 700 !important;'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded text-[11px] uppercase tracking-wider transition text-left cursor-pointer border-none bg-transparent hover:bg-white">
                    <i data-lucide="monitor-play" class="w-4 h-4" :style="activeTab === 'slider' ? 'color: #ea580c !important;' : 'color: #64748b !important;'"></i>
                    <span>Product Image Slider</span>
                </button>
            </div>
        </div>

        {{-- ============ RIGHT CONTENT CARDS (SHARP 4PX CORNERS) ============ --}}
        <div class="settings-content-pane">

            {{-- 🍊 GENERAL STORE SETTINGS PANEL --}}
            <div x-show="activeTab === 'general'" x-cloak>
                <form id="form-general" action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-general">
                        <h3 style="color: #4c1d95 !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #7c3aed !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="store" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            General Settings
                        </h3>
                        <p style="color: #6b7280 !important;">Configure your main shop name, customer contact channels and whatsapp floating widget.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label>Site Name</label>
                            <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name ?? 'Bazario') }}" required placeholder="Bazario">
                        </div>

                        <div>
                            <label>Contact Email</label>
                            <input type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email ?? '') }}" placeholder="support@bazario.com" required>
                        </div>

                        <div>
                            <label>Contact Phone Number</label>
                            <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone ?? '') }}" placeholder="+880 1700-000000" required>
                        </div>

                        <div>
                            <label>WhatsApp Number (For Floating Button)</label>
                            <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number ?? '') }}" placeholder="017XXXXXXXX">
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-4 bg-orange-50/50 rounded border border-orange-100" x-data="{ active: {{ ($settings->is_size_chart_active ?? true) ? 'true' : 'false' }} }">
                        <div>
                            <span class="text-xs font-black text-gray-800 uppercase tracking-wide block leading-none">Enable Size Chart Widget</span>
                            <span class="text-[10px] text-gray-400 font-bold uppercase mt-1 block tracking-wide">Enable/Disable product size charts globally across detail pages.</span>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer select-none">
                            <input type="hidden" name="is_size_chart_active" value="0">
                            <input type="checkbox" name="is_size_chart_active" value="1" class="sr-only peer" x-model="active">
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500"></div>
                            <span class="ml-2 text-[10px] font-black uppercase tracking-widest transition-colors duration-200" :class="active ? 'text-orange-600' : 'text-gray-400'" x-text="active ? 'Enabled' : 'Disabled'">Enabled</span>
                        </label>
                    </div>
                </form>
            </div>

            {{-- 📱 MOBILE PAYMENTS PANEL --}}
            <div x-show="activeTab === 'payments'" x-cloak>
                <form id="form-payments" action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-payments">
                        <h3 style="color: #9f1239 !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #e11d48 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="smartphone" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Mobile Payments
                        </h3>
                        <p style="color: #6b7280 !important;">Configure bKash & Nagad personal merchant phone numbers shown during purchase checkout.</p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label>bKash Personal Number</label>
                            <input type="text" name="bkash_number" value="{{ old('bkash_number', $settings->bkash_number ?? '') }}" placeholder="01XXXXXXXXX">
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1 italic">Leave empty to disable bKash payment instructions at checkout.</p>
                        </div>

                        <div>
                            <label>Nagad Personal Number</label>
                            <input type="text" name="nagad_number" value="{{ old('nagad_number', $settings->nagad_number ?? '') }}" placeholder="01XXXXXXXXX">
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1 italic">Leave empty to disable Nagad payment instructions at checkout.</p>
                        </div>
                    </div>
                </form>
            </div>

            {{-- 🚚 DELIVERY CHARGES & AREAS PANEL --}}
            <div x-show="activeTab === 'delivery'" x-cloak class="space-y-6">
                
                <!-- Premium Brand Header Box -->
                <div class="premium-header-card header-card-delivery">
                    <h3 style="color: #065f46 !important;" class="flex items-center gap-2">
                        <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #059669 !important; border: none !important; border-radius: 4px !important;">
                            <i data-lucide="truck" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                        </span>
                        Delivery Settings
                    </h3>
                    <p style="color: #6b7280 !important;">Configure your shipping charges, free shipping threshold, and register custom delivery zones.</p>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    
                    {{-- Global Delivery Settings --}}
                    <form id="form-delivery" action="{{ route('admin.delivery-charges.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                        @csrf
                        <div class="border-b border-gray-100 pb-3">
                            <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest leading-none">
                                Global Delivery Charges
                            </h3>
                            <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-wider">Set general delivery charges and free threshold.</p>
                        </div>

                        <input type="hidden" name="delivery_charge" value="0">

                        <div class="space-y-4">
                            <div>
                                <label>Delivery Charge Inside Dhaka (Tk)</label>
                                <input type="number" name="delivery_charge_inside" value="{{ old('delivery_charge_inside', $settings->delivery_charge_inside ?? 70) }}" required placeholder="70">
                            </div>

                            <div>
                                <label>Delivery Charge Outside Dhaka (Tk)</label>
                                <input type="number" name="delivery_charge_outside" value="{{ old('delivery_charge_outside', $settings->delivery_charge_outside ?? 130) }}" required placeholder="130">
                            </div>

                            <div>
                                <label>Free Delivery Threshold Amount (Tk)</label>
                                <input type="number" name="free_delivery_threshold" value="{{ old('free_delivery_threshold', $settings->free_delivery_threshold ?? 1000) }}" required placeholder="1000">
                            </div>

                            <div class="p-3 bg-gray-50 border border-gray-100 rounded hover:bg-orange-50/50 transition">
                                <label for="is_free_delivery_active" class="flex items-center gap-3 cursor-pointer mb-0">
                                    <input type="checkbox" name="is_free_delivery_active" id="is_free_delivery_active" value="1" {{ ($settings->is_free_delivery_active ?? false) ? 'checked' : '' }} class="w-5 h-5 cursor-pointer accent-orange-500">
                                    <span class="text-xs font-bold text-gray-700">Enable Free Delivery Status</span>
                                </label>
                            </div>
                        </div>
                    </form>

                    {{-- Add New Delivery Area Form --}}
                    <form id="form-add-area" action="{{ route('admin.delivery-areas.store') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-green-600 rounded shadow-sm p-6 space-y-4">
                        @csrf
                        <div class="border-b border-gray-100 pb-3">
                            <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest leading-none">
                                Add Custom Shipping Area
                            </h3>
                            <p class="text-[10px] text-gray-400 mt-1 font-bold uppercase tracking-wider">Register a custom delivery zone and custom charge.</p>
                        </div>

                        <div>
                            <label>Area Name</label>
                            <input type="text" name="name" required placeholder="e.g. Chittagong Sub-Area">
                        </div>

                        <div>
                            <label>Shipping Charge (Tk)</label>
                            <input type="number" name="charge" required placeholder="e.g. 100">
                        </div>

                        <div>
                            <label>Sort Order</label>
                            <input type="number" name="sort_order" value="0">
                        </div>

                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-bold py-2.5 rounded text-xs transition shadow-sm cursor-pointer border-none flex items-center justify-center gap-2">
                            <i data-lucide="plus" class="w-4 h-4"></i> Add Shipping Area
                        </button>
                    </form>

                </div>

                {{-- Custom Delivery Areas Table --}}
                <div class="bg-white rounded border border-gray-100 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="list" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Active Custom Delivery Areas & Charges
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-gray-50 text-[10px] uppercase text-gray-400 font-bold border-b">
                                <tr>
                                    <th class="px-6 py-4">Area Name</th>
                                    <th class="px-6 py-4">Charge</th>
                                    <th class="px-6 py-4 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($deliveryAreas as $area)
                                <tr class="hover:bg-gray-50/50 transition">
                                    <td class="px-6 py-4 font-semibold text-gray-800">{{ $area->name }}</td>
                                    <td class="px-6 py-4 font-mono font-bold text-orange-600">Tk{{ number_format($area->charge, 0) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="{{ route('admin.delivery-areas.destroy', $area) }}" method="POST" onsubmit="return confirm('Delete this area?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="p-2 text-red-400 hover:text-red-600 hover:bg-red-50 rounded transition border-none bg-transparent cursor-pointer">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="px-6 py-12 text-center text-gray-400 italic">No custom delivery areas added yet. Use the form above to add one.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- 🔍 GLOBAL SEO SETTINGS PANEL --}}
            <div x-show="activeTab === 'seo'" x-cloak>
                <form id="form-seo" action="{{ route('admin.settings.seo.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-seo">
                        <h3 style="color: #0e7490 !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #0891b2 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="search" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Global SEO Settings
                        </h3>
                        <p style="color: #6b7280 !important;">Manage fallback search engine optimization and header code injections for your store.</p>
                    </div>

                    <div class="space-y-5">
                        <div>
                            <label>Global Meta Title</label>
                            <input type="text" name="seo_meta_title" value="{{ old('seo_meta_title', $settings->seo_meta_title ?? '') }}" placeholder="e.g. Bazario - Premium Online Shopping in Bangladesh">
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1">The title shown in search engine results globally.</p>
                        </div>

                        <div>
                            <label>Global Meta Keywords</label>
                            <input type="text" name="seo_meta_keywords" value="{{ old('seo_meta_keywords', $settings->seo_meta_keywords ?? '') }}" placeholder="e.g. online shopping, electronics, fashion, Bazario">
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1">Comma-separated keywords defining your entire store.</p>
                        </div>

                        <div>
                            <label>Global Meta Description</label>
                            <textarea name="seo_meta_description" rows="4" placeholder="Shop the best products at Bazario. Electronics, Fashion, Home & Living and more with amazing deals.">{{ old('seo_meta_description', $settings->seo_meta_description ?? '') }}</textarea>
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1">A short description of your online store for search engines (150-160 characters recommended).</p>
                        </div>

                        <div class="pt-4 border-t border-gray-100">
                            <span class="text-xs font-black text-gray-950 uppercase tracking-widest block mb-2">Custom Header Code Injection</span>
                            <div>
                                <label>Custom HTML Tags (Inside Head)</label>
                                <textarea name="custom_html_tags" rows="6" class="font-mono text-xs" placeholder="Paste your <meta>, <script>, or <link> tags here. These will be added to the <head> section of every page.">{{ old('custom_html_tags', $settings->custom_html_tags ?? '') }}</textarea>
                                <p class="text-[9px] text-gray-400 font-bold uppercase mt-2 italic">Example: Google Search Console verification tags, custom fonts, or site-wide CSS. <strong>Note:</strong> Be careful when pasting scripts here as they will load on every page.</p>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            {{-- 🔗 SOCIALS & LINKS PANEL --}}
            <div x-show="activeTab === 'social'" x-cloak>
                <form id="form-social" action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-social">
                        <h3 style="color: #0369a1 !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #0284c7 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="share-2" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Social Media Links
                        </h3>
                        <p style="color: #6b7280 !important;">Add Facebook Page, Instagram Profile, TikTok & Twitter URLs to display on the storefront footer.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label>Facebook Page Link</label>
                            <input type="url" name="facebook_page_link" value="{{ old('facebook_page_link', $settings->facebook_page_link ?? '') }}" placeholder="https://facebook.com/yourpage">
                        </div>

                        <div>
                            <label>Instagram Link</label>
                            <input type="url" name="instagram_link" value="{{ old('instagram_link', $settings->instagram_link ?? '') }}" placeholder="https://instagram.com/yourprofile">
                        </div>

                        <div>
                            <label>Twitter (X) Link</label>
                            <input type="url" name="twitter_link" value="{{ old('twitter_link', $settings->twitter_link ?? '') }}" placeholder="https://twitter.com/yourprofile">
                        </div>
                        
                        <div>
                            <label>TikTok Link</label>
                            <input type="url" name="tiktok_link" value="{{ old('tiktok_link', $settings->tiktok_link ?? '') }}" placeholder="https://tiktok.com/@yourprofile">
                        </div>
                    </div>
                </form>
            </div>

            {{-- 📍 LOCATION & ADDRESS PANEL --}}
            <div x-show="activeTab === 'location'" x-cloak>
                <form id="form-location" action="{{ route('admin.settings.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-location">
                        <h3 style="color: #4338ca !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #4338ca !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="map-pin" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Store Address
                        </h3>
                        <p style="color: #6b7280 !important;">Update your company physical billing address shown on invoice printable sheets.</p>
                    </div>

                    <div>
                        <label>Company Full Address</label>
                        <textarea name="contact_address" rows="5" placeholder="123 Shopping Ave, Dhaka 1200, Bangladesh" required>{{ old('contact_address', $settings->contact_address ?? '') }}</textarea>
                    </div>
                </form>
            </div>

            {{-- 👤 ADMIN PROFILE SETTINGS PANEL --}}
            <div x-show="activeTab === 'profile'" x-cloak>
                <form id="form-profile" action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-profile">
                        <h3 style="color: #1e293b !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #475569 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="user-cog" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Admin Profile Settings
                        </h3>
                        <p style="color: #6b7280 !important;">Update your login credentials, email address, display name, and avatar image.</p>
                    </div>

                    <!-- Profile Image Upload Section with Live Preview -->
                    <div class="flex flex-col items-center justify-center py-4 bg-slate-50/50 rounded border border-gray-100">
                        <div class="relative group cursor-pointer" x-data="{ imageUrl: '{{ $user ? $user->profile_image_url : 'https://ui-avatars.com/api/?name=Admin&background=FF6A00&color=fff&bold=true' }}' }" style="position: relative !important; width: 96px !important; height: 96px !important; display: block !important; margin: 0 auto !important;">
                            <!-- Current Avatar Preview -->
                            <div class="rounded-full overflow-hidden border-2 border-orange-200 shadow-md group-hover:border-[#FF6A00] transition duration-300" style="width: 96px !important; height: 96px !important;">
                                <img :src="imageUrl" class="w-full h-full object-cover" id="profile-avatar-preview" style="width: 100% !important; height: 100% !important; display: block !important;">
                            </div>
                            
                            <!-- File Input Hidden Overlay (Using Div instead of Label to bypass global label styling!) -->
                            <div @click="document.getElementById('profile_image_input').click()" 
                                 class="absolute rounded-full bg-black/50 text-white flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 cursor-pointer" 
                                 style="position: absolute !important; top: 0 !important; left: 0 !important; width: 96px !important; height: 96px !important; display: flex !important; flex-direction: column !important; align-items: center !important; justify-content: center !important; border: none !important; z-index: 20 !important; box-sizing: border-box !important;">
                                <i data-lucide="camera" class="w-5 h-5 mb-0.5 text-white" style="width: 20px !important; height: 20px !important;"></i>
                                <span class="text-[9px] font-black uppercase tracking-wider text-white" style="font-size: 9px !important; font-weight: 900 !important; color: #ffffff !important; letter-spacing: 0.05em !important;">Change</span>
                            </div>
                            
                            <!-- Hidden Real File Input -->
                            <input type="file" name="profile_image" id="profile_image_input" class="hidden" accept="image/*" style="display: none !important;"
                                @change="const file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file); }">
                        </div>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-3">Click circle to upload a custom avatar</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Name -->
                        <div>
                            <label>Full Name</label>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required placeholder="Admin Name">
                        </div>

                        <!-- Email -->
                        <div>
                            <label>Login Email (Username)</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required placeholder="admin@domain.com">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-150">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-xs font-black text-gray-950 uppercase tracking-widest block flex items-center gap-1">
                                <i data-lucide="lock" class="w-4 h-4 text-orange-500"></i> Change Login Password
                            </span>
                            <button type="button" @click="showForgotForm = !showForgotForm" class="text-[10px] font-black uppercase tracking-widest text-[#FF6A00] hover:text-orange-600 transition flex items-center gap-1 decoration-transparent border-none bg-transparent cursor-pointer">
                                <i data-lucide="key-round" class="w-3.5 h-3.5"></i> Forgot Password?
                            </button>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5" x-data="{ showNewPass: false, showConfirmPass: false }">
                            <div>
                                <label>New Password</label>
                                <div class="relative w-full" style="position: relative !important;">
                                    <input :type="showNewPass ? 'text' : 'password'" name="password" placeholder="Leave blank to keep current" style="padding-right: 40px !important;">
                                    <button type="button" @click="showNewPass = !showNewPass" class="absolute text-gray-400 hover:text-gray-600 transition border-none bg-transparent cursor-pointer p-0 flex items-center justify-center" style="position: absolute !important; right: 12px !important; top: 50% !important; transform: translateY(-50%) !important; z-index: 10 !important; border: none !important; background: none !important;">
                                        <i data-lucide="eye" x-show="!showNewPass" class="w-4 h-4 text-gray-450"></i>
                                        <i data-lucide="eye-off" x-show="showNewPass" class="w-4 h-4 text-gray-450" x-cloak></i>
                                    </button>
                                </div>
                            </div>
                            <div>
                                <label>Confirm Password</label>
                                <div class="relative w-full" style="position: relative !important;">
                                    <input :type="showConfirmPass ? 'text' : 'password'" name="password_confirmation" placeholder="Confirm new password" style="padding-right: 40px !important;">
                                    <button type="button" @click="showConfirmPass = !showConfirmPass" class="absolute text-gray-400 hover:text-gray-600 transition border-none bg-transparent cursor-pointer p-0 flex items-center justify-center" style="position: absolute !important; right: 12px !important; top: 50% !important; transform: translateY(-50%) !important; z-index: 10 !important; border: none !important; background: none !important;">
                                        <i data-lucide="eye" x-show="!showConfirmPass" class="w-4 h-4 text-gray-450"></i>
                                        <i data-lucide="eye-off" x-show="showConfirmPass" class="w-4 h-4 text-gray-450" x-cloak></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(!$user)
                    <div class="mt-4 p-4 bg-orange-50 border border-orange-100 rounded flex gap-3">
                        <i data-lucide="alert-triangle" class="w-5 h-5 text-orange-500 shrink-0"></i>
                        <div>
                            <p class="text-xs font-black text-orange-850 uppercase tracking-wide">No Admin User found in Database</p>
                            <p class="text-[11px] text-orange-700 mt-1">You are currently logged in via environment configuration. Please ensure you have an admin user in the database to use this feature fully.</p>
                        </div>
                    </div>
                    @endif
                </form>

                {{-- DYNAMIC INLINE PASSWORD RECOVERY (FORGOT PASSWORD) SECTION --}}
                <div x-show="showForgotForm" x-transition x-cloak class="mt-6 bg-orange-50/40 border border-orange-100 rounded p-6 space-y-4">
                    <div class="border-b border-orange-100 pb-3 flex items-center justify-between">
                        <div>
                            <span class="text-xs font-black text-gray-900 uppercase tracking-wide block">Password Recovery Email Flow</span>
                            <span class="text-[10px] text-gray-500 font-bold uppercase block mt-1 tracking-wide">Trigger a secure reset link to be sent to your system administrator email.</span>
                        </div>
                        <button type="button" @click="showForgotForm = false" class="text-gray-400 hover:text-gray-600 transition border-none bg-transparent cursor-pointer">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>
                    
                    <form id="form-forgot-password" action="{{ route('admin.password.email') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-400 mb-1.5 block">Verify Registered Administrator Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required placeholder="admin@domain.com"
                                class="w-full border border-gray-200 rounded px-3 py-2.5 text-sm focus:ring-1 focus:ring-orange-500 outline-none">
                        </div>
                        
                        <button type="submit" class="w-full bg-slate-900 hover:bg-black text-white font-black py-3 rounded text-xs transition shadow-sm cursor-pointer border-none flex items-center justify-center gap-2">
                            <i data-lucide="mail-check" class="w-4 h-4"></i> Send Password Reset Link
                        </button>
                    </form>
                </div>
            </div>

            {{-- 🖼️ PRODUCT IMAGE SLIDER PANEL --}}
            <div x-show="activeTab === 'slider'" x-cloak>
                <form id="form-slider" action="{{ route('admin.settings.slider.update') }}" method="POST" class="bg-white border border-gray-100 border-t-4 border-t-[#FF6A00] rounded shadow-sm p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Premium Brand Header Box -->
                    <div class="premium-header-card header-card-slider">
                        <h3 style="color: #9a3412 !important;" class="flex items-center gap-2">
                            <span class="shadow-sm flex items-center justify-center" style="width: 24px; height: 24px; background-color: #ea580c !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="monitor-play" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </span>
                            Product Image Slider
                        </h3>
                        <p style="color: #6b7280 !important;">Configure how product images slide automatically on product cards.</p>
                    </div>

                    <div class="space-y-5">
                        <div class="flex items-center justify-between p-4 bg-orange-50/50 rounded border border-orange-100" x-data="{ sliderActive: {{ ($settings->is_product_slider_active ?? true) ? 'true' : 'false' }} }">
                            <div>
                                <span class="text-xs font-black text-gray-800 uppercase tracking-wide block leading-none">Enable Product Image Auto Slider</span>
                                <span class="text-[10px] text-gray-400 font-bold uppercase mt-1 block tracking-wide">Enable or disable automatic sliding of images on product hover/list cards.</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer select-none">
                                <input type="hidden" name="is_product_slider_active" value="0">
                                <input type="checkbox" name="is_product_slider_active" value="1" class="sr-only peer" x-model="sliderActive">
                                <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-orange-300 dark:peer-focus:ring-orange-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-orange-500"></div>
                                <span class="ml-2 text-[10px] font-black uppercase tracking-widest transition-colors duration-200" :class="sliderActive ? 'text-orange-600' : 'text-gray-400'" x-text="sliderActive ? 'Enabled' : 'Disabled'">Enabled</span>
                            </label>
                        </div>

                        <div>
                            <label>Slider Interval Speed</label>
                            <select name="product_slider_interval" class="w-full border border-gray-200 rounded px-3 py-2.5 text-sm focus:ring-1 focus:ring-orange-500 outline-none bg-white">
                                <option value="3000" {{ (($settings->product_slider_interval ?? 4000) == 3000) ? 'selected' : '' }}>Rapid (3s)</option>
                                <option value="4000" {{ (($settings->product_slider_interval ?? 4000) == 4000) ? 'selected' : '' }}>Fast (4s)</option>
                                <option value="6000" {{ (($settings->product_slider_interval ?? 4000) == 6000) ? 'selected' : '' }}>Normal (6s)</option>
                                <option value="8000" {{ (($settings->product_slider_interval ?? 4000) == 8000) ? 'selected' : '' }}>Relaxed (8s)</option>
                            </select>
                            <p class="text-[9px] text-gray-400 font-bold uppercase mt-1">Select the delay before sliding to the next image.</p>
                        </div>
                    </div>
                </form>
            </div>

        </div>

    </div>
</div>

@endsection
