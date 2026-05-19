@extends('layouts.admin')
@section('title', 'Sitemap Management')
@section('content')

<style>
    .stat-box {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 4px;
        padding: 16px 20px;
    }
    .stat-box-label {
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #9ca3af;
        margin-bottom: 8px;
    }
    .stat-box-value {
        font-size: 14px;
        font-weight: 800;
        color: #111827;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .sitemap-url-input {
        font-family: 'SFMono-Regular', Consolas, monospace;
        font-size: 12px;
        background: #f9fafb;
        border: 1.5px solid #e5e7eb;
        border-radius: 4px;
        padding: 9px 14px;
        color: #374151;
        width: 100%;
        outline: none;
        transition: border-color 0.15s;
    }
    .sitemap-url-input:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.08);
    }

    .activity-dot-success { background-color: #10b981; }
    .activity-dot-error   { background-color: #ef4444; }
    .activity-dot-warning { background-color: #f59e0b; }
    .activity-dot-info    { background-color: #6366f1; }

    .generate-btn {
        background: linear-gradient(135deg, #6366f1, #4f46e5) !important;
        color: #fff !important;
        border: none !important;
        border-radius: 4px !important;
        padding: 10px 22px !important;
        font-size: 11px !important;
        font-weight: 800 !important;
        text-transform: uppercase !important;
        letter-spacing: 0.07em !important;
        display: flex !important;
        align-items: center !important;
        gap: 7px !important;
        cursor: pointer !important;
        transition: all 0.2s !important;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(99,102,241,0.3) !important;
    }
    .generate-btn:hover {
        background: linear-gradient(135deg, #4f46e5, #4338ca) !important;
        box-shadow: 0 6px 16px rgba(99,102,241,0.4) !important;
        transform: translateY(-1px) !important;
    }
</style>

<div id="sitemap-container">

    {{-- ===== STICKY ACTION HEADER ===== --}}
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>

                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i>
                    </button>

                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-indigo-500 rounded-full animate-pulse"></span>
                        Sitemap Management
                    </span>
                    <span class="text-[10px] text-gray-400 font-semibold hidden sm:block">Configure search engine indexing protocols</span>
                </div>

                {{-- System Health Badge --}}
                <div class="flex items-center gap-2">
                    @if($isHealthy)
                    <span class="flex items-center gap-1.5 px-3 py-1.5 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider border border-emerald-200">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        System Healthy
                    </span>
                    @else
                    <span class="flex items-center gap-1.5 px-3 py-1.5 rounded bg-orange-50 text-orange-700 text-[10px] font-black uppercase tracking-wider border border-orange-200">
                        <span class="w-2 h-2 rounded-full bg-orange-500 animate-pulse"></span>
                        Needs Regeneration
                    </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded text-sm flex items-center gap-2 shadow-sm">
        <i data-lucide="check-circle" class="w-5 h-5 text-emerald-500 flex-shrink-0"></i>
        <span class="font-semibold">{{ session('success') }}</span>
    </div>
    @endif
    @if(session('error'))
    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded text-sm flex items-center gap-2 shadow-sm">
        <i data-lucide="alert-circle" class="w-5 h-5 text-red-500 flex-shrink-0"></i>
        <span class="font-semibold">{{ session('error') }}</span>
    </div>
    @endif

    {{-- ===== MAIN CARD ===== --}}
    <div class="bg-white border border-gray-200 shadow-sm overflow-hidden mb-6" style="border-radius: 4px; border-top: 4px solid #6366f1;">

        {{-- Card Header --}}
        <div class="px-5 py-4 border-b border-gray-100 flex items-center gap-3">
            <div class="w-9 h-9 rounded flex items-center justify-center text-white" style="background: linear-gradient(135deg, #6366f1, #4f46e5);">
                <i data-lucide="map" style="width: 16px; height: 16px;"></i>
            </div>
            <div>
                <span class="text-[12px] font-black text-indigo-700 uppercase tracking-widest">XML Sitemap Configuration</span>
                <p class="text-[10px] text-gray-400 font-semibold mt-0.5 font-mono">sitemap.xml</p>
            </div>
        </div>

        {{-- Stat Boxes --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-5 border-b border-gray-100 bg-gray-50/50">
            {{-- Last Generated --}}
            <div class="stat-box">
                <p class="stat-box-label">Last Generated</p>
                <div class="stat-box-value">
                    @if($lastGenerated)
                        <i data-lucide="clock" style="width: 14px; height: 14px; color: #6366f1;"></i>
                        <span>{{ $lastGenerated->format('M d, Y') }} &bull; {{ $lastGenerated->format('h:i A') }}</span>
                    @else
                        <i data-lucide="clock" style="width: 14px; height: 14px; color: #9ca3af;"></i>
                        <span class="text-gray-400">Never Generated</span>
                    @endif
                </div>
                @if($lastGenerated)
                <p class="text-[10px] text-gray-400 font-semibold mt-1.5">{{ $lastGenerated->diffForHumans() }}</p>
                @endif
            </div>

            {{-- File Path --}}
            <div class="stat-box">
                <p class="stat-box-label">File Path</p>
                <div class="stat-box-value">
                    <i data-lucide="file-code" style="width: 14px; height: 14px; color: #6366f1;"></i>
                    <span class="font-mono text-[12px]">/public/sitemap.xml</span>
                </div>
                @if($fileSize)
                <p class="text-[10px] text-gray-400 font-semibold mt-1.5">File size: {{ $fileSize }}</p>
                @else
                <p class="text-[10px] text-orange-400 font-semibold mt-1.5">File not found</p>
                @endif
            </div>

            {{-- Update Frequency --}}
            <div class="stat-box">
                <p class="stat-box-label">Update Frequency</p>
                <div class="stat-box-value">
                    <i data-lucide="repeat" style="width: 14px; height: 14px; color: #6366f1;"></i>
                    <span>Hourly (Auto)</span>
                </div>
                @if($urlCount > 0)
                <p class="text-[10px] text-gray-400 font-semibold mt-1.5">{{ number_format($urlCount) }} URLs indexed</p>
                @else
                <p class="text-[10px] text-gray-400 font-semibold mt-1.5">No URLs indexed yet</p>
                @endif
            </div>
        </div>

        {{-- URL Row + Generate Button --}}
        <div class="p-5">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3">
                <div class="flex-1 w-full">
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mb-2">
                        <span class="text-indigo-600">Public</span> Sitemap URL
                    </p>
                    <div class="flex items-center gap-2">
                        <input type="text" id="sitemapUrl" value="{{ $sitemapUrl }}" readonly class="sitemap-url-input">
                        <button onclick="copySitemapUrl()" title="Copy URL"
                                class="w-9 h-9 flex-shrink-0 bg-slate-100 border border-slate-200 text-slate-600 rounded flex items-center justify-center hover:bg-slate-200 transition cursor-pointer">
                            <i data-lucide="copy" style="width: 14px; height: 14px;"></i>
                        </button>
                        <a href="{{ $sitemapUrl }}" target="_blank" title="Open Sitemap"
                           class="w-9 h-9 flex-shrink-0 bg-slate-100 border border-slate-200 text-slate-600 rounded flex items-center justify-center hover:bg-slate-200 transition">
                            <i data-lucide="external-link" style="width: 14px; height: 14px;"></i>
                        </a>
                    </div>
                    <p class="text-[10px] text-gray-400 font-semibold mt-1.5">
                        * Submit this URL to <a href="https://search.google.com/search-console" target="_blank" class="text-indigo-500 hover:underline">Google Search Console</a>.
                    </p>
                </div>

                {{-- Generate Button --}}
                <form action="{{ route('admin.sitemap.generate') }}" method="POST" id="generateForm" class="sm:ml-4 flex-shrink-0">
                    @csrf
                    <div class="flex flex-col items-end gap-1">
                        <button type="button" onclick="confirmGenerate()" class="generate-btn">
                            <i data-lucide="refresh-cw" style="width: 14px; height: 14px;"></i>
                            Generate Sitemap
                        </button>
                        <p class="text-[10px] text-gray-400 font-semibold">Manual override triggers instant rebuild</p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- ===== RECENT ACTIVITY ===== --}}
    <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #10b981;">

        <div class="px-5 py-3 border-b border-gray-100">
            <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Recent Activity</span>
        </div>

        <div class="divide-y divide-gray-50">
            @forelse($activityLog as $log)
            <div class="flex items-start gap-3 px-5 py-4">
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5
                    {{ $log['type'] === 'success' ? 'bg-emerald-100' : ($log['type'] === 'error' ? 'bg-red-100' : 'bg-indigo-100') }}">
                    <i data-lucide="{{ $log['type'] === 'success' ? 'check' : ($log['type'] === 'error' ? 'x' : 'info') }}"
                       class="w-3 h-3 {{ $log['type'] === 'success' ? 'text-emerald-600' : ($log['type'] === 'error' ? 'text-red-600' : 'text-indigo-600') }}"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-800">{{ $log['message'] }}</p>
                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5">{{ $log['source'] }} &bull; {{ \Carbon\Carbon::parse($log['time'])->diffForHumans() }}</p>
                </div>
            </div>
            @empty
            {{-- No activity yet — show a placeholder --}}
            <div class="flex items-start gap-3 px-5 py-4">
                <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5 bg-emerald-100">
                    <i data-lucide="check" class="w-3 h-3 text-emerald-600"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-700">No activity recorded yet. Generate your sitemap to start.</p>
                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5">System &bull; Just now</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>

    {{-- ===== SEO TIP CARD ===== --}}
    <div class="mt-6 bg-indigo-50 border border-indigo-200 rounded p-5 flex items-start gap-4">
        <div class="w-9 h-9 rounded flex-shrink-0 flex items-center justify-center bg-indigo-100">
            <i data-lucide="lightbulb" class="w-5 h-5 text-indigo-600"></i>
        </div>
        <div>
            <p class="text-[11px] font-black text-indigo-700 uppercase tracking-widest mb-1">SEO Pro Tip</p>
            <p class="text-xs text-indigo-600 font-semibold leading-relaxed">
                Regenerate your sitemap after adding new products or categories. Submit the sitemap URL to 
                <a href="https://search.google.com/search-console" target="_blank" class="underline font-black">Google Search Console</a> 
                and <a href="https://www.bing.com/webmasters" target="_blank" class="underline font-black">Bing Webmaster Tools</a> 
                for faster indexing of new pages.
            </p>
        </div>
    </div>

</div>

@push('scripts')
<script>
    function copySitemapUrl() {
        const input = document.getElementById('sitemapUrl');
        navigator.clipboard.writeText(input.value).then(() => {
            Toast.fire({ icon: 'success', title: 'Sitemap URL copied!' });
        }).catch(() => {
            input.select();
            document.execCommand('copy');
            Toast.fire({ icon: 'success', title: 'Sitemap URL copied!' });
        });
    }

    function confirmGenerate() {
        Swal.fire({
            title: 'Regenerate Sitemap?',
            text: 'This will rebuild the sitemap.xml with all current products and categories.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '<i class="swal2-icon-content"></i> Yes, Generate!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#6366f1',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            if (result.isConfirmed) {
                // Show loading
                Swal.fire({
                    title: 'Generating Sitemap...',
                    text: 'Please wait while we index all your pages.',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
                document.getElementById('generateForm').submit();
            }
        });
    }
</script>
@endpush

@endsection
