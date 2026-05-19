@extends('layouts.admin')
@section('title', 'Access Denied')
@section('content')

<div class="flex items-center justify-center" style="min-height: calc(100vh - 200px); padding-top: 40px; padding-bottom: 40px;">
    <div class="bg-white rounded-2xl border border-red-100 shadow-xl p-8 max-w-md w-full text-center dark:bg-gray-800 dark:border-red-950">
        <!-- Padlock Icon -->
        <div class="relative w-20 h-20 mx-auto mb-6 flex items-center justify-center bg-red-50 text-red-500 rounded-full dark:bg-red-950/20 dark:text-red-400">
            <i data-lucide="shield-alert" class="w-10 h-10 animate-bounce"></i>
        </div>
        
        <!-- Error Code -->
        <span class="text-[10px] font-black uppercase tracking-widest text-red-500 bg-red-50 dark:bg-red-950/40 px-3 py-1 rounded-full">Error 403</span>
        
        <!-- Title -->
        <h2 class="text-xl font-black text-gray-900 uppercase tracking-widest mt-4 leading-none dark:text-white">Access Denied</h2>
        
        <!-- Subtitle -->
        <p class="text-[11px] text-gray-400 font-bold uppercase tracking-wider mt-1.5">Restricted Area</p>
        
        <!-- Message -->
        <p class="text-xs text-gray-600 dark:text-gray-400 mt-4 leading-relaxed">
            You do not have the required permission to access the <span class="font-black text-orange-500 uppercase tracking-wider px-1.5 py-0.5 bg-orange-50 dark:bg-orange-950/20 rounded">{{ $module ?? 'Requested' }}</span> module. Please contact the Super Admin to request permission.
        </p>
        
        <!-- Button -->
        <div class="mt-8">
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center justify-center gap-2 bg-[#FF6A00] hover:bg-orange-600 text-white font-black px-6 py-3 rounded text-xs uppercase tracking-wider transition shadow-sm decoration-none border-none">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                <span>Return to Dashboard</span>
            </a>
        </div>
    </div>
</div>

@endsection
