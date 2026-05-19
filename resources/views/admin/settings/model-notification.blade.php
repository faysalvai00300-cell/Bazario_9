@extends('layouts.admin')
@section('title', 'Model Notification Settings')
@section('content')

<div class="min-h-screen bg-[#ffffff] -m-4 sm:-m-6 lg:-m-8 p-4 sm:p-6 lg:p-8" 
     x-data="{ 
        text: {{ json_encode(old('model_notification', $settings->model_notification ?? '')) }},
        bg: '{{ old('notification_bg_color', $settings->notification_bg_color ?? '#1e1e2d') }}',
        textColor: '{{ old('notification_text_color', $settings->notification_text_color ?? '#ffffff') }}',
        textSize: '{{ old('notification_text_size', $settings->notification_text_size ?? '15') }}',
        effect: '{{ old('notification_effect', $settings->notification_effect ?? 'shine') }}',
        animSpeed: '{{ old('notification_animation_speed', $settings->notification_animation_speed ?? '4') }}',
        initialText: {{ json_encode($settings->model_notification ?? '') }},
        initialBg: '{{ $settings->notification_bg_color ?? '#1e1e2d' }}',
        initialTextColor: '{{ $settings->notification_text_color ?? '#ffffff' }}',
        initialTextSize: '{{ $settings->notification_text_size ?? '15' }}',
        initialEffect: '{{ $settings->notification_effect ?? 'shine' }}',
        initialAnimSpeed: '{{ $settings->notification_animation_speed ?? '4' }}',
        resetForm() {
            this.text = this.initialText;
            this.bg = this.initialBg;
            this.textColor = this.initialTextColor;
            this.textSize = this.initialTextSize;
            this.effect = this.initialEffect;
            this.animSpeed = this.initialAnimSpeed;
        }
     }">
    
    <!-- Top Actions Header (Exactly like All Orders and Manual Fraud Check - matched to White page background) -->
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #ffffff; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="p-4 rounded border" style="border-radius: 4px !important; background-color: #ffffff !important; border: 1px solid #e2e8f0 !important; box-shadow: 0 4px 6px -1px rgba(15, 23, 42, 0.03), 0 2px 4px -2px rgba(15, 23, 42, 0.02) !important;">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap items-center gap-5">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>
                    
                    <button @click="resetForm()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" style="border-radius: 4px !important; transition: all 0.2s ease;" title="Reset / Reload Saved Settings" type="button">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                    
                    <span class="text-xs font-black text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-orange-500 rounded-full animate-pulse"></span>
                        Model Notification Styling Panel
                    </span>
                </div>
                
                <!-- Active status badge depending on notification text -->
                <div class="flex items-center gap-5">
                    <span class="flex items-center gap-2 px-3 py-1.5 text-[9px] font-black uppercase tracking-widest border shadow-sm transition-all duration-300" 
                        x-show="text && text.trim().length > 0"
                        style="border-radius: 4px !important; background-color: #ecfdf5 !important; border: 1px solid #a7f3d0 !important; color: #065f46 !important;">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse" style="border-radius: 50% !important;"></span>
                        Notification is Live
                    </span>
                    <span class="flex items-center gap-2 px-3 py-1.5 text-[9px] font-black uppercase tracking-widest border shadow-sm transition-all duration-300" 
                        x-show="!text || text.trim().length === 0"
                        x-cloak
                        style="border-radius: 4px !important; background-color: #f1f5f9 !important; border: 1px solid #cbd5e1 !important; color: #475569 !important;">
                        <span class="w-2 h-2 bg-slate-400 rounded-full" style="border-radius: 50% !important;"></span>
                        Notification is Inactive
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container Card (With 4px corners and clean, soft-bordered layout) -->
    <div class="max-w-6xl mx-auto mt-6">
        <div class="bg-white rounded border p-6 sm:p-8" 
             style="border-radius: 4px !important; border: 1px solid #e2e8f0 !important; box-shadow: 0 10px 15px -3px rgba(15, 23, 42, 0.04), 0 4px 6px -2px rgba(15, 23, 42, 0.02) !important;">
            
            <form action="{{ route('admin.settings.model-notification.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    
                    <!-- Advanced Controls Grid -->
                    <div class="space-y-6">
                        
                        <!-- Header Title inside Card -->
                        <div class="border-b border-slate-100 pb-4 mb-4 flex items-center gap-3">
                            <div class="w-9 h-9 rounded flex items-center justify-center text-white shrink-0 shadow-sm" style="background-color: #7b3fc4 !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="sliders" class="w-4.5 h-4.5" style="color: #ffffff !important;"></i>
                            </div>
                            <div>
                                <span class="inline-flex items-center gap-1 px-1.5 py-0.5 rounded text-[8px] font-black uppercase tracking-widest text-[#7b3fc4] bg-[#7b3fc4]/10" style="border-radius: 4px !important; border: 1px solid rgba(123, 63, 196, 0.15);">
                                    Custom Settings Engine
                                </span>
                                <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest mt-0.5" style="color: #1e293b !important;">Advanced Styling Controls</h3>
                            </div>
                        </div>
                        
                        <!-- Notification Message Textarea -->
                        <div>
                            <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Notification Text</label>
                            <textarea name="model_notification" rows="4" x-model="text"
                                placeholder="Enter your notification banner message here..."
                                class="w-full border text-sm focus:outline-none transition-all"
                                style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; padding: 10px 14px !important; line-height: 1.5 !important;"
                                onfocus="this.style.borderColor='#7b3fc4'; this.style.boxShadow='0 0 0 3px rgba(123, 63, 196, 0.12)';"
                                onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">{{ old('model_notification', $settings->model_notification ?? '') }}</textarea>
                        </div>

                        <!-- 2-Column Color Input controls (Premium visual masking style) -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            
                            <!-- Background color block -->
                            <div>
                                <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Background Color</label>
                                <div class="flex items-center gap-2">
                                    <!-- Customized Masked Color Circle -->
                                    <div class="relative w-12 h-10 border border-slate-300 rounded overflow-hidden shadow-sm shrink-0" style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important;">
                                        <input type="color" name="notification_bg_color" x-model="bg"
                                            class="absolute inset-0 w-full h-full p-0 border-none cursor-pointer scale-150">
                                    </div>
                                    <input type="text" x-model="bg" 
                                        class="flex-1 border text-xs uppercase font-mono font-bold tracking-wider"
                                        style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; height: 40px !important; padding: 0 12px !important;"
                                        onfocus="this.style.borderColor='#7b3fc4';" onblur="this.style.borderColor='#cbd5e1';">
                                </div>
                            </div>
                            
                            <!-- Text color block -->
                            <div>
                                <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Text Color</label>
                                <div class="flex items-center gap-2">
                                    <!-- Customized Masked Color Circle -->
                                    <div class="relative w-12 h-10 border border-slate-300 rounded overflow-hidden shadow-sm shrink-0" style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important;">
                                        <input type="color" name="notification_text_color" x-model="textColor"
                                            class="absolute inset-0 w-full h-full p-0 border-none cursor-pointer scale-150">
                                    </div>
                                    <input type="text" x-model="textColor" 
                                        class="flex-1 border text-xs uppercase font-mono font-bold tracking-wider"
                                        style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; height: 40px !important; padding: 0 12px !important;"
                                        onfocus="this.style.borderColor='#7b3fc4';" onblur="this.style.borderColor='#cbd5e1';">
                                </div>
                            </div>

                        </div>

                        <!-- Range controls with input numerical fields -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            
                            <!-- Text size slider -->
                            <div>
                                <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Text Size (Pixels)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="10" max="30" step="1" x-model="textSize" class="flex-1 accent-[#7b3fc4] cursor-pointer h-1.5 bg-slate-200 rounded-lg">
                                    <input type="text" name="notification_text_size" x-model="textSize" 
                                        class="w-14 border text-center text-xs font-mono font-bold"
                                        style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; height: 36px !important;"
                                        onfocus="this.style.borderColor='#7b3fc4';" onblur="this.style.borderColor='#cbd5e1';">
                                </div>
                            </div>
                            
                            <!-- Animation speed slider -->
                            <div>
                                <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Animation Speed (Seconds)</label>
                                <div class="flex items-center gap-3">
                                    <input type="range" min="1" max="10" step="0.5" x-model="animSpeed" class="flex-1 accent-[#7b3fc4] cursor-pointer h-1.5 bg-slate-200 rounded-lg">
                                    <input type="text" name="notification_animation_speed" x-model="animSpeed" 
                                        class="w-14 border text-center text-xs font-mono font-bold"
                                        style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; height: 36px !important;"
                                        onfocus="this.style.borderColor='#7b3fc4';" onblur="this.style.borderColor='#cbd5e1';">
                                </div>
                            </div>

                        </div>

                        <!-- Dropdown choice for visual effect -->
                        <div>
                            <label class="text-[10px] font-black text-gray-700 mb-2 block uppercase tracking-wider">Visual Effect</label>
                            <select name="notification_effect" x-model="effect"
                                class="w-full border text-sm font-semibold focus:outline-none"
                                style="border-radius: 4px !important; border: 1.5px solid #cbd5e1 !important; height: 42px !important; padding: 0 12px !important;"
                                onfocus="this.style.borderColor='#7b3fc4';" onblur="this.style.borderColor='#cbd5e1';">
                                <option value="none">None (Static)</option>
                                <option value="shine">Premium Shine</option>
                                <option value="pulse">Soft Pulse Glow</option>
                                <option value="marquee">Scrolling Marquee</option>
                            </select>
                        </div>

                        <!-- Premium tactile orange submission button -->
                        <div class="pt-4 flex justify-end">
                            <button type="submit" class="w-full sm:w-auto shadow-sm flex items-center justify-center gap-2 text-xs uppercase tracking-wider whitespace-nowrap cursor-pointer"
                                style="background: linear-gradient(135deg, #ff6a00, #ff8533) !important; color: white !important; font-weight: 800 !important; font-size: 12px !important; letter-spacing: 0.05em !important; padding: 0 32px !important; height: 42px !important; border-radius: 4px !important; border: none !important; transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1) !important;"
                                onmouseover="this.style.transform='translateY(-1px)'; this.style.boxShadow='0 6px 15px rgba(255, 106, 0, 0.25)';"
                                onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none';">
                                <i data-lucide="save" class="w-4 h-4"></i> Save Styling
                            </button>
                        </div>
                    </div>

                    <!-- Live Preview Display Panel -->
                    <div class="bg-slate-50 border border-dashed border-slate-200 p-6 flex flex-col justify-center relative" 
                         style="border-radius: 4px !important; background: radial-gradient(circle at top, #fafafa, #f8fafc) !important;">
                        
                        <!-- Premium Preview Header badge -->
                        <h4 class="text-[10px] font-black uppercase tracking-widest text-black mb-6 text-center flex items-center justify-center gap-1.5" style="color: #000000 !important;">
                            <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-ping"></span> Live Preview Window
                        </h4>
                        
                        <!-- Preview specific styling -->
                        <style>
                            .preview-shine-v2 { position: relative; overflow: hidden; }
                            .preview-shine-v2::after {
                                content: ''; position: absolute; top: 0; left: -150%; width: 100%; height: 100%;
                                background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), rgba(255,255,255,0.35), rgba(255,255,255,0.1), transparent);
                                animation: preview-shine-v2-anim var(--speed) cubic-bezier(0.4, 0, 0.2, 1) infinite;
                                transform: skewX(-20deg);
                            }
                            @keyframes preview-shine-v2-anim { 0% { left: -150%; } 30%, 100% { left: 150%; } }
                            
                            .preview-pulse-glow { animation: preview-pulse-glow-anim var(--speed) ease-in-out infinite; }
                            @keyframes preview-pulse-glow-anim {
                                0%, 100% { opacity: 0.8; transform: scale(1); }
                                50% { opacity: 1; transform: scale(1.02); }
                            }

                            .preview-marquee {
                                white-space: nowrap;
                                animation: preview-marquee-anim calc(var(--speed) * 3) linear infinite;
                                display: inline-block;
                                vertical-align: middle !important;
                                line-height: normal !important;
                                padding-left: 100%;
                            }
                            @keyframes preview-marquee-anim {
                                0% { transform: translateX(0); }
                                100% { transform: translateX(-100%); }
                            }
                        </style>

                        <!-- Premium Live Banner Container with sharp 4px radius -->
                        <div class="relative py-6 px-4 flex items-center justify-center shadow-xl border border-white/5 transition-all duration-300 overflow-hidden"
                             style="border-radius: 4px !important;"
                             :class="{ 'preview-shine-v2': effect === 'shine', 'preview-pulse-glow': effect === 'pulse' }"
                             :style="{ backgroundColor: bg, '--speed': animSpeed + 's' }">
                            
                            <!-- Added Flex layout and items-center to center marquee perfectly without clipping -->
                            <div class="w-full flex items-center" :class="{ 'overflow-hidden': effect === 'marquee' }" style="min-height: 40px;">
                                <p class="relative z-10 font-black tracking-[0.15em] text-center uppercase transition-all duration-300" 
                                   :class="{ 'preview-marquee': effect === 'marquee' }"
                                   :style="{ color: textColor, fontSize: textSize + 'px', textShadow: '0 0 10px ' + textColor + '44', whiteSpace: effect === 'marquee' ? 'nowrap' : 'pre-wrap', lineHeight: 'normal' }"
                                   x-text="text || 'Your message will appear here...'">
                                </p>
                            </div>
                        </div>
                        
                        <!-- Interactive Preview Instruction footnotes -->
                        <p class="text-[9px] text-black font-bold mt-6 text-center italic underline underline-offset-4 decoration-slate-400" style="color: #000000 !important;">
                            * Dynamic changes in text size, animation speeds, and colors reflect immediately above.
                        </p>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

{{-- SweetAlert2 Dynamic Popup on Save Success --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: '<span style="font-family: \'Inter\', sans-serif; font-weight: 800; color: #1e293b;">সংরক্ষণ সফল হয়েছে!</span>',
            text: '{{ session('success') }}',
            confirmButtonText: 'ঠিক আছে',
            confirmButtonColor: '#7b3fc4'
        });
    });
</script>
@endif

@endsection
