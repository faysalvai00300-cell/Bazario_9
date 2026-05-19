@extends('layouts.admin')
@section('title', 'SEO Settings')
@section('content')

<style>
    #seo-settings-container label {
        text-transform: none !important;
        letter-spacing: normal !important;
        font-weight: inherit !important;
        color: inherit !important;
        margin-bottom: 0 !important;
    }
    .seo-input {
        width: 100% !important;
        border: 1.5px solid #e5e7eb !important;
        border-radius: 4px !important;
        padding: 9px 12px !important;
        font-size: 13px !important;
        outline: none !important;
        background: #fff !important;
        color: #111827 !important;
        transition: border-color 0.15s, box-shadow 0.15s !important;
    }
    .seo-input:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.08) !important;
    }
    .seo-textarea {
        width: 100% !important;
        border: 1.5px solid #e5e7eb !important;
        border-radius: 4px !important;
        padding: 9px 12px !important;
        font-size: 13px !important;
        outline: none !important;
        background: #fff !important;
        color: #111827 !important;
        resize: vertical;
        min-height: 100px;
        transition: border-color 0.15s, box-shadow 0.15s !important;
    }
    .seo-textarea:focus {
        border-color: #6366f1 !important;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.08) !important;
    }
    .char-count { font-size: 10px; font-weight: 700; text-align: right; margin-top: 4px; }
    .char-ok    { color: #10b981; }
    .char-warn  { color: #f59e0b; }
    .char-over  { color: #ef4444; }

    .serp-card { background: #fff; border: 1px solid #e8eaed; border-radius: 8px; padding: 18px 20px; font-family: arial, sans-serif; }
    .serp-domain { font-size: 12px; color: #202124; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
    .serp-title { font-size: 18px; color: #1a0dab; text-decoration: none; line-height: 1.3; display: block; margin-bottom: 6px; cursor: pointer; }
    .serp-title:hover { text-decoration: underline; }
    .serp-description { font-size: 13px; color: #4d5156; line-height: 1.58; word-break: break-word; }

    .tag-input-wrapper { border: 1.5px solid #e5e7eb; border-radius: 4px; padding: 6px 10px; background: #fff; display: flex; flex-wrap: wrap; gap: 6px; min-height: 42px; align-items: center; cursor: text; transition: border-color 0.15s, box-shadow 0.15s; }
    .tag-input-wrapper:focus-within { border-color: #6366f1 !important; box-shadow: 0 0 0 3px rgba(99,102,241,0.08) !important; }
    .tag-pill { background: #ede9fe; color: #5b21b6; border-radius: 4px; padding: 2px 8px; font-size: 11px; font-weight: 700; display: flex; align-items: center; gap: 4px; white-space: nowrap; }
    .tag-pill button { background: none; border: none; color: #7c3aed; cursor: pointer; padding: 0; line-height: 1; font-size: 12px; }
    .tag-pill button:hover { color: #4c1d95; }
    #tagRealInput { border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding: 2px 4px !important; font-size: 13px !important; color: #111827 !important; min-width: 120px; flex: 1; }

    .section-divider { display: flex; align-items: center; gap: 10px; margin: 20px 0 16px; }
    .section-divider-icon { width: 6px; height: 6px; border-radius: 50%; background: #6366f1; flex-shrink: 0; }
    .section-divider-label { font-size: 10px; font-weight: 900; text-transform: uppercase; letter-spacing: 0.1em; color: #6366f1; }
    .section-divider-line { flex: 1; height: 1px; background: #e5e7eb; }
</style>

<div id="seo-settings-container">

    {{-- Sticky Header --}}
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4">
                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload">
                        <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i>
                    </button>
                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2">
                        <span class="w-2.5 h-2.5 bg-indigo-500 rounded-full animate-pulse"></span>
                        SEO Settings
                    </span>
                </div>
                <a href="{{ route('admin.sitemap.index') }}" class="px-4 py-2 bg-slate-50 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-100 transition">
                    <i data-lucide="map" style="width: 14px; height: 14px;"></i> Sitemap Settings
                </a>
            </div>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded text-sm flex items-center gap-2 shadow-sm">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 flex-shrink-0"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- ===== LEFT: FORM ===== --}}
        <div class="lg:col-span-2">
            <form action="{{ route('admin.settings.seo.update') }}" method="POST" id="seoForm">
                @csrf
                @method('PUT')

                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #6366f1;">

                    <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
                        <div class="w-9 h-9 rounded flex items-center justify-center text-white text-[11px] font-black" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">SEO</div>
                        <div>
                            <span class="text-[12px] font-black text-indigo-700 uppercase tracking-widest">SEO Configuration</span>
                            <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Optimize your site for search engines</p>
                        </div>
                    </div>

                    <div class="p-5 space-y-5">

                        {{-- GENERAL META --}}
                        <div class="section-divider">
                            <div class="section-divider-icon"></div>
                            <span class="section-divider-label">General Meta</span>
                            <div class="section-divider-line"></div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Meta Title</label>
                            <input type="text" name="seo_meta_title" id="metaTitle"
                                   value="{{ old('seo_meta_title', $settings->seo_meta_title ?? '') }}"
                                   maxlength="80"
                                   placeholder="e.g. Bazario | Best Online Shopping Bangladesh"
                                   class="seo-input"
                                   oninput="updateCharCount('metaTitle','titleCount',60)">
                            <p class="char-count {{ strlen($settings->seo_meta_title ?? '') > 60 ? 'char-over' : (strlen($settings->seo_meta_title ?? '') > 50 ? 'char-warn' : 'char-ok') }}" id="titleCount">
                                <span id="titleCountNum">{{ strlen($settings->seo_meta_title ?? '') }}</span>/60 characters
                            </p>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Meta Description</label>
                            <textarea name="seo_meta_description" id="metaDescription"
                                      rows="4"
                                      placeholder="A compelling description that appears in Google search results..."
                                      class="seo-textarea"
                                      oninput="updateCharCount('metaDescription','descCount',160)">{{ old('seo_meta_description', $settings->seo_meta_description ?? '') }}</textarea>
                            <p class="char-count {{ strlen($settings->seo_meta_description ?? '') > 160 ? 'char-over' : (strlen($settings->seo_meta_description ?? '') > 140 ? 'char-warn' : 'char-ok') }}" id="descCount">
                                <span id="descCountNum">{{ strlen($settings->seo_meta_description ?? '') }}</span>/160 characters
                            </p>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Keywords / Tags</label>
                            <div class="tag-input-wrapper" id="tagWrapper" onclick="document.getElementById('tagRealInput').focus()">
                                <div id="tagPills" class="flex flex-wrap gap-1.5 items-center"></div>
                                <input type="text" id="tagRealInput" placeholder="Add keyword, press comma or Enter...">
                            </div>
                            <input type="hidden" name="seo_meta_keywords" id="keywordsHidden" value="{{ old('seo_meta_keywords', $settings->seo_meta_keywords ?? '') }}">
                            <p class="text-[10px] text-gray-400 font-semibold mt-1.5">Separate keywords with commas.</p>
                        </div>

                        {{-- WEBMASTER TOOLS --}}
                        <div class="section-divider">
                            <div class="section-divider-icon" style="background: #10b981;"></div>
                            <span class="section-divider-label" style="color: #10b981;">Webmaster Tools</span>
                            <div class="section-divider-line"></div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Google Search Console Verification</label>
                            <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-indigo-500/40 focus-within:border-transparent transition-all px-3 py-1 bg-white" style="border-radius: 4px;">
                                <i data-lucide="search" class="text-slate-400 flex-shrink-0 mr-2" style="width: 14px; height: 14px; color: #4285f4;"></i>
                                <input type="text" name="google_site_verification"
                                       value="{{ old('google_site_verification', $settings->google_site_verification ?? '') }}"
                                       placeholder="google-site-verification=..."
                                       class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5"
                                       style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; font-family: monospace;">
                            </div>
                            <p class="text-[10px] text-gray-400 font-semibold mt-1.5">Found in Google Search Console → Settings → Ownership verification → HTML tag.</p>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Bing Webmaster Tools Verification</label>
                            <div class="flex items-center w-full border border-gray-200 rounded focus-within:ring-2 focus-within:ring-indigo-500/40 focus-within:border-transparent transition-all px-3 py-1 bg-white" style="border-radius: 4px;">
                                <i data-lucide="globe" class="text-slate-400 flex-shrink-0 mr-2" style="width: 14px; height: 14px; color: #008272;"></i>
                                <input type="text" name="bing_site_verification"
                                       value="{{ old('bing_site_verification', $settings->bing_site_verification ?? '') }}"
                                       placeholder="msvalidate.01=..."
                                       class="w-full text-xs text-gray-800 bg-transparent border-none outline-none focus:outline-none focus:ring-0 py-1.5"
                                       style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important; font-family: monospace;">
                            </div>
                            <p class="text-[10px] text-gray-400 font-semibold mt-1.5">Found in Bing Webmaster Tools → Settings → Site verification.</p>
                        </div>

                        {{-- CUSTOM HTML --}}
                        <div class="section-divider">
                            <div class="section-divider-icon" style="background: #f59e0b;"></div>
                            <span class="section-divider-label" style="color: #d97706;">Custom Header Tags</span>
                            <div class="section-divider-line"></div>
                        </div>

                        <div>
                            <label class="text-[10px] font-black uppercase text-gray-600 mb-1.5 block tracking-widest">Custom HTML Tags (Head)</label>
                            <textarea name="custom_html_tags" rows="5"
                                      placeholder="Paste your <meta>, <script>, or <link> tags here..."
                                      class="seo-textarea" style="font-family: monospace; font-size: 12px !important;">{{ old('custom_html_tags', $settings->custom_html_tags ?? '') }}</textarea>
                            <p class="text-[10px] text-gray-400 font-semibold mt-1.5">⚠️ These tags will be injected into the <code>&lt;head&gt;</code> of every page. Be careful with scripts.</p>
                        </div>

                    </div>

                    <div class="px-5 py-4 border-t border-gray-100 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-2 transition shadow-sm border-none cursor-pointer"
                                style="background: linear-gradient(135deg, #6366f1, #4f46e5); box-shadow: 0 4px 12px rgba(99,102,241,0.3);">
                            <i data-lucide="save" style="width: 14px; height: 14px;"></i> Save SEO Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- ===== RIGHT ===== --}}
        <div class="space-y-5">

            {{-- SERP Preview --}}
            <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #4285f4;">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="eye" style="width: 14px; height: 14px; color: #4285f4;"></i>
                    <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">Search Result Preview</span>
                </div>
                <div class="p-4">
                    <div class="serp-card">
                        <div class="serp-domain">
                            <div class="w-4 h-4 rounded-full flex items-center justify-center text-white text-[8px] font-black" style="background: #4285f4; flex-shrink: 0;">G</div>
                            <span id="serpDomain">{{ parse_url(url('/'), PHP_URL_HOST) }}</span>
                        </div>
                        <a class="serp-title" id="serpTitle">{{ $settings->seo_meta_title ?? config('app.name') }}</a>
                        <p class="serp-description" id="serpDesc">{{ Str::limit($settings->seo_meta_description ?? 'No meta description provided yet.', 160) }}</p>
                    </div>
                    <p class="text-[10px] text-gray-400 text-center mt-3 font-semibold">Live preview updates as you type</p>
                </div>
            </div>

            {{-- Pro Tips --}}
            <div class="bg-amber-50 border border-amber-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-left: 4px solid #f59e0b;">
                <div class="px-5 py-3 border-b border-amber-100 flex items-center gap-2">
                    <i data-lucide="lightbulb" style="width: 14px; height: 14px; color: #d97706;"></i>
                    <span class="text-[10px] font-black text-amber-700 uppercase tracking-widest">Pro Tips</span>
                </div>
                <div class="p-4 space-y-2.5">
                    <div class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0 mt-1.5"></span><p class="text-[11px] text-amber-700 font-semibold leading-relaxed">Keep <strong>Title</strong> under 60 characters for best visibility.</p></div>
                    <div class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0 mt-1.5"></span><p class="text-[11px] text-amber-700 font-semibold leading-relaxed">Keep <strong>Description</strong> between 150–160 characters.</p></div>
                    <div class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0 mt-1.5"></span><p class="text-[11px] text-amber-700 font-semibold leading-relaxed">Use relevant keywords in the beginning of your title.</p></div>
                    <div class="flex items-start gap-2"><span class="w-1.5 h-1.5 rounded-full bg-amber-400 flex-shrink-0 mt-1.5"></span><p class="text-[11px] text-amber-700 font-semibold leading-relaxed">Avoid keyword stuffing — use 5–10 focused keywords only.</p></div>
                </div>
            </div>

            {{-- SEO Score --}}
            <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-left: 4px solid #10b981;">
                <div class="px-5 py-3 border-b border-gray-100 flex items-center gap-2">
                    <i data-lucide="bar-chart-2" style="width: 14px; height: 14px; color: #10b981;"></i>
                    <span class="text-[10px] font-black text-gray-700 uppercase tracking-widest">SEO Score</span>
                </div>
                <div class="p-4 space-y-3">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Title</span>
                            <span id="titleScore" class="text-[10px] font-black text-gray-700">0%</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div id="titleBar" class="h-full rounded-full transition-all duration-500" style="width: 0%; background: #10b981;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Description</span>
                            <span id="descScore" class="text-[10px] font-black text-gray-700">0%</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div id="descBar" class="h-full rounded-full transition-all duration-500" style="width: 0%; background: #10b981;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Keywords</span>
                            <span id="kwScore" class="text-[10px] font-black text-gray-700">0%</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div id="kwBar" class="h-full rounded-full transition-all duration-500" style="width: 0%; background: #10b981;"></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@push('scripts')
<script>
function updateCharCount(inputId, countId, limit) {
    const el  = document.getElementById(inputId);
    const wrap = document.getElementById(countId);
    if (!el || !wrap) return;
    const len = el.value.length;
    const num = document.getElementById(countId + 'Num');
    if (num) num.textContent = len;
    wrap.className = 'char-count ' + (len > limit ? 'char-over' : len > limit * 0.85 ? 'char-warn' : 'char-ok');
    if (inputId === 'metaTitle') {
        const t = document.getElementById('serpTitle');
        if (t) t.textContent = el.value || '{{ config("app.name") }}';
    }
    if (inputId === 'metaDescription') {
        const d = document.getElementById('serpDesc');
        if (d) d.textContent = el.value.substring(0, 160) || 'No meta description provided.';
    }
    updateScore();
}

function updateScore() {
    const title = document.getElementById('metaTitle')?.value || '';
    const desc  = document.getElementById('metaDescription')?.value || '';
    const kw    = document.getElementById('keywordsHidden')?.value || '';

    const tLen = title.length;
    const tScore = tLen === 0 ? 0 : (tLen >= 30 && tLen <= 60 ? 100 : tLen < 30 ? Math.round((tLen/30)*80) : Math.round(Math.max(0, 100-((tLen-60)*5))));
    const tColor = tScore >= 70 ? '#10b981' : tScore >= 40 ? '#f59e0b' : '#ef4444';

    const dLen = desc.length;
    const dScore = dLen === 0 ? 0 : (dLen >= 120 && dLen <= 160 ? 100 : dLen < 120 ? Math.round((dLen/120)*80) : Math.round(Math.max(0, 100-((dLen-160)*3))));
    const dColor = dScore >= 70 ? '#10b981' : dScore >= 40 ? '#f59e0b' : '#ef4444';

    const kwArr  = kw.split(',').map(k=>k.trim()).filter(k=>k.length>0);
    const kwScore = kwArr.length === 0 ? 0 : Math.min(100, kwArr.length * 15);
    const kwColor = kwScore >= 70 ? '#10b981' : kwScore >= 40 ? '#f59e0b' : '#ef4444';

    setBar('titleBar','titleScore', tScore, tColor);
    setBar('descBar','descScore', dScore, dColor);
    setBar('kwBar','kwScore', kwScore, kwColor);
}

function setBar(barId, scoreId, pct, color) {
    const bar   = document.getElementById(barId);
    const score = document.getElementById(scoreId);
    if (bar)   { bar.style.width = pct+'%'; bar.style.background = color; }
    if (score) { score.textContent = pct+'%'; score.style.color = color; }
}

// Tag input
let tags = [];
function initTags() {
    const hidden = document.getElementById('keywordsHidden');
    if (hidden && hidden.value.trim()) {
        tags = hidden.value.split(',').map(t=>t.trim()).filter(Boolean);
    }
    renderTags();
    updateScore();
}
function renderTags() {
    const container = document.getElementById('tagPills');
    const hidden    = document.getElementById('keywordsHidden');
    if (!container) return;
    container.innerHTML = '';
    tags.forEach((tag,i) => {
        const pill = document.createElement('span');
        pill.className = 'tag-pill';
        pill.innerHTML = `${tag}<button type="button" onclick="removeTag(${i})">&times;</button>`;
        container.appendChild(pill);
    });
    if (hidden) hidden.value = tags.join(',');
    updateScore();
}
function removeTag(index) { tags.splice(index,1); renderTags(); }

const tagInput = document.getElementById('tagRealInput');
if (tagInput) {
    tagInput.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const val = this.value.replace(',','').trim();
            if (val && !tags.includes(val)) { tags.push(val); renderTags(); }
            this.value = '';
        } else if (e.key === 'Backspace' && this.value === '' && tags.length > 0) {
            tags.pop(); renderTags();
        }
    });
}

document.addEventListener('DOMContentLoaded', function() {
    initTags();
    updateCharCount('metaTitle', 'titleCount', 60);
    updateCharCount('metaDescription', 'descCount', 160);
    updateScore();
});
</script>
@endpush

@endsection
