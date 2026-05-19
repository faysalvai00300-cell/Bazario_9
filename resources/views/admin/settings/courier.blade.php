@extends('layouts.admin')
@section('title', 'Courier Integration Settings')
@section('content')

<style>
    /* Absolute Style Reset to bypass the admin dashboard global label styles */
    #courier-settings-form label.courier-option-card {
        text-transform: none !important;
        color: inherit !important;
        letter-spacing: normal !important;
        margin-bottom: 0 !important;
        font-weight: inherit !important;
    }
    #courier-settings-form label.courier-option-card span {
        text-transform: none !important;
        letter-spacing: normal !important;
    }
    #courier-settings-form label.courier-option-card div {
        text-transform: none !important;
    }
    
    /* Make sure placeholder text contrast is high */
    .courier-dark-input::placeholder {
        color: #94a3b8 !important;
    }

    /* Prevent Chrome Autofill from forcing ugly yellow backgrounds on email/password fields */
    #courier-settings-form input:-webkit-autofill,
    #courier-settings-form input:-webkit-autofill:hover, 
    #courier-settings-form input:-webkit-autofill:focus, 
    #courier-settings-form input:-webkit-autofill:active {
        -webkit-background-clip: text !important;
        -webkit-text-fill-color: #1e293b !important;
        transition: background-color 5000s ease-in-out 0s !important;
        box-shadow: inset 0 0 20px 20px #ffffff !important; /* solid white bg */
    }

    /* Set border radius of all save buttons to a sleek, premium, sharper 4px */
    #courier-settings-form button[type="submit"],
    button[form="courier-settings-form"] {
        border-radius: 4px !important;
    }

    /* Premium Courier Card Header Styling */
    .courier-header-card {
        padding: 14px 20px !important;
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        border-bottom: 1px solid #e2e8f0 !important;
        transition: all 0.2s ease-in-out !important;
    }

    .courier-header-card h3 {
        font-size: 13px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin: 0 !important;
        line-height: 1.1 !important;
    }

    .courier-header-card p {
        font-size: 9.5px !important;
        font-weight: 700 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.05em !important;
        margin-top: 5px !important;
        margin-bottom: 0 !important;
        line-height: 1.3 !important;
    }

    .header-courier-primary {
        background-color: #f5f3ff !important;
        border-bottom: 1px solid #ddd6fe !important;
    }

    .header-courier-steadfast {
        background-color: #ecfeff !important;
        border-bottom: 1px solid #cffafe !important;
    }

    .header-courier-redx {
        background-color: #fff7ed !important;
        border-bottom: 1px solid #ffedd5 !important;
    }

    .header-courier-pathao {
        background-color: #fffbeb !important;
        border-bottom: 1px solid #fef3c7 !important;
    }
</style>

<div x-data="{ 
    activeCourier: '{{ $settings->courier_type ?? 'steadfast' }}',
    status: {
        steadfast: { loading: true, success: false, message: 'Checking...' },
        redx: { loading: true, success: false, message: 'Checking...' },
        pathao: { loading: true, success: false, message: 'Checking...' }
    },
    checkStatus(courier) {
        this.status[courier].loading = true;
        fetch('{{ route('admin.settings.courier.index') }}/test/' + courier)
            .then(res => res.json())
            .then(data => {
                this.status[courier].loading = false;
                this.status[courier].success = data.success;
                this.status[courier].message = data.message;
            })
            .catch(err => {
                this.status[courier].loading = false;
                this.status[courier].success = false;
                this.status[courier].message = 'Network connection failed.';
            });
    },
    init() {
        this.checkStatus('steadfast');
        this.checkStatus('redx');
        this.checkStatus('pathao');
    }
}">
    <!-- Sticky Single-line Action Header (Same as All Orders & Profile Settings) -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-5">
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider flex items-center gap-2">
                        <i data-lucide="settings" class="w-5 h-5 text-indigo-600"></i>
                        Courier Integration Settings
                    </h2>
                    
                    <button onclick="location.reload()" class="no-print w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>
                
                <!-- Quick Save Actions (Sticky Header Save Button) -->
                <div>
                    <button type="submit" form="courier-settings-form" class="px-5 py-2.5 bg-[#4f46e5] text-white rounded text-xs font-black uppercase tracking-widest flex items-center gap-2 hover:bg-indigo-700 transition shadow-sm border-none cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i> Save All Configurations
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Form -->
    <form id="courier-settings-form" action="{{ route('admin.settings.courier.update') }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5 items-stretch mt-4 pb-6" style="gap: 20px !important;">
            
            <!-- Column 1 (Left): Primary Courier Selection Card -->
            <div class="lg:col-span-1">
                <!-- Active Courier Selection Card -->
                <div class="border border-gray-200 rounded-[16px] overflow-hidden"
                     style="display: flex; flex-direction: column; height: 100%; border-left: 4px solid #4f46e5 !important; background-color: #ffffff !important; color: #1e293b !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
                    
                    <!-- Card Header -->
                    <div class="courier-header-card header-courier-primary">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded flex items-center justify-center border" style="background-color: #ede9fe !important; border-color: #ddd6fe !important; color: #7c3aed !important;">
                                <i data-lucide="truck" class="w-4.5 h-4.5" style="color: #7c3aed !important;"></i>
                            </div>
                            <div>
                                <h3 style="color: #4c1d95 !important;">Primary Courier</h3>
                                <p style="color: #6b7280 !important;">Select the active courier service</p>
                            </div>
                        </div>
                    </div>

                    <!-- Radio Grid Content (Stacked Vertically & Balanced with Premium Gaps) -->
                    <div style="flex: 1 1 auto; padding: 22px !important; background-color: #ffffff !important; display: flex; flex-direction: column; justify-content: space-between; gap: 18px !important;">
                        
                        <!-- Steadfast -->
                        <label @click="activeCourier = 'steadfast'" 
                            class="courier-option-card"
                            :style="activeCourier === 'steadfast' 
                                ? 'border: 2px solid #0891b2; background-color: rgba(6, 182, 212, 0.08); display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative; box-shadow: 0 4px 12px rgba(6, 182, 212, 0.05);' 
                                : 'border: 2px solid #e2e8f0; background-color: #ffffff; display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative;'"
                        >
                            <input type="radio" name="courier_type" value="steadfast" x-model="activeCourier" 
                                class="sr-only">
                            
                            <!-- Custom Radio Indicator -->
                            <div class="flex-shrink-0 mr-4" style="margin-top: 3px;">
                                <div :style="activeCourier === 'steadfast' 
                                    ? 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #0891b2; background-color: #0891b2; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 6px rgba(8, 145, 178, 0.3);' 
                                    : 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1; background-color: transparent; display: flex; align-items: center; justify-content: center;'"
                                >
                                    <div x-show="activeCourier === 'steadfast'" style="width: 8px; height: 8px; border-radius: 50%; background-color: #ffffff;"></div>
                                </div>
                            </div>
                            
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span :style="activeCourier === 'steadfast' ? 'color: #0e7490; font-weight: 800; font-size: 14.5px;' : 'color: #334155; font-weight: 700; font-size: 14px;'">
                                        Steadfast Courier
                                    </span>
                                    
                                    <!-- Dynamic API Badge -->
                                    <div x-show="status.steadfast.loading" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-amber-700 bg-amber-50 border border-amber-200 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pinging
                                    </div>
                                    <div x-show="!status.steadfast.loading && status.steadfast.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-emerald-700 bg-emerald-50 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </div>
                                    <div x-show="!status.steadfast.loading && !status.steadfast.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-rose-700 bg-rose-50 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Error
                                    </div>
                                </div>
                                
                                <p :style="activeCourier === 'steadfast' ? 'color: #4b5563; font-size: 11px; margin-top: 6px; font-weight: 500;' : 'color: #6b7280; font-size: 11px; margin-top: 6px; font-weight: 500;'">
                                    Popular & Easy Integration
                                </p>
                                
                                <!-- Dynamic Status Detail Text -->
                                <div class="mt-2 text-[10px] font-bold flex items-center gap-1.5"
                                     :style="status.steadfast.success ? 'color: #059669;' : 'color: #dc2626;'"
                                >
                                    <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                    <span x-text="status.steadfast.message" class="leading-normal"></span>
                                </div>
                            </div>
                        </label>
                        
                        <!-- RedX -->
                        <label @click="activeCourier = 'redx'" 
                            class="courier-option-card"
                            :style="activeCourier === 'redx' 
                                ? 'border: 2px solid #ea580c; background-color: rgba(234, 88, 12, 0.08); display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative; box-shadow: 0 4px 12px rgba(234, 88, 12, 0.05);' 
                                : 'border: 2px solid #e2e8f0; background-color: #ffffff; display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative;'"
                        >
                            <input type="radio" name="courier_type" value="redx" x-model="activeCourier" 
                                class="sr-only">
                            
                            <!-- Custom Radio Indicator -->
                            <div class="flex-shrink-0 mr-4" style="margin-top: 3px;">
                                <div :style="activeCourier === 'redx' 
                                    ? 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #ea580c; background-color: #ea580c; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 6px rgba(234, 88, 12, 0.3);' 
                                    : 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1; background-color: transparent; display: flex; align-items: center; justify-content: center;'"
                                >
                                    <div x-show="activeCourier === 'redx'" style="width: 8px; height: 8px; border-radius: 50%; background-color: #ffffff;"></div>
                                </div>
                            </div>
                            
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span :style="activeCourier === 'redx' ? 'color: #c2410c; font-weight: 800; font-size: 14.5px;' : 'color: #334155; font-weight: 700; font-size: 14px;'">
                                        RedX Courier
                                    </span>
                                    
                                    <!-- Dynamic API Badge -->
                                    <div x-show="status.redx.loading" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-amber-700 bg-amber-50 border border-amber-200 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pinging
                                    </div>
                                    <div x-show="!status.redx.loading && status.redx.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-emerald-700 bg-emerald-50 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </div>
                                    <div x-show="!status.redx.loading && !status.redx.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-rose-700 bg-rose-50 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Error
                                    </div>
                                </div>
                                
                                <p :style="activeCourier === 'redx' ? 'color: #4b5563; font-size: 11px; margin-top: 6px; font-weight: 500;' : 'color: #6b7280; font-size: 11px; margin-top: 6px; font-weight: 500;'">
                                    Efficient Logistics Support
                                </p>
                                
                                <!-- Dynamic Status Detail Text -->
                                <div class="mt-2 text-[10px] font-bold flex items-center gap-1.5"
                                     :style="status.redx.success ? 'color: #059669;' : 'color: #dc2626;'"
                                >
                                    <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                    <span x-text="status.redx.message" class="leading-normal"></span>
                                </div>
                            </div>
                        </label>
                        
                        <!-- Pathao -->
                        <label @click="activeCourier = 'pathao'" 
                            class="courier-option-card"
                            :style="activeCourier === 'pathao' 
                                ? 'border: 2px solid #d97706; background-color: rgba(245, 158, 11, 0.08); display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.05);' 
                                : 'border: 2px solid #e2e8f0; background-color: #ffffff; display: flex; align-items: flex-start; padding: 18px 22px !important; border-radius: 12px; cursor: pointer; transition: all 0.3s ease; position: relative;'"
                        >
                            <input type="radio" name="courier_type" value="pathao" x-model="activeCourier" 
                                class="sr-only">
                            
                            <!-- Custom Radio Indicator -->
                            <div class="flex-shrink-0 mr-4" style="margin-top: 3px;">
                                <div :style="activeCourier === 'pathao' 
                                    ? 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #d97706; background-color: #d97706; display: flex; items-center; justify-content: center; box-shadow: 0 0 6px rgba(217, 119, 6, 0.3);' 
                                    : 'width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1; background-color: transparent; display: flex; items-center; justify-content: center;'"
                                >
                                    <div x-show="activeCourier === 'pathao'" style="width: 8px; height: 8px; border-radius: 50%; background-color: #ffffff;"></div>
                                </div>
                            </div>
                            
                            <div class="flex-1">
                                <div class="flex items-center justify-between">
                                    <span :style="activeCourier === 'pathao' ? 'color: #b45309; font-weight: 800; font-size: 14.5px;' : 'color: #334155; font-weight: 700; font-size: 14px;'">
                                        Pathao Courier
                                    </span>
                                    
                                    <!-- Dynamic API Badge -->
                                    <div x-show="status.pathao.loading" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-amber-700 bg-amber-50 border border-amber-200 animate-pulse">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span> Pinging
                                    </div>
                                    <div x-show="!status.pathao.loading && status.pathao.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-emerald-700 bg-emerald-50 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                                    </div>
                                    <div x-show="!status.pathao.loading && !status.pathao.success" class="flex items-center gap-1.5 px-2 py-0.5 rounded text-[10px] font-black tracking-wider uppercase text-rose-700 bg-rose-50 border border-rose-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Error
                                    </div>
                                </div>
                                
                                <p :style="activeCourier === 'pathao' ? 'color: #4b5563; font-size: 11px; margin-top: 6px; font-weight: 500;' : 'color: #6b7280; font-size: 11px; margin-top: 6px; font-weight: 500;'">
                                    Store ID & Smart Delivery
                                </p>
                                
                                <!-- Dynamic Status Detail Text -->
                                <div class="mt-2 text-[10px] font-bold flex items-center gap-1.5"
                                     :style="status.pathao.success ? 'color: #059669;' : 'color: #dc2626;'"
                                >
                                    <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
                                    <span x-text="status.pathao.message" class="leading-normal"></span>
                                </div>
                            </div>
                        </label>
                        
                        <!-- Integration Note / Quick Tip -->
                        <div class="rounded-lg flex items-start gap-3"
                             style="background-color: #eff6ff !important; border-left: 4px solid #4f46e5 !important; border: 1px solid #bfdbfe; padding: 16px 20px !important;"
                        >
                            <i data-lucide="info" class="w-4.5 h-4.5 text-indigo-600 flex-shrink-0" style="margin-top: 1.5px;"></i>
                            <div>
                                <h4 class="text-[10px] font-black text-indigo-900 uppercase tracking-wider">Quick Integration Tip</h4>
                                <p class="text-[10px] text-indigo-700 mt-1 leading-relaxed">
                                    When an API shows <span class="text-emerald-600 font-bold">Active</span>, Bazario will automatically calculate shipping and sync orders in real-time.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Save Selection Footer -->
                    <div class="px-5 py-3 flex justify-end border-t border-gray-200" style="background-color: #ffffff !important;">
                        <button type="submit" class="px-5 py-2.5 bg-[#4f46e5] hover:bg-indigo-700 text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i> Save Selection
                        </button>
                    </div>
                </div>
            </div>

            <!-- Columns 2 & 3: API Settings Cards -->
            <div class="lg:col-span-2 grid grid-cols-1 md:grid-cols-2 gap-5">
                
                <!-- Steadfast Settings Card -->
                <div class="border border-gray-200 rounded-[16px] overflow-hidden"
                     style="display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #22d3ee !important; background-color: #ffffff !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
                    
                    <!-- Card Header -->
                    <div class="courier-header-card header-courier-steadfast">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded flex items-center justify-center border" style="background-color: #e0f7fa !important; border-color: #b2ebf2 !important; color: #0891b2 !important;">
                                <i data-lucide="zap" class="w-4.5 h-4.5" style="color: #0891b2 !important;"></i>
                            </div>
                            <div>
                                <h3 style="color: #0e7490 !important;">Steadfast API Settings</h3>
                                <p style="color: #6b7280 !important;">Configure credentials for Steadfast Courier</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Content -->
                    <div class="p-4 flex-1 space-y-3.5 bg-white border-t border-gray-200">
                        <!-- API Key -->
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">API Key</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#22d3ee]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#22d3ee]/40">
                                <i data-lucide="key-round" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="steadfast_api_key" value="{{ old('steadfast_api_key', $settings->steadfast_api_key ?? '') }}" placeholder="Enter Steadfast API Key"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                        </div>

                        <!-- Secret Key -->
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Secret Key</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#22d3ee]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#22d3ee]/40">
                                <i data-lucide="shield-check" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="steadfast_secret_key" value="{{ old('steadfast_secret_key', $settings->steadfast_secret_key ?? '') }}" placeholder="Enter Steadfast Secret Key"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-5 py-3 flex justify-end border-t border-gray-200" style="background-color: #ffffff !important;">
                        <button type="submit" class="px-4 py-2 bg-[#22d3ee] hover:bg-[#0891b2] text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i> Save Steadfast
                        </button>
                    </div>
                </div>

                <!-- RedX Settings Card -->
                <div class="border border-gray-200 rounded-[16px] overflow-hidden"
                     style="display: flex; flex-direction: column; justify-content: space-between; border-left: 4px solid #ea580c !important; background-color: #ffffff !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
                    
                    <!-- Card Header -->
                    <div class="courier-header-card header-courier-redx">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded flex items-center justify-center border" style="background-color: #ffedd5 !important; border-color: #fed7aa !important; color: #ea580c !important;">
                                <i data-lucide="box" class="w-4.5 h-4.5" style="color: #ea580c !important;"></i>
                            </div>
                            <div>
                                <h3 style="color: #9a3412 !important;">RedX API Settings</h3>
                                <p style="color: #6b7280 !important;">Configure credentials for RedX Courier</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Content -->
                    <div class="p-4 flex-1 space-y-3.5 bg-white border-t border-gray-200">
                        <!-- API Token -->
                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">API Token</label>
                            <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#ea580c]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#ea580c]/40">
                                <i data-lucide="key" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                <input type="text" name="redx_api_token" value="{{ old('redx_api_token', $settings->redx_api_token ?? '') }}" placeholder="Enter RedX API Token"
                                    class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                    style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                            </div>
                        </div>

                        <!-- RedX Compact Tip -->
                        <div class="rounded-lg flex items-start gap-2.5"
                             style="background-color: #f1f5f9 !important; border-left: 3px solid #64748b !important; border: 1px solid #cbd5e1; padding: 10px 14px !important; margin-top: 14px;">
                            <i data-lucide="help-circle" class="w-4 h-4 text-slate-500 flex-shrink-0" style="margin-top: 1px;"></i>
                            <div>
                                <h4 class="text-[9px] font-black text-slate-700 uppercase tracking-wider">RedX Integration Note</h4>
                                <p class="text-[9px] text-slate-600 mt-0.5 leading-relaxed font-semibold">
                                    Copy the API Token from RedX Merchant Dashboard &rarr; Settings &rarr; API.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-5 py-3 flex justify-end border-t border-gray-200" style="background-color: #ffffff !important;">
                        <button type="submit" class="px-4 py-2 bg-[#ea580c] hover:bg-[#c2410c] text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i> Save RedX
                        </button>
                    </div>
                </div>

                <!-- Pathao Settings Card -->
                <div class="border border-gray-200 rounded-[16px] overflow-hidden md:col-span-2"
                     style="border-left: 4px solid #f59e0b !important; background-color: #ffffff !important; box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03) !important;">
                    
                    <!-- Card Header -->
                    <div class="courier-header-card header-courier-pathao">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded flex items-center justify-center border" style="background-color: #fef3c7 !important; border-color: #fde68a !important; color: #d97706 !important;">
                                <i data-lucide="navigation" class="w-4.5 h-4.5" style="color: #d97706 !important;"></i>
                            </div>
                            <div>
                                <h3 style="color: #92400e !important;">Pathao API Settings</h3>
                                <p style="color: #6b7280 !important;">Configure credentials & store details for Pathao Courier</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Content (Compact 2-Column Grid Layout) -->
                    <div class="p-4 bg-white border-t border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Client ID -->
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Client ID</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="user-check" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <input type="text" name="pathao_client_id" value="{{ old('pathao_client_id', $settings->pathao_client_id ?? '') }}" placeholder="Enter Pathao Client ID"
                                        class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                </div>
                            </div>

                            <!-- Client Secret -->
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Client Secret</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="key" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <input type="text" name="pathao_client_secret" value="{{ old('pathao_client_secret', $settings->pathao_client_secret ?? '') }}" placeholder="Enter Pathao Client Secret"
                                        class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                </div>
                            </div>

                            <!-- Username -->
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Username (Merchant Email)</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="mail" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <input type="text" name="pathao_username" value="{{ old('pathao_username', $settings->pathao_username ?? '') }}" placeholder="Enter Pathao Username"
                                        class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                </div>
                            </div>

                            <!-- Password -->
                            <div x-data="{ show: false }">
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Password</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="lock" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <input :type="show ? 'text' : 'password'" name="pathao_password" value="{{ old('pathao_password', $settings->pathao_password ?? '') }}" placeholder="Enter Pathao Password"
                                        class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                    <button type="button" @click="show = !show" class="text-slate-500 hover:text-slate-700 focus:outline-none flex items-center justify-center p-1 bg-transparent border-none cursor-pointer">
                                        <i x-show="!show" data-lucide="eye" style="width: 14px; height: 14px;"></i>
                                        <i x-show="show" data-lucide="eye-off" style="width: 14px; height: 14px;" x-cloak></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Store ID -->
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Store ID</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="store" class="text-slate-500 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <input type="text" name="pathao_store_id" value="{{ old('pathao_store_id', $settings->pathao_store_id ?? '') }}" placeholder="Enter Pathao Store ID"
                                        class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                </div>
                            </div>

                            <!-- Sandbox / Live Mode Select -->
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-700 mb-1.5 block tracking-widest">Mode</label>
                                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#f59e0b]/50 focus-within:border-transparent transition-all px-3 py-1 bg-white border-[#f59e0b]/40">
                                    <i data-lucide="globe" class="text-slate-400 flex-shrink-0 mr-2" style="width: 14px; height: 14px;"></i>
                                    <select name="pathao_is_test" class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 cursor-pointer"
                                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; color: #1e293b !important;">
                                        <option value="1" {{ ($settings->pathao_is_test ?? 1) == 1 ? 'selected' : '' }} style="background-color: #ffffff; color: #1e293b;">Sandbox (Test Mode)</option>
                                        <option value="0" {{ ($settings->pathao_is_test ?? 1) == 0 ? 'selected' : '' }} style="background-color: #ffffff; color: #1e293b;">Live (Production)</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer -->
                    <div class="px-5 py-3 flex justify-end border-t border-gray-200" style="background-color: #ffffff !important;">
                        <button type="submit" class="px-4 py-2 bg-[#f59e0b] hover:bg-[#d97706] text-white text-[10px] font-black uppercase tracking-wider rounded transition duration-200 flex items-center gap-1.5 border-none cursor-pointer">
                            <i data-lucide="save" class="w-3.5 h-3.5"></i> Save Pathao
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
</div>

@endsection
