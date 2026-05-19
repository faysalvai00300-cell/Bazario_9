@extends('layouts.admin')
@section('title', 'Landing Pages')
@section('content')

<div id="landing-pages-container">

    {{-- ===== STICKY HEADER ===== --}}
    <div style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 24px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block">Actions:</span>

                    {{-- Export Buttons --}}
                    <button onclick="copyTable()" class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-200 transition cursor-pointer">
                        <i data-lucide="copy" style="width: 12px; height: 12px;"></i> Copy
                    </button>
                    <button onclick="window.print()" class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-200 transition cursor-pointer">
                        <i data-lucide="printer" style="width: 12px; height: 12px;"></i> Print
                    </button>
                    <button onclick="exportPDF()" class="px-3 py-1.5 bg-slate-100 border border-slate-200 text-slate-700 rounded text-[11px] font-bold flex items-center gap-1.5 hover:bg-slate-200 transition cursor-pointer">
                        <i data-lucide="file-text" style="width: 12px; height: 12px;"></i> PDF
                    </button>

                    {{-- Search --}}
                    <form method="GET" action="{{ route('admin.landing-pages.index') }}" class="flex items-center gap-1.5 ml-2">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest hidden sm:block">Search:</span>
                        <div class="flex items-center border border-gray-200 rounded bg-white overflow-hidden focus-within:border-indigo-400 focus-within:ring-2 focus-within:ring-indigo-100 transition" style="border-radius: 4px;">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search pages..."
                                   class="px-3 py-1.5 text-xs text-gray-700 outline-none border-none bg-transparent w-40"
                                   style="border: none !important; outline: none !important; box-shadow: none !important;">
                            <button type="submit" class="px-2.5 py-1.5 bg-indigo-50 border-l border-gray-200 text-indigo-600 hover:bg-indigo-100 transition cursor-pointer border-none">
                                <i data-lucide="search" style="width: 12px; height: 12px;"></i>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Create Button --}}
                <a href="{{ route('admin.landing-pages.create') }}"
                   class="px-5 py-2.5 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-2 transition shadow-sm border-none cursor-pointer"
                   style="background: linear-gradient(135deg, #7b3fc4, #5b2a99); box-shadow: 0 4px 14px rgba(123,63,196,0.35);">
                    <i data-lucide="plus" style="width: 14px; height: 14px;"></i> Create New Page
                </a>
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

    {{-- ===== MAIN TABLE CARD ===== --}}
    <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px; border-top: 4px solid #7b3fc4;">

        {{-- Card Header --}}
        <div class="px-5 py-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded flex items-center justify-center text-white" style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">
                    <i data-lucide="layout-template" style="width: 16px; height: 16px;"></i>
                </div>
                <div>
                    <span class="text-[12px] font-black text-purple-700 uppercase tracking-widest">Landing Pages</span>
                    <p class="text-[10px] text-gray-400 font-semibold mt-0.5">Manage your marketing campaign pages</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded bg-purple-50 text-purple-700 text-[10px] font-black uppercase tracking-wider border border-purple-200">
                    {{ $pages->total() }} Total Pages
                </span>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-x-auto">
            <table id="landingPagesTable" style="width: 100%; border-collapse: collapse; background: #fff; border-radius: 0; font-size: 13px;">
                <thead>
                    <tr>
                        <th style="padding: 11px 16px; text-align: left; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #374151; background: #fafafa; border-bottom: 2px solid #e5e7eb; white-space: nowrap; width: 50px;">SL</th>
                        <th style="padding: 11px 16px; text-align: left; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #374151; background: #fafafa; border-bottom: 2px solid #e5e7eb;">Landing Page Title</th>
                        <th style="padding: 11px 16px; text-align: center; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #374151; background: #fafafa; border-bottom: 2px solid #e5e7eb; white-space: nowrap;">Status</th>
                        <th style="padding: 11px 16px; text-align: center; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #374151; background: #fafafa; border-bottom: 2px solid #e5e7eb; white-space: nowrap;">Views</th>
                        <th style="padding: 11px 16px; text-align: right; font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #374151; background: #fafafa; border-bottom: 2px solid #e5e7eb; white-space: nowrap; width: 120px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pages as $index => $page)
                    <tr style="border-bottom: 1px solid #f3f4f6; transition: background 0.12s;" onmouseover="this.style.background='#faf5ff'" onmouseout="this.style.background='#fff'">

                        {{-- SL --}}
                        <td style="padding: 12px 16px; color: #6b7280; font-size: 12px; font-weight: 700; vertical-align: middle;">
                            {{ ($pages->currentPage() - 1) * $pages->perPage() + $index + 1 }}
                        </td>

                        {{-- Title + URL --}}
                        <td style="padding: 12px 16px; vertical-align: middle;">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded flex-shrink-0 flex items-center justify-center text-white mt-0.5" style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">
                                    <i data-lucide="layout-template" style="width: 13px; height: 13px;"></i>
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 text-sm leading-snug">{{ $page->title }}</p>
                                    <a href="{{ url('campaign/' . $page->slug) }}" target="_blank"
                                       class="flex items-center gap-1 text-[11px] text-indigo-500 hover:text-indigo-700 mt-0.5 font-semibold"
                                       style="text-decoration: none;">
                                        <i data-lucide="link" style="width: 10px; height: 10px;"></i>
                                        {{ url('campaign/' . $page->slug) }}
                                    </a>
                                </div>
                            </div>
                        </td>

                        {{-- Status --}}
                        <td style="padding: 12px 16px; text-align: center; vertical-align: middle;">
                            @if($page->is_active)
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
                            </span>
                            @else
                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider bg-gray-50 text-gray-500 border border-gray-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span> Inactive
                            </span>
                            @endif
                        </td>

                        {{-- Views --}}
                        <td style="padding: 12px 16px; text-align: center; vertical-align: middle;">
                            <span class="text-sm font-bold text-gray-700">{{ number_format($page->view_count) }}</span>
                        </td>

                        {{-- Actions --}}
                        <td style="padding: 12px 16px; text-align: right; vertical-align: middle;">
                            <div class="flex items-center justify-end gap-2">
                                {{-- Preview --}}
                                <a href="{{ url('campaign/' . $page->slug) }}" target="_blank"
                                   class="w-7 h-7 flex items-center justify-center rounded bg-indigo-50 text-indigo-600 hover:bg-indigo-600 hover:text-white transition border border-indigo-100"
                                   title="Preview">
                                    <i data-lucide="eye" style="width: 13px; height: 13px;"></i>
                                </a>
                                {{-- Edit --}}
                                <a href="{{ route('admin.landing-pages.edit', $page) }}"
                                   class="w-7 h-7 flex items-center justify-center rounded bg-amber-50 text-amber-600 hover:bg-amber-500 hover:text-white transition border border-amber-100"
                                   title="Edit">
                                    <i data-lucide="pencil" style="width: 13px; height: 13px;"></i>
                                </a>
                                {{-- Delete --}}
                                <button type="button" onclick="confirmDelete({{ $page->id }}, '{{ addslashes($page->title) }}')"
                                        class="w-7 h-7 flex items-center justify-center rounded bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition border border-red-100 cursor-pointer"
                                        title="Delete">
                                    <i data-lucide="trash-2" style="width: 13px; height: 13px;"></i>
                                </button>
                                <form id="delete-form-{{ $page->id }}" action="{{ route('admin.landing-pages.destroy', $page) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding: 48px 16px; text-align: center;">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-14 h-14 rounded-full bg-purple-50 flex items-center justify-center">
                                    <i data-lucide="layout-template" class="w-7 h-7 text-purple-400"></i>
                                </div>
                                <p class="text-sm font-black text-gray-500 uppercase tracking-widest">No Landing Pages Yet</p>
                                <p class="text-xs text-gray-400">Create your first marketing campaign page to get started.</p>
                                <a href="{{ route('admin.landing-pages.create') }}"
                                   class="mt-2 px-5 py-2 text-white text-[11px] font-black uppercase tracking-wider rounded flex items-center gap-2 transition shadow-sm"
                                   style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">
                                    <i data-lucide="plus" style="width: 13px; height: 13px;"></i> Create First Page
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($pages->hasPages())
        <div class="px-5 py-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
            <p class="text-[11px] text-gray-500 font-semibold">
                Showing {{ $pages->firstItem() }} to {{ $pages->lastItem() }} of {{ $pages->total() }} entries
            </p>
            <div class="flex items-center gap-1">
                {{-- Previous --}}
                @if($pages->onFirstPage())
                <span class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 text-gray-300 cursor-not-allowed">
                    <i data-lucide="chevron-left" style="width: 13px; height: 13px;"></i>
                </span>
                @else
                <a href="{{ $pages->previousPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 text-gray-600 hover:bg-gray-100 transition">
                    <i data-lucide="chevron-left" style="width: 13px; height: 13px;"></i>
                </a>
                @endif

                {{-- Page Numbers --}}
                @foreach($pages->getUrlRange(1, $pages->lastPage()) as $pg => $url)
                @if($pg == $pages->currentPage())
                <span class="w-8 h-8 flex items-center justify-center rounded text-[11px] font-black text-white" style="background: linear-gradient(135deg, #7b3fc4, #5b2a99);">{{ $pg }}</span>
                @else
                <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 text-[11px] font-bold text-gray-600 hover:bg-gray-100 transition">{{ $pg }}</a>
                @endif
                @endforeach

                {{-- Next --}}
                @if($pages->hasMorePages())
                <a href="{{ $pages->nextPageUrl() }}" class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 text-gray-600 hover:bg-gray-100 transition">
                    <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                </a>
                @else
                <span class="w-8 h-8 flex items-center justify-center rounded border border-gray-200 text-gray-300 cursor-not-allowed">
                    <i data-lucide="chevron-right" style="width: 13px; height: 13px;"></i>
                </span>
                @endif
            </div>
        </div>
        @else
        <div class="px-5 py-3 border-t border-gray-100">
            <p class="text-[11px] text-gray-400 font-semibold">Showing {{ $pages->count() }} entries</p>
        </div>
        @endif
    </div>

    {{-- Info Card --}}
    <div class="mt-6 bg-purple-50 border border-purple-200 rounded p-4 flex items-start gap-3">
        <div class="w-8 h-8 rounded flex-shrink-0 flex items-center justify-center bg-purple-100">
            <i data-lucide="info" class="w-4 h-4 text-purple-600"></i>
        </div>
        <div>
            <p class="text-[11px] font-black text-purple-700 uppercase tracking-widest mb-1">About Landing Pages</p>
            <p class="text-[11px] text-purple-600 font-semibold leading-relaxed">
                Landing pages are dedicated campaign pages for your marketing efforts. Each page gets a unique URL at
                <span class="font-mono font-black">{{ url('campaign') }}/[slug]</span>.
                Share these links on Facebook Ads, WhatsApp, or SMS campaigns.
            </p>
        </div>
    </div>

</div>

@push('scripts')
<script>
function confirmDelete(id, title) {
    Swal.fire({
        title: 'Delete Landing Page?',
        html: `<span class="text-gray-500 text-sm">Are you sure you want to delete <strong>"${title}"</strong>? This action cannot be undone.</span>`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, Delete!',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('delete-form-' + id).submit();
        }
    });
}

function copyTable() {
    const rows = document.querySelectorAll('#landingPagesTable tbody tr');
    let text = '';
    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        const rowText = Array.from(cells).map(c => c.innerText.trim()).join('\t');
        text += rowText + '\n';
    });
    navigator.clipboard.writeText(text).then(() => {
        Toast.fire({ icon: 'success', title: 'Table copied to clipboard!' });
    });
}

function exportPDF() {
    Toast.fire({ icon: 'info', title: 'Use browser Print → Save as PDF for best results.' });
    setTimeout(() => window.print(), 1000);
}
</script>
@endpush

@endsection
