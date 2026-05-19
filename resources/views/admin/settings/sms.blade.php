@extends('layouts.admin')
@section('title', 'API Gateways (SMS & Email)')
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
    
    /* Premium background tints for SMS and Email cards */
    .sms-card {
        background-color: #fff9f3 !important; /* Extremely soft, premium orange/peach tint */
        border-top: 4px solid #FF6A00 !important;
    }
    
    .email-card {
        background-color: #f5f9ff !important; /* Extremely soft, premium light blue/indigo tint */
        border-top: 4px solid #2563eb !important;
    }
    
    /* High-end recessed input fields - STRICTLY FORCE 4PX RADIUS & SOFT SLATE-200 BORDER DEFEATING GLOBAL STYLES */
    #sms-email-page .sms-input,
    #sms-email-page .smtp-input,
    #sms-email-page .test-input,
    #sms-email-page input[type="text"], 
    #sms-email-page input[type="email"], 
    #sms-email-page input[type="url"], 
    #sms-email-page input[type="password"], 
    #sms-email-page select, 
    #sms-email-page textarea {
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
    
    #sms-email-page .sms-input:hover,
    #sms-email-page .smtp-input:hover,
    #sms-email-page .test-input:hover,
    #sms-email-page input[type="text"]:hover, 
    #sms-email-page input[type="email"]:hover, 
    #sms-email-page input[type="url"]:hover, 
    #sms-email-page input[type="password"]:hover, 
    #sms-email-page select:hover, 
    #sms-email-page textarea:hover {
        border-color: #cbd5e1 !important; /* Soft shift on hover */
    }
    
    #sms-email-page .sms-input:focus,
    #sms-email-page .smtp-input:focus,
    #sms-email-page .test-input:focus,
    #sms-email-page input[type="text"]:focus, 
    #sms-email-page input[type="email"]:focus, 
    #sms-email-page input[type="url"]:focus, 
    #sms-email-page input[type="password"]:focus, 
    #sms-email-page select:focus, 
    #sms-email-page textarea:focus {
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
    
    /* Premium Secondary Button styling */
    .payment-secondary-btn {
        background-color: #f1f5f9 !important;
        border: 1px solid #e2e8f0 !important;
        color: #334155 !important;
        border-radius: 4px !important;
        transition: all 0.2s ease-in-out !important;
        cursor: pointer !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.02) !important;
    }
    
    .payment-secondary-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
</style>

<div id="sms-email-page">
    
    {{-- ===== SUCCESS/ERROR NOTIFICATIONS ===== --}}
    @if(session('success'))
    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm flex items-center gap-2" style="border-radius: 4px !important;">
        <i data-lucide="check-circle" class="w-5 h-5 text-green-500"></i>
        {{ session('success') }}
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm flex items-center gap-2" style="border-radius: 4px !important;">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500"></i>
        {{ session('error') }}
    </div>
    @endif

    {{-- ===== PREMIUM TOP HEADER (MATCHES ALL ORDERS/REVIEWS) ===== --}}
    <div class="page-header shadow-sm mb-6" style="border-radius: 4px !important; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02) !important;">
        <div class="flex items-center gap-4">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="width: 2.25rem; height: 2.25rem; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important;">
                <i data-lucide="sliders" class="w-5 h-5" style="color: #ffffff !important;"></i>
            </div>
            <div>
                <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight leading-none" style="margin: 0;">API Gateways (SMS & Email)</h2>
                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5" style="margin: 0; letter-spacing: 0.05em;">Configure bulk SMS notifications API credentials and outgoing SMTP configurations</p>
            </div>
        </div>
        
        <div class="flex items-center gap-3">
            <button type="button" onclick="location.reload()" class="w-10 h-10 bg-slate-50 hover:bg-slate-100 text-slate-500 border border-gray-200 shadow-sm flex items-center justify-center transition cursor-pointer" style="border-radius: 8px !important;" title="Reload Page">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
            </button>
        </div>
    </div>

    {{-- ===== GATEWAYS GRID (STRETCHED FOR SYMMETRY) ===== --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-stretch mb-8">
        
        <!-- SMS Configuration Box (Top Orange Stripe) -->
        <form action="{{ route('admin.settings.sms.update') }}" method="POST" class="flex flex-col h-full">
            @csrf
            @method('PUT')
            <!-- Hidden field to preserve SMTP active state on separate submit -->
            <input type="hidden" name="is_smtp_active" value="{{ old('is_smtp_active', $settings->is_smtp_active ?? false) ? '1' : '0' }}">
            
            <div class="admin-card sms-card flex flex-col h-full shadow-sm">
                <div class="p-6 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-orange-200/30">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #ea580c !important; border: none !important; border-radius: 4px !important;">
                                    <i data-lucide="message-square" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">SMS Settings</h3>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Gateway Configuration</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="is_sms_active" value="0">
                                    <input type="checkbox" name="is_sms_active" value="1" {{ old('is_sms_active', $settings->is_sms_active ?? false) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #FF6A00 !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Disabled</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #FF6A00 !important;">Active</span>
                                </label>
                            </div>
                        </div>

                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-4"><i data-lucide="info" class="w-3.5 h-3.5 inline mr-1"></i> Send real SMS for login OTPs. If disabled, OTPs are logged silently.</p>
                        
                        <div class="space-y-5">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Base API URL</label>
                                <input type="url" name="sms_api_url" value="{{ old('sms_api_url', $settings->sms_api_url ?? '') }}" placeholder="e.g. http://bulksmsbd.net/api/smsapi?api_key=[KEY]&number=[TO]&senderid=[SENDER]&message=[MESSAGE]" class="sms-input">
                                <p class="text-[10px] text-gray-400 mt-2 block font-medium">Use markers in the URL: <br>
                                    <code class="text-black bg-gray-100 px-1 rounded">[USER]</code> = Email/Username,
                                    <code class="text-black bg-gray-100 px-1 rounded">[KEY]</code> = API Key, <br>
                                    <code class="text-black bg-gray-100 px-1 rounded">[SENDER]</code> = Sender ID,
                                    <code class="text-black bg-gray-100 px-1 rounded">[TO]</code> = Number,
                                    <code class="text-black bg-gray-100 px-1 rounded">[MESSAGE]</code> = SMS.
                                </p>
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">SMS Username / Email</label>
                                <input type="text" name="sms_username" value="{{ old('sms_username', $settings->sms_username ?? '') }}" placeholder="Enter MiMSMS Email" class="sms-input">
                            </div>
                            
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">API Key / Token</label>
                                <input type="text" name="sms_api_key" value="{{ old('sms_api_key', $settings->sms_api_key ?? '') }}" placeholder="Enter API Key" class="sms-input">
                            </div>

                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Sender ID</label>
                                <input type="text" name="sms_sender_id" value="{{ old('sms_sender_id', $settings->sms_sender_id ?? '') }}" placeholder="e.g. Bazario" class="sms-input">
                            </div>

                            <div class="pt-4 border-t border-orange-200/30">
                                <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Test SMS Connection</label>
                                <div class="flex gap-2">
                                    <input type="text" id="test_phone" placeholder="Phone Number" class="test-input flex-1">
                                    <button type="button" onclick="sendTestSms()" class="payment-secondary-btn px-4 py-2 text-xs font-bold">
                                        <i data-lucide="smartphone" class="w-4 h-4 mr-1"></i> Send Test
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-orange-200/30">
                        <button type="submit" class="payment-save-btn w-full text-[10px] font-black uppercase tracking-widest py-3 shadow-md border-none cursor-pointer flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Save SMS Configuration
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <!-- Email Configuration Box (Top Blue Stripe) -->
        <form action="{{ route('admin.settings.sms.update') }}" method="POST" class="flex flex-col h-full">
            @csrf
            @method('PUT')
            <!-- Hidden field to preserve SMS active state on separate submit -->
            <input type="hidden" name="is_sms_active" value="{{ old('is_sms_active', $settings->is_sms_active ?? false) ? '1' : '0' }}">

            <div class="admin-card email-card flex flex-col h-full shadow-sm">
                <div class="p-6 flex flex-col h-full justify-between">
                    <div>
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6 pb-4 border-b border-blue-200/30">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #2563eb !important; border: none !important; border-radius: 4px !important;">
                                    <i data-lucide="mail" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                                </div>
                                <div>
                                    <h3 class="text-sm font-black text-slate-800 uppercase tracking-tight">Email (SMTP) Settings</h3>
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Mail Server Configuration</p>
                                </div>
                            </div>
                            
                            <div class="flex items-center">
                                <label class="switch-label-container select-none gap-2">
                                    <input type="hidden" name="is_smtp_active" value="0">
                                    <input type="checkbox" name="is_smtp_active" value="1" {{ old('is_smtp_active', $settings->is_smtp_active ?? false) ? 'checked' : '' }} class="sr-only switch-checkbox">
                                    <div class="switch-capsule" style="--active-color: #2563eb !important;">
                                        <div class="switch-knob"></div>
                                    </div>
                                    <span class="text-[10px] font-black text-slate-400 uppercase tracking-wider select-none status-disabled-label">Disabled</span>
                                    <span class="text-[10px] font-black uppercase tracking-wider select-none status-active-label" style="color: #2563eb !important;">Active</span>
                                </label>
                            </div>
                        </div>

                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mb-4"><i data-lucide="info" class="w-3.5 h-3.5 inline mr-1"></i> Send transactional and OTP emails via your custom SMTP server.</p>
                        
                        <div class="space-y-5">
                            <div class="grid grid-cols-2 gap-4">
                                <div class="col-span-2">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">SMTP Host</label>
                                    <input type="text" name="smtp_host" value="{{ old('smtp_host', $settings->smtp_host ?? '') }}" placeholder="e.g. mail.Bazario.com" class="smtp-input">
                                </div>
                                
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">SMTP Port</label>
                                    <input type="text" name="smtp_port" value="{{ old('smtp_port', $settings->smtp_port ?? '') }}" placeholder="e.g. 465 or 587" class="smtp-input">
                                </div>
                                
                                <div class="col-span-2 sm:col-span-1">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Encryption</label>
                                    <select name="smtp_encryption" class="smtp-input">
                                        <option value="tls" {{ old('smtp_encryption', $settings->smtp_encryption ?? '') == 'tls' ? 'selected' : '' }}>TLS</option>
                                        <option value="ssl" {{ old('smtp_encryption', $settings->smtp_encryption ?? '') == 'ssl' ? 'selected' : '' }}>SSL</option>
                                    </select>
                                </div>

                                <div class="col-span-2">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">SMTP Username / Email</label>
                                    <input type="text" name="smtp_username" value="{{ old('smtp_username', $settings->smtp_username ?? '') }}" placeholder="e.g. info@Bazario.com" class="smtp-input">
                                </div>

                                <div class="col-span-2">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">SMTP Password</label>
                                    <input type="password" name="smtp_password" value="{{ old('smtp_password', $settings->smtp_password ?? '') }}" placeholder="Enter password" class="smtp-input">
                                </div>

                                <div class="col-span-2">
                                    <label class="text-[10px] font-bold text-gray-400 uppercase mb-2 block">Sender "From" Address</label>
                                    <input type="email" name="smtp_from_address" value="{{ old('smtp_from_address', $settings->smtp_from_address ?? '') }}" placeholder="e.g. no-reply@Bazario.com" class="smtp-input">
                                </div>

                                <div class="col-span-2 pt-4 border-t border-blue-200/30">
                                    <button type="button" onclick="document.getElementById('test-smtp-form').submit();" class="payment-secondary-btn w-full py-2.5 text-xs font-bold">
                                        <i data-lucide="send" class="w-4 h-4 mr-1"></i> Send Test Email to "{{ $settings->smtp_from_address ?? 'Sender Address' }}"
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 pt-4 border-t border-blue-200/30">
                        <button type="submit" class="payment-save-btn w-full text-[10px] font-black uppercase tracking-widest py-3 shadow-md border-none cursor-pointer flex items-center justify-center gap-2">
                            <i data-lucide="save" class="w-4 h-4"></i> Save SMTP Configuration
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </div>
</div>

<form id="test-smtp-form" action="{{ route('admin.settings.test-smtp') }}" method="POST" class="hidden">
    @csrf
</form>

@endsection

@push('scripts')
<form id="test-sms-form" action="{{ route('admin.settings.test-sms') }}" method="POST" class="hidden">
    @csrf
    <input type="hidden" name="test_phone" id="hidden_test_phone">
</form>

<script>
    function sendTestSms() {
        const phone = document.getElementById('test_phone').value;
        if (!phone) {
            alert('Please enter a phone number to test.');
            return;
        }
        document.getElementById('hidden_test_phone').value = phone;
        document.getElementById('test-sms-form').submit();
    }
</script>
@endpush
