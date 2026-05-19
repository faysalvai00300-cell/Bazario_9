@extends('layouts.admin')
@section('title', 'Admin Profile Settings')
@section('content')

<div>
    <!-- Sticky Single-line Action Header (Same as All Orders & Advanced Analytics) -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-5">
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Admin Profile Settings</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 rounded flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Container (Aligned beautifully below the sticky header) -->
    <div class="mx-auto max-w-2xl px-4 mt-6 pb-12">
        <div class="bg-white rounded border border-gray-200 shadow-sm p-6 sm:p-8 dark:bg-gray-800 dark:border-gray-700">
            <!-- Inner Card Header -->
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-5 mb-6">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-orange-50 text-orange-600 rounded flex items-center justify-center border border-orange-100/50 dark:bg-orange-950/20 dark:text-orange-400">
                        <i data-lucide="shield-check" class="w-5 h-5"></i>
                    </div>
                    <div>
                        <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest leading-none dark:text-white">Profile Settings</h3>
                        <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1.5">Change login email and password</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Profile Image Upload Section with Live Preview -->
                <div class="flex flex-col items-center justify-center mb-6">
                    <div class="relative group cursor-pointer" x-data="{ imageUrl: '{{ $user ? $user->profile_image_url : 'https://ui-avatars.com/api/?name=Admin&background=FF6A00&color=fff&bold=true' }}' }" style="position: relative; width: 96px; height: 96px;">
                        <!-- Current Avatar Preview -->
                        <div class="rounded-full overflow-hidden border-2 border-orange-200 shadow-md group-hover:border-[#FF6A00] transition duration-300" style="width: 96px; height: 96px;">
                            <img :src="imageUrl" class="w-full h-full object-cover" id="profile-avatar-preview">
                        </div>
                        
                        <!-- File Input Hidden Overlay -->
                        <label for="profile_image_input" class="absolute rounded-full bg-black/40 text-white flex flex-col items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300 cursor-pointer border-none" style="position: absolute; top: 0; left: 0; width: 96px; height: 96px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                            <i data-lucide="camera" class="w-5 h-5 mb-0.5"></i>
                            <span class="text-[9px] font-black uppercase tracking-wider">Change</span>
                        </label>
                        
                        <!-- Hidden Real File Input -->
                        <input type="file" name="profile_image" id="profile_image_input" class="hidden" accept="image/*"
                            @change="const file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file); }">
                    </div>
                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-3">Click circle to upload a custom avatar</p>
                </div>

                <div class="grid grid-cols-1 gap-5">
                    <!-- Name -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Full Name</label>
                        <div class="flex items-center w-full border border-gray-300 rounded focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white">
                            <i data-lucide="user" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required 
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Login Email (Username)</label>
                        <div class="flex items-center w-full border border-gray-300 rounded focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white">
                            <i data-lucide="mail" class="text-gray-400 flex-shrink-0 mr-2" style="width: 16px; height: 16px;"></i>
                            <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required 
                                class="w-full text-sm bg-transparent border-none outline-none focus:outline-none focus:ring-0 dark:text-white py-1.5"
                                style="border: none !important; outline: none !important; box-shadow: none !important; background: transparent !important; padding-left: 4px !important;">
                        </div>
                    </div>

                    <div class="pt-4 border-t border-gray-100 dark:border-gray-700">
                        <h3 class="text-[10px] font-black uppercase text-orange-500 tracking-widest mb-4 flex items-center gap-1.5">
                            <i data-lucide="lock" class="w-4 h-4"></i> Change Password
                        </h3>
                        
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">New Password</label>
                                <div x-data="{ show: false }" class="flex items-center w-full border border-gray-300 rounded focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white">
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
                            <div>
                                <label class="text-[10px] font-black uppercase text-gray-400 mb-2 block tracking-widest">Confirm Password</label>
                                <div x-data="{ show: false }" class="flex items-center w-full border border-gray-300 rounded focus-within:ring-2 focus-within:ring-orange-400 focus-within:border-transparent dark:bg-gray-900 dark:border-gray-700 transition-all px-3 py-1 bg-white">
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
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full flex items-center justify-center gap-2 bg-[#FF6A00] hover:bg-orange-600 text-white font-black py-3 rounded text-xs uppercase tracking-wider transition shadow-sm cursor-pointer border-none">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Update Profile Credentials</span>
                    </button>
                </div>
            </form>
        </div>

        @if(!$user)
        <div class="mt-6 p-4 bg-orange-50 border border-orange-100 rounded flex gap-3">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-orange-500 shrink-0"></i>
            <div>
                <p class="text-xs font-black text-orange-850 uppercase tracking-wide">No Admin User found in Database</p>
                <p class="text-[11px] text-orange-700 mt-1">You are currently logged in via environment configuration. Please ensure you have an admin user in the database to use this feature fully.</p>
            </div>
        </div>
        @endif
    </div>
</div>

@endsection
