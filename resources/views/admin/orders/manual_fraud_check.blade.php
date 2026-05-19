@extends('layouts.admin')
@section('title', 'Manual Fraud Check')
@section('content')

<div class="min-h-screen bg-[#f5f6f8] -m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8" x-data="fraudChecker">
    
    <!-- Top Actions Header -->
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap items-center gap-5">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>
                    
                    <button @click="resetChecker()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reset/Reload">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                    
                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-rose-500 rounded-full animate-pulse"></span>
                        Manual Fraud Check Panel
                    </span>
                </div>
                
                <!-- Highly visible, premium emerald status pill badge -->
                <div class="flex items-center gap-5">
                    <span class="px-5 py-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded text-[12px] font-bold flex items-center gap-2 shadow-sm">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse" style="border-radius: 50% !important;"></span>
                        Steadfast API Connected
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Section (Cool Slate/Gray background with premium depth styling) -->
    <div class="max-w-3xl mx-auto mt-6">
        <div class="p-6 space-y-6 transition-all duration-300" 
            style="border-radius: 4px !important; border-top: 4px solid #7b3fc4 !important; background-color: #f8fafc !important; border-left: 1px solid #e2e8f0 !important; border-right: 1px solid #e2e8f0 !important; border-bottom: 1px solid #e2e8f0 !important; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02), 0 0 0 1px rgba(15, 23, 42, 0.02) !important;">
            
            <!-- Elegant Decorative Title Pill -->
            <div class="text-center">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded text-[10px] font-black uppercase tracking-widest text-[#7b3fc4] bg-[#7b3fc4]/10 mb-3" style="border-radius: 4px !important; border: 1px solid rgba(123, 63, 196, 0.15);">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Live Verification System
                </span>
                
                <!-- Headline -->
                <h2 class="text-base font-black text-gray-900 tracking-tight">
                    আপনার যাচাই করতে চাওয়া মোবাইল নম্বরটি দিন
                </h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-widest mt-1">
                    Instant Delivery History & Trust Score Profiler
                </p>
            </div>
            
            <!-- Input Form & Glowing Search Interface -->
            <div class="flex flex-col sm:flex-row items-center gap-3">
                <div class="flex items-center w-full border rounded focus-within:ring-2 focus-within:ring-[#7b3fc4]/50 focus-within:border-transparent transition-all px-3.5 py-1 bg-white border-[#7b3fc4]/40" style="height: 42px; border-radius: 4px !important;">
                    <i data-lucide="phone" class="text-slate-500 flex-shrink-0" style="width: 16px; height: 16px; position: relative !important; left: auto !important; top: auto !important; transform: none !important; margin-left: 6px !important; margin-right: 8px !important; display: inline-block !important;"></i>
                    <input type="text" 
                        name="phone"
                        autocomplete="on"
                        x-model="phone" 
                        @keydown.enter="checkPhone()"
                        placeholder="017XXXXXXXX" 
                        class="w-full text-sm font-mono tracking-widest text-center text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5 courier-dark-input"
                        style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; color: #1e293b !important;">
                </div>
                
                <!-- Premium tactile orange button -->
                <button @click="checkPhone()" 
                    :disabled="loading"
                    class="w-full sm:w-auto shadow-sm flex items-center justify-center gap-2 text-xs uppercase tracking-wider whitespace-nowrap cursor-pointer"
                    style="background: linear-gradient(135deg, #ff6a00, #ff8533) !important; color: white !important; font-weight: 800 !important; font-size: 12px !important; letter-spacing: 0.05em !important; padding: 0 24px !important; height: 42px !important; border-radius: 4px !important; border: none !important; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important; min-width: 130px;"
                    onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 15px rgba(255, 106, 0, 0.25)';"
                    onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                    
                    <!-- Search Text -->
                    <span x-show="!loading" class="flex items-center gap-1.5">
                        <i data-lucide="search" class="w-3.5 h-3.5"></i> সার্চ দিন
                    </span>
                    
                    <!-- Loading Spinner -->
                    <span x-show="loading" x-cloak class="flex items-center gap-1.5">
                        <svg class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24" style="width: 14px; height: 14px;">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        অনুসন্ধান...
                    </span>
                </button>
            </div>

            <!-- Highly Premium LocalStorage Recent Searches History Tags -->
            <div x-show="history.length > 0" x-cloak class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-slate-200/50">
                <span class="text-[9px] text-gray-400 font-bold uppercase tracking-wider flex items-center gap-1 mr-1">
                    <i data-lucide="history" class="w-3.5 h-3.5 text-gray-400 shrink-0"></i> Recent Checks:
                </span>
                
                <div class="flex flex-wrap items-center gap-2">
                    <template x-for="num in history" :key="num">
                        <span class="inline-flex items-center bg-white shadow-sm border border-slate-200/80 px-2.5 py-1 hover:border-slate-350 transition-all" style="border-radius: 4px !important;">
                            <!-- Clickable Phone Tag -->
                            <button @click="searchFromHistory(num)" class="text-xs font-mono font-bold tracking-wider text-slate-700 hover:text-[#7b3fc4] bg-transparent border-none p-0 cursor-pointer flex items-center gap-1">
                                <i data-lucide="smartphone" class="w-3 h-3 text-slate-400"></i>
                                <span x-text="num"></span>
                            </button>
                            <!-- Separation Line -->
                            <span class="w-[1px] h-3 bg-slate-200 mx-2"></span>
                            <!-- Removal Icon -->
                            <button @click="removeFromHistory(num)" class="text-slate-400 hover:text-red-500 transition-colors p-0 bg-transparent border-none cursor-pointer" title="Remove from history">
                                <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            </button>
                        </span>
                    </template>
                </div>
                
                <!-- Bulk Clear Button -->
                <button @click="clearHistory()" class="text-[9px] text-red-500 hover:text-red-700 font-black uppercase tracking-widest ml-auto cursor-pointer flex items-center gap-1 bg-transparent border-none" title="Clear All History">
                    <i data-lucide="trash-2" class="w-3 h-3"></i> Clear History
                </button>
            </div>
        </div>

        <!-- Loading Skeleton -->
        <div x-show="loading" x-cloak class="mt-6 bg-white border border-gray-200 shadow-sm p-6 space-y-5 animate-pulse" style="border-radius: 4px !important; background-color: #ffffff !important;">
            <div class="h-5 bg-gray-200 rounded w-1/3 mx-auto"></div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="h-20 bg-gray-100 rounded"></div>
                <div class="h-20 bg-gray-100 rounded"></div>
                <div class="h-20 bg-gray-100 rounded"></div>
            </div>
            <div class="h-10 bg-gray-100 rounded"></div>
        </div>

        <!-- Result View Card (Beautiful trust certificate layout) -->
        <div x-show="results" x-cloak class="mt-6 bg-white border border-gray-200 shadow-sm overflow-hidden transition-all duration-300" style="border-radius: 4px !important; background-color: #ffffff !important; box-shadow: 0 15px 30px -5px rgba(0,0,0,0.03), 0 0 0 1px rgba(0,0,0,0.01) !important;">
            
            <!-- Result Header with trust shield icon -->
            <div class="px-5 py-4 border-b border-gray-200 flex flex-col sm:flex-row items-center justify-between gap-3" style="background-color: #fcfcfd !important;">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded text-indigo-650 flex items-center justify-center" style="border-radius: 4px !important; background-color: #f5f3ff !important; border: 1.5px solid #e0e7ff !important;">
                        <i data-lucide="shield-check" class="w-4 h-4 text-[#7b3fc4]"></i>
                    </div>
                    <div>
                        <h3 class="text-xs font-black text-gray-900 uppercase tracking-tight">কাস্টমার ট্রাস্ট রিপোর্ট</h3>
                        <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider font-mono" x-text="phone"></p>
                    </div>
                </div>
                
                <!-- Badge for reliability -->
                <span class="px-2.5 py-0.5 text-[9px] font-black uppercase tracking-wider border shadow-sm"
                    style="border-radius: 4px !important;"
                    x-bind:style="getBadgeStyle()">
                    <span x-text="getBadgeLabel()"></span>
                </span>
            </div>

            <div class="p-6 space-y-6">
                <!-- 3-Column Metrics Grid (DEEP, RICH GRADIENT CARD OVERHAUL) -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    
                    <!-- Total Parcels (Deep Indigo/Blue Gradient Card) -->
                    <div class="p-4 flex items-center gap-3 transition-all duration-300 hover:scale-[1.02]" 
                        style="background: linear-gradient(135deg, #1e40af, #3b82f6) !important; border-radius: 4px !important; box-shadow: 0 10px 20px -3px rgba(59, 130, 246, 0.35) !important; border: none !important;">
                        <div class="w-10 h-10 rounded flex items-center justify-center shrink-0 shadow-sm bg-white/20 backdrop-blur-md" 
                            style="border-radius: 4px !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                            <i data-lucide="package" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <span class="text-[9px] text-blue-100 font-bold uppercase tracking-wider block">মোট অর্ডার সংখ্যা</span>
                            <h4 class="text-2xl font-black text-white leading-none mt-1" x-text="results ? results.total : 0">0</h4>
                        </div>
                    </div>

                    <!-- Success Parcels (Deep Emerald Green Gradient Card) -->
                    <div class="p-4 flex items-center gap-3 transition-all duration-300 hover:scale-[1.02]" 
                        style="background: linear-gradient(135deg, #065f46, #10b981) !important; border-radius: 4px !important; box-shadow: 0 10px 20px -3px rgba(16, 185, 129, 0.35) !important; border: none !important;">
                        <div class="w-10 h-10 rounded flex items-center justify-center shrink-0 shadow-sm bg-white/20 backdrop-blur-md" 
                            style="border-radius: 4px !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                            <i data-lucide="smile" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <span class="text-[9px] text-emerald-100 font-bold uppercase tracking-wider block">সফল ডেলিভারি</span>
                            <h4 class="text-2xl font-black text-white leading-none mt-1" x-text="results ? results.success_count : 0">0</h4>
                        </div>
                    </div>

                    <!-- Return Parcels (Deep Crimson/Red Gradient Card) -->
                    <div class="p-4 flex items-center gap-3 transition-all duration-300 hover:scale-[1.02]" 
                        style="background: linear-gradient(135deg, #991b1b, #ef4444) !important; border-radius: 4px !important; box-shadow: 0 10px 20px -3px rgba(239, 68, 68, 0.35) !important; border: none !important;">
                        <div class="w-10 h-10 rounded flex items-center justify-center shrink-0 shadow-sm bg-white/20 backdrop-blur-md" 
                            style="border-radius: 4px !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                            <i data-lucide="frown" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <span class="text-[9px] text-red-100 font-bold uppercase tracking-wider block">ফেরত আসা পার্সেল</span>
                            <h4 class="text-2xl font-black text-white leading-none mt-1" x-text="results ? results.return_count : 0">0</h4>
                        </div>
                    </div>

                </div>

                <!-- Delivery Success Rate Gauge (Upgraded visuals) -->
                <div class="p-4 flex flex-col md:flex-row items-center justify-between gap-4" style="background-color: #fcfcfd !important; border: 1.5px solid #e2e8f0 !important; border-radius: 4px !important; box-shadow: inset 0 2px 4px 0 rgba(0,0,0,0.01) !important;" x-show="results">
                    <div class="flex items-center gap-3.5">
                        <!-- Progress Gauge Circle with dynamic inset backgrounds -->
                        <div class="relative w-12 h-12 flex items-center justify-center rounded-full border-4 shadow-sm"
                            x-bind:style="results && results.rate >= 80 ? 'border-color: #10b981 !important; background-color: #ecfdf5 !important;' : (results && results.rate >= 50 ? 'border-color: #f59e0b !important; background-color: #fffbeb !important;' : 'border-color: #ef4444 !important; background-color: #fff5f5 !important;')">
                            <span class="text-xs font-black text-gray-900 font-mono" x-text="results ? results.rate + '%' : '0%'"></span>
                        </div>
                        <div>
                            <h4 class="text-xs font-black text-gray-900">ডেলিভারি সফলতার হার (Delivery Success Rate)</h4>
                            <p class="text-[10px] text-gray-400 font-bold mt-0.5">কুরিয়ার ডাটাবেজে এই কাস্টমারের সফল পার্সেল রিসিভ করার লাইভ পার্সেন্টেজ।</p>
                        </div>
                    </div>

                    <div class="w-full md:w-auto">
                        <!-- Progress Bar Container -->
                        <div class="w-full md:w-36 bg-gray-250 h-2 rounded-full overflow-hidden" style="border-radius: 10px !important;">
                            <!-- Progress Bar Fill -->
                            <div class="h-2 rounded-full"
                                x-bind:style="results && results.rate >= 80 ? 'background-color: #10b981 !important; width: ' + results.rate + '%;' : (results && results.rate >= 50 ? 'background-color: #f59e0b !important; width: ' + results.rate + '%;' : 'background-color: #ef4444 !important; width: ' + results.rate + '%;')"></div>
                        </div>
                    </div>
                </div>

                <!-- Highly Premium Dynamic Gradient Recommendation Card -->
                <div class="p-5 flex items-start gap-4 transition-all duration-300"
                    x-show="results"
                    style="border-radius: 4px !important;"
                    x-bind:style="getRecommendationStyle()">
                    
                    <!-- White glass dynamic container for glow contrast -->
                    <div class="w-10 h-10 rounded flex items-center justify-center shrink-0 shadow-sm bg-white/20 backdrop-blur-md"
                        style="border-radius: 4px !important; border: 1px solid rgba(255,255,255,0.25);">
                        <i x-bind:data-lucide="results && results.rate >= 80 ? 'shield-check' : (results && results.rate >= 50 ? 'alert-triangle' : 'shield-alert')" class="w-5 h-5 text-white" style="color: white !important;"></i>
                    </div>
                    <div class="space-y-1">
                        <h4 class="text-xs font-black text-white/90 uppercase tracking-wider">অ্যাডমিন রিকমেন্ডেশন (Smart Recommendation)</h4>
                        <p class="text-[11px] font-semibold leading-relaxed text-white" x-html="getRecommendationText()" style="color: white !important;"></p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Initial Placeholder Status (EXQUISITE FEATURES & ILLUSTRATION SHOWCASE) -->
        <div x-show="!results && !loading" class="mt-6 border p-8 space-y-8" 
            style="border-radius: 4px !important; background: radial-gradient(circle at top, #faf9fe, #f5f3ff) !important; border: 1px dashed rgba(123, 63, 196, 0.25) !important; box-shadow: 0 10px 15px -3px rgba(123, 63, 196, 0.02) !important;">
            
            <!-- Breathtaking center emblem -->
            <div class="text-center space-y-2">
                <div class="relative w-14 h-14 mx-auto flex items-center justify-center">
                    <span class="absolute inset-0 bg-[#7b3fc4]/10 rounded-full animate-ping" style="border-radius: 50% !important;"></span>
                    <div class="w-12 h-12 text-white rounded-full flex items-center justify-center shadow-md relative z-10" style="border-radius: 50% !important; background-color: #7b3fc4 !important; border: none !important;">
                        <i data-lucide="shield" class="w-5 h-5" style="color: #ffffff !important;"></i>
                    </div>
                </div>
                <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest pt-2" style="color: #4f46e5 !important;">অনুসন্ধানের জন্য প্রস্তুত</h4>
                <p class="text-[10px] text-indigo-800 font-bold max-w-sm mx-auto leading-relaxed">ডেলিভারি তথ্য এবং নির্ভরযোগ্যতা যাচাই করতে কাস্টমারের মোবাইল নম্বরটি দিয়ে ডান পাশের সার্চ বোতামে ক্লিক করুন।</p>
            </div>

            <!-- Sleek Feature Rows describing capabilities -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pt-4 border-t border-dashed border-[#7b3fc4]/20">
                
                <!-- Live Courier Link -->
                <div class="flex flex-col md:flex-row items-center md:items-start gap-3 text-center md:text-left">
                    <div class="w-8 h-8 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #4f46e5 !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="link" class="w-4 h-4" style="color: #ffffff !important;"></i>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-[9px] font-black text-indigo-900 uppercase tracking-wider">Live Courier Sync</div>
                        <p class="text-[9px] text-gray-400 font-bold leading-normal">
                            সরাসরি স্টিডফাস্ট কুরিয়ারের লাইভ ডাটাবেজ থেকে ডেলিভারি পরিসংখ্যান লোড করা হয়।
                        </p>
                    </div>
                </div>

                <!-- Live success rate calculation -->
                <div class="flex flex-col md:flex-row items-center md:items-start gap-3 text-center md:text-left">
                    <div class="w-8 h-8 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #10b981 !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="bar-chart-3" class="w-4 h-4" style="color: #ffffff !important;"></i>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-[9px] font-black text-indigo-900 uppercase tracking-wider">Success Ratio</div>
                        <p class="text-[9px] text-gray-400 font-bold leading-normal">
                            কাস্টমারের সফল অর্ডার এবং পার্সেল রিটার্নের রেকর্ডের অনুপাত নিখুঁতভাবে গণনা করে।
                        </p>
                    </div>
                </div>

                <!-- Predictive risk engine -->
                <div class="flex flex-col md:flex-row items-center md:items-start gap-3 text-center md:text-left">
                    <div class="w-8 h-8 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="cpu" class="w-4 h-4" style="color: #ffffff !important;"></i>
                    </div>
                    <div class="space-y-0.5">
                        <div class="text-[9px] font-black text-indigo-900 uppercase tracking-wider">Predictive Risk</div>
                        <p class="text-[9px] text-gray-400 font-bold leading-normal">
                            ক্ষয়ক্ষতি এড়াতে ঝুঁকিপূর্ণ কাস্টমারদের ক্যাশ-অন-ডেলিভারি নাকি অগ্রিম পেমেন্ট নেওয়া উচিত তা সাজেস্ট করে।
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('fraudChecker', () => ({
            phone: '',
            loading: false,
            results: null,
            history: [],
            
            init() {
                // Load search history from LocalStorage
                const saved = localStorage.getItem('fraud_check_history');
                if (saved) {
                    try {
                        this.history = JSON.parse(saved);
                    } catch(e) {
                        this.history = [];
                    }
                }
                setTimeout(() => {
                    lucide.createIcons();
                }, 100);
            },
            
            resetChecker() {
                this.phone = '';
                this.results = null;
                this.loading = false;
            },
            
            // Add search to history
            addToHistory(num) {
                // Strip duplicate and keep unique values
                this.history = this.history.filter(h => h !== num);
                // Unshift to place on top
                this.history.unshift(num);
                // Limit to maximum 5 items
                this.history = this.history.slice(0, 5);
                // Save to localStorage
                localStorage.setItem('fraud_check_history', JSON.stringify(this.history));
                
                setTimeout(() => {
                    lucide.createIcons();
                }, 50);
            },
            
            // Quick check from history click
            searchFromHistory(num) {
                this.phone = num;
                this.checkPhone();
            },
            
            // Remove single item from history
            removeFromHistory(num) {
                this.history = this.history.filter(h => h !== num);
                localStorage.setItem('fraud_check_history', JSON.stringify(this.history));
                setTimeout(() => {
                    lucide.createIcons();
                }, 50);
            },
            
            // Wipe history
            clearHistory() {
                this.history = [];
                localStorage.removeItem('fraud_check_history');
            },
            
            checkPhone() {
                const cleanPhone = this.phone.trim();
                if (!cleanPhone) {
                    Swal.fire({
                        icon: 'warning',
                        title: '<span style="font-family: \'Inter\', sans-serif; font-weight: 800; color: #1e293b;">মোবাইল নম্বর প্রয়োজন!</span>',
                        text: 'দয়া করে একটি মোবাইল নম্বর প্রবেশ করান।',
                        confirmButtonText: 'ঠিক আছে',
                        confirmButtonColor: '#7b3fc4'
                    });
                    return;
                }
                
                if (cleanPhone.length < 11 || isNaN(cleanPhone)) {
                    Swal.fire({
                        icon: 'error',
                        title: '<span style="font-family: \'Inter\', sans-serif; font-weight: 800; color: #1e293b;">ভুল মোবাইল নম্বর!</span>',
                        text: 'দয়া করে সঠিক ১১ সংখ্যার মোবাইল নম্বর প্রবেশ করান।',
                        confirmButtonText: 'ঠিক আছে',
                        confirmButtonColor: '#7b3fc4'
                    });
                    return;
                }
                
                // Add phone to history
                this.addToHistory(cleanPhone);
                
                this.loading = true;
                this.results = null;
                
                fetch('{{ route('admin.manual-fraud-check.api') }}?phone=' + cleanPhone)
                    .then(res => res.json())
                    .then(data => {
                        this.loading = false;
                        if (data.success) {
                            this.results = data;
                            setTimeout(() => {
                                lucide.createIcons();
                            }, 50);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: '<span style="font-family: \'Inter\', sans-serif; font-weight: 800; color: #1e293b;">ত্রুটি ঘটেছে!</span>',
                                text: data.message || 'কুরিয়ার ডাটাবেজ থেকে তথ্য আনা সম্ভব হয়নি।',
                                confirmButtonText: 'ঠিক আছে',
                                confirmButtonColor: '#7b3fc4'
                            });
                        }
                    })
                    .catch(e => {
                        this.loading = false;
                        Swal.fire({
                            icon: 'error',
                            title: '<span style="font-family: \'Inter\', sans-serif; font-weight: 800; color: #1e293b;">সার্ভার কানেকশন ত্রুটি!</span>',
                            text: 'সার্ভার সংযোগে ত্রুটি ঘটেছে! আবার চেষ্টা করুন।',
                            confirmButtonText: 'ঠিক আছে',
                            confirmButtonColor: '#7b3fc4'
                        });
                    });
            },
            
            getBadgeStyle() {
                if (!this.results) return '';
                const rate = this.results.rate;
                if (rate >= 80) return 'background-color: #d1fae5 !important; border: 1px solid #10b981 !important; color: #065f46 !important;';
                if (rate >= 50) return 'background-color: #fef3c7 !important; border: 1px solid #d97706 !important; color: #92400e !important;';
                return 'background-color: #fee2e2 !important; border: 1px solid #ef4444 !important; color: #991b1b !important;';
            },
            
            getBadgeLabel() {
                if (!this.results) return '';
                const rate = this.results.rate;
                if (rate >= 80) return 'Very Trustworthy';
                if (rate >= 50) return 'Medium Risk';
                return 'High Fraud Risk';
            },
            
            getRecommendationStyle() {
                if (!this.results) return '';
                const rate = this.results.rate;
                if (rate >= 80) return 'background: linear-gradient(135deg, #10b981, #047857) !important; border: none !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.2) !important;';
                if (rate >= 50) return 'background: linear-gradient(135deg, #f59e0b, #b45309) !important; border: none !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(245, 158, 11, 0.2) !important;';
                return 'background: linear-gradient(135deg, #ef4444, #be123c) !important; border: none !important; color: #ffffff !important; box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.2) !important;';
            },
            
            getRecommendationText() {
                if (!this.results) return '';
                const rate = this.results.rate;
                if (rate >= 80) {
                    return '✅ <strong class="text-white">অত্যন্ত বিশ্বস্ত কাস্টমার!</strong> এই নম্বরের ডেলিভারি রেট <strong>' + rate + '%</strong> যা অসাধারণ। কোনো রকম দ্বিধা ছাড়াই অর্ডারটি প্রসেস ও কুরিয়ারে শিপমেন্ট করতে পারেন।';
                }
                if (rate >= 50) {
                    return '⚠️ <strong class="text-white">মাঝারি ঝুঁকির কাস্টমার!</strong> ডেলিভারি রেট <strong>' + rate + '%</strong>। শিপমেন্ট করার আগে কাস্টমারকে কল দিয়ে মোবাইল নম্বর ও ডেলিভারি ঠিকানা ১০০% ভেরিফাই করে নেওয়া ভালো হবে।';
                }
                return '🚨 <strong class="text-white">ঝুঁকিপূর্ণ কাস্টমার!</strong> এই নম্বরের ডেলিভারি রেট মাত্র <strong>' + rate + '%</strong> এবং রিটার্নের রেকর্ড অনেক বেশি। কুরিয়ার চার্জ লস এড়াতে পার্সেলটি পাঠানোর আগে <strong>বিকাশ বা নগদে অগ্রিম ডেলিভারি ফি চার্জ</strong> করে নেওয়া সবচাইতে নিরাপদ ও বুদ্ধিমানের কাজ হবে!';
            }
        }));
    });
</script>
@endpush

@endsection
