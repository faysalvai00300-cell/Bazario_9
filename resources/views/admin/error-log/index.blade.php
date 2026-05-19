@extends('layouts.admin')
@section('title', 'Error Log')
@section('content')

<style>
    .log-terminal {
        background-color: #0d1117;
        color: #c9d1d9;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 12px;
        line-height: 1.7;
        border-radius: 4px;
        padding: 20px;
        overflow-x: auto;
        white-space: pre-wrap;
        word-break: break-word;
        min-height: 300px;
        max-height: 60vh;
        overflow-y: auto;
        border: 1px solid #30363d;
    }

    .log-terminal::-webkit-scrollbar { width: 6px; height: 6px; }
    .log-terminal::-webkit-scrollbar-track { background: #161b22; }
    .log-terminal::-webkit-scrollbar-thumb { background: #30363d; border-radius: 4px; }
    .log-terminal::-webkit-scrollbar-thumb:hover { background: #484f58; }

    /* Colorize log levels */
    .log-line-error   { color: #ff7b72; }
    .log-line-warning { color: #e3b341; }
    .log-line-info    { color: #79c0ff; }
    .log-line-debug   { color: #a8dadc; }

    .log-path-badge {
        font-family: 'SFMono-Regular', Consolas, monospace;
        font-size: 11px;
        background: #1e2736;
        border: 1px solid #30363d;
        border-radius: 4px;
        padding: 6px 14px;
        color: #8b949e;
        word-break: break-all;
    }
</style>

<div id="error-log-container">

    {{-- ===== STICKY ACTION HEADER ===== --}}
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-4">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>

                    {{-- Reload --}}
                    <button onclick="location.reload()" class="w-9 h-9 bg-rose-50 text-rose-600 rounded flex items-center justify-center hover:bg-rose-600 hover:text-white transition shadow-sm border border-rose-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i>
                    </button>

                    <span class="text-[12px] font-bold text-gray-700 uppercase tracking-wider flex items-center gap-2 ml-2">
                        <span class="w-2.5 h-2.5 bg-red-500 rounded-full animate-pulse"></span>
                        Laravel Error Log
                    </span>
                </div>

                {{-- Right Buttons --}}
                <div class="flex items-center gap-2 flex-wrap">
                    {{-- Download --}}
                    @if($exists)
                    <a href="{{ route('admin.error-log.download') }}"
                       class="px-4 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-1.5 transition shadow-sm border-none cursor-pointer"
                       style="background-color: #6366f1;">
                        <i data-lucide="download" style="width: 14px; height: 14px;"></i> Download Log
                    </a>
                    @endif

                    {{-- Clear Log --}}
                    @if($exists)
                    <form action="{{ route('admin.error-log.clear') }}" method="POST" id="clearLogForm">
                        @csrf
                        <button type="button" onclick="confirmClear()"
                                class="px-4 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-1.5 transition shadow-sm border-none cursor-pointer"
                                style="background-color: #10b981;">
                            <i data-lucide="trash-2" style="width: 14px; height: 14px;"></i> Clear Log
                        </button>
                    </form>
                    @endif

                    {{-- Refresh / Refresh button --}}
                    <button onclick="location.reload()"
                            class="px-4 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-1.5 transition shadow-sm border-none cursor-pointer"
                            style="background-color: #8b5cf6;">
                        <i data-lucide="rotate-cw" style="width: 14px; height: 14px;"></i> Refresh
                    </button>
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

    {{-- ===== MAIN LOG CARD ===== --}}
    <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #ef4444;">

        {{-- Card Header --}}
        <div class="px-5 py-3 border-b border-gray-100 bg-white flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded flex items-center justify-center text-white" style="background-color: #ef4444;">
                    <i data-lucide="terminal" style="width: 16px; height: 16px;"></i>
                </div>
                <div>
                    <span class="text-[11px] font-black text-gray-900 uppercase tracking-widest">Laravel Error Log Viewer</span>
                    <p class="text-[10px] text-gray-500 font-semibold mt-0.5">Real-time application error monitoring</p>
                </div>
            </div>

            {{-- Stats Badges --}}
            <div class="flex items-center gap-2 flex-wrap">
                @if($exists)
                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-emerald-50 text-emerald-700 text-[10px] font-black uppercase tracking-wider border border-emerald-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    Log Active
                </span>
                <span class="px-2.5 py-1 rounded bg-slate-50 text-slate-600 text-[10px] font-black uppercase tracking-wider border border-slate-200">
                    {{ $logSize }}
                </span>
                <span class="px-2.5 py-1 rounded bg-blue-50 text-blue-600 text-[10px] font-black uppercase tracking-wider border border-blue-200">
                    {{ number_format($logLines) }} lines
                </span>
                @else
                <span class="flex items-center gap-1.5 px-2.5 py-1 rounded bg-gray-50 text-gray-600 text-[10px] font-black uppercase tracking-wider border border-gray-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>
                    No Log File
                </span>
                @endif
            </div>
        </div>

        {{-- Log File Path --}}
        <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex flex-wrap items-center gap-3">
            <span class="text-[10px] font-black text-gray-500 uppercase tracking-widest">File Path:</span>
            <span class="log-path-badge">storage/logs/laravel.log</span>

            @if($exists)
            <div class="ml-auto flex items-center gap-2">
                <button onclick="scrollToBottom()" class="px-3 py-1 bg-slate-100 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1 hover:bg-slate-200 transition">
                    <i data-lucide="arrow-down" style="width: 12px; height: 12px;"></i> Scroll to Latest
                </button>
                <button onclick="copyLog()" class="px-3 py-1 bg-slate-100 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1 hover:bg-slate-200 transition">
                    <i data-lucide="copy" style="width: 12px; height: 12px;"></i> Copy
                </button>
            </div>
            @endif
        </div>

        {{-- Log Content Body --}}
        <div class="p-5">
            @if(!$exists)
                <div class="text-center py-16">
                    <div class="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="file-x" class="w-8 h-8 text-gray-400"></i>
                    </div>
                    <h3 class="text-base font-black text-gray-600 uppercase tracking-widest">No Log File Found</h3>
                    <p class="text-sm text-gray-400 mt-2">The Laravel log file does not exist yet.</p>
                    <p class="text-xs text-gray-400 mt-1 font-mono">storage/logs/laravel.log</p>
                </div>
            @elseif(empty(trim($logContent)))
                <div class="text-center py-16">
                    <div class="w-16 h-16 rounded-full bg-emerald-50 flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="check-circle" class="w-8 h-8 text-emerald-500"></i>
                    </div>
                    <h3 class="text-base font-black text-emerald-600 uppercase tracking-widest">Log is Empty</h3>
                    <p class="text-sm text-gray-400 mt-2">No errors have been logged. Your application is running cleanly! 🎉</p>
                </div>
            @else
                <div id="logTerminal" class="log-terminal" id="log-content">{{ $logContent }}</div>
                <p class="text-[10px] text-gray-400 font-semibold mt-3 text-right">
                    <i>Showing last 500 lines of the log file. Download for full content.</i>
                </p>
            @endif
        </div>
    </div>

    {{-- ===== INFO CARD ===== --}}
    <div class="mt-6 bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-left: 4px solid #6366f1;">
        <div class="px-5 py-3 border-b border-gray-100">
            <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Log Level Guide</span>
        </div>
        <div class="p-5 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="flex items-center gap-3 p-3 bg-red-50 rounded border border-red-100">
                <span class="w-2.5 h-2.5 rounded-full bg-red-500 flex-shrink-0"></span>
                <div>
                    <p class="text-[10px] font-black text-red-700 uppercase tracking-widest">ERROR</p>
                    <p class="text-[10px] text-red-500 mt-0.5">Critical failures</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-yellow-50 rounded border border-yellow-100">
                <span class="w-2.5 h-2.5 rounded-full bg-yellow-500 flex-shrink-0"></span>
                <div>
                    <p class="text-[10px] font-black text-yellow-700 uppercase tracking-widest">WARNING</p>
                    <p class="text-[10px] text-yellow-500 mt-0.5">Potential issues</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-blue-50 rounded border border-blue-100">
                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 flex-shrink-0"></span>
                <div>
                    <p class="text-[10px] font-black text-blue-700 uppercase tracking-widest">INFO</p>
                    <p class="text-[10px] text-blue-500 mt-0.5">General events</p>
                </div>
            </div>
            <div class="flex items-center gap-3 p-3 bg-slate-50 rounded border border-slate-100">
                <span class="w-2.5 h-2.5 rounded-full bg-slate-500 flex-shrink-0"></span>
                <div>
                    <p class="text-[10px] font-black text-slate-700 uppercase tracking-widest">DEBUG</p>
                    <p class="text-[10px] text-slate-500 mt-0.5">Dev diagnostics</p>
                </div>
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
    // Auto-scroll terminal to bottom on load
    document.addEventListener('DOMContentLoaded', function () {
        scrollToBottom();
    });

    function scrollToBottom() {
        const terminal = document.getElementById('logTerminal');
        if (terminal) {
            terminal.scrollTop = terminal.scrollHeight;
        }
    }

    function copyLog() {
        const terminal = document.getElementById('logTerminal');
        if (!terminal) return;
        navigator.clipboard.writeText(terminal.innerText).then(() => {
            Toast.fire({ icon: 'success', title: 'Log copied to clipboard!' });
        }).catch(() => {
            Toast.fire({ icon: 'error', title: 'Failed to copy log.' });
        });
    }

    function confirmClear() {
        Swal.fire({
            title: 'Clear Error Log?',
            text: 'This will permanently delete all log entries. This action cannot be undone.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Clear It!',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('clearLogForm').submit();
            }
        });
    }
</script>
@endpush

@endsection
