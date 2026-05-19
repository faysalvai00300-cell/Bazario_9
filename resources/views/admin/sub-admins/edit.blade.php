@extends('layouts.admin')
@section('title', 'Edit Sub-Admin')
@section('content')

<div>
    <!-- Sticky Single-line Action Header -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100" style="border-radius: 4px !important;">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                        <i data-lucide="user-cog" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                    </div>
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Edit Sub-Admin: {{ $admin->name }}</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" style="border-radius: 4px !important;" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Back Button -->
                <div>
                    <a href="{{ route('admin.sub-admins.index') }}" class="w-9 h-9 bg-gray-50 text-gray-600 hover:bg-gray-600 hover:text-white flex items-center justify-center transition shadow-sm border border-gray-200 cursor-pointer" style="border-radius: 4px !important;" title="Back to Sub-Admins">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form Container -->
    <div class="mt-6">
        @if ($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-100 rounded text-red-800 text-xs font-bold space-y-1">
            @foreach ($errors->all() as $error)
                <p>• {{ $error }}</p>
            @endforeach
        </div>
        @endif

        <form action="{{ route('admin.sub-admins.update', $admin->id) }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            @method('PUT')

            <!-- Column 1: Account Credentials Card -->
            <div class="lg:col-span-1 bg-white border border-gray-200 shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700 h-fit" style="border-radius: 4px !important;">
                <div class="flex items-center gap-3 border-b border-gray-100 pb-4 mb-5 dark:border-gray-700">
                    <div class="shadow-sm flex items-center justify-center" style="width: 28px; height: 28px; background-color: #ea580c !important; border: none !important; border-radius: 4px !important;">
                        <i data-lucide="user-cog" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                    </div>
                    <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest leading-none dark:text-white">Account Details</h3>
                </div>

                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Full Name</label>
                        <div class="flex items-center w-full border border-gray-300 focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white" style="border-radius: 4px !important;">
                            <i data-lucide="user" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input type="text" name="name" value="{{ old('name', $admin->name) }}" required 
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Email Address</label>
                        <div class="flex items-center w-full border border-gray-300 focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white" style="border-radius: 4px !important;">
                            <i data-lucide="mail" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input type="email" name="email" value="{{ old('email', $admin->email) }}" required 
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Phone Number</label>
                        <div class="flex items-center w-full border border-gray-300 focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white" style="border-radius: 4px !important;">
                            <i data-lucide="phone" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input type="text" name="phone" value="{{ old('phone', $admin->phone) }}" 
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <!-- Password divider -->
                    <div class="pt-2 pb-1">
                        <hr class="border-gray-100 dark:border-gray-700">
                    </div>

                    <!-- Password -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">New Password</label>
                        <div x-data="{ show: false }" class="flex items-center w-full border border-gray-300 focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white" style="border-radius: 4px !important;">
                            <i data-lucide="key-round" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input :type="show ? 'text' : 'password'" name="password" placeholder="Leave blank to keep current"
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                            <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center p-1 bg-transparent border-none cursor-pointer">
                                <i x-show="!show" data-lucide="eye" style="width: 16px; height: 16px;"></i>
                                <i x-show="show" data-lucide="eye-off" style="width: 16px; height: 16px;" x-cloak></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Confirm Password</label>
                        <div x-data="{ show: false }" class="flex items-center w-full border border-gray-300 focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white" style="border-radius: 4px !important;">
                            <i data-lucide="key-round" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Confirm new password"
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                            <button type="button" @click="show = !show" class="text-gray-400 hover:text-gray-600 focus:outline-none flex items-center justify-center p-1 bg-transparent border-none cursor-pointer">
                                <i x-show="!show" data-lucide="eye" style="width: 16px; height: 16px;"></i>
                                <i x-show="show" data-lucide="eye-off" style="width: 16px; height: 16px;" x-cloak></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Column 2: Permissions Configuration Card -->
            <div class="lg:col-span-2 bg-white border border-gray-200 shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700" style="border-radius: 4px !important;">
                <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5 dark:border-gray-700">
                    <div class="flex items-center gap-3">
                        <div class="shadow-sm flex items-center justify-center" style="width: 28px; height: 28px; background-color: #4338ca !important; border: none !important; border-radius: 4px !important;">
                            <i data-lucide="shield-check" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                        </div>
                        <div>
                            <h3 class="text-xs font-black text-gray-900 uppercase tracking-widest leading-none dark:text-white">Page Access Permissions</h3>
                            <p class="text-[9px] text-gray-400 font-bold uppercase tracking-wider mt-1">Select the sections this sub-admin is authorized to manage</p>
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 16px;">
                    @foreach($modules as $key => $name)
                    <label class="hover:bg-orange-50/10 hover:border-orange-300" style="display: flex; align-items: center; gap: 12px; padding: 12px; background-color: rgba(249, 250, 251, 0.5); border: 1px solid #e5e7eb; border-radius: 4px; cursor: pointer; transition: all 0.2s; user-select: none;">
                        <input type="checkbox" name="permissions[]" value="{{ $key }}"
                            style="width: 18px; height: 18px; min-width: 18px; min-height: 18px; flex-shrink: 0; cursor: pointer; accent-color: #FF6A00;"
                            {{ $admin->hasPermission($key) ? 'checked' : '' }}>
                        <span style="font-size: 11px; font-weight: 700; color: #111827; text-transform: uppercase; letter-spacing: 0.05em;">{{ $name }}</span>
                    </label>
                    @endforeach
                </div>

                <!-- Submit Button inside permissions panel footer -->
                <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-[#FF6A00] hover:bg-orange-600 text-white font-black py-3 text-xs uppercase tracking-wider transition shadow-sm cursor-pointer border-none" style="border-radius: 4px !important;">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Save Sub-Admin Changes</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection
