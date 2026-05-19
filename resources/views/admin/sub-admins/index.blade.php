@extends('layouts.admin')
@section('title', 'Manage Sub-Admins')
@section('content')

<div>
    <!-- Sticky Single-line Action Header (Same as All Orders & Sales Report) -->
    <div class="no-print" style="position: sticky; top: 64px; z-index: 50; background-color: #f5f6f8; padding-top: 12px; padding-bottom: 12px; margin-top: -12px; margin-bottom: 12px;">
        <div class="bg-white p-4 rounded shadow-sm border border-gray-100" style="border-radius: 4px !important;">
            <div class="flex flex-wrap items-center justify-between gap-6">
                <!-- Title & Reload -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                        <i data-lucide="users" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                    </div>
                    <h2 class="text-[15px] font-black text-gray-900 uppercase tracking-wider">Manage Sub-Admins</h2>
                    
                    <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100 cursor-pointer" style="border-radius: 4px !important;" title="Reload Page">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <!-- Add Button & Search Stats -->
                <div class="flex items-center gap-3">
                    <span class="text-[10px] font-extrabold uppercase tracking-widest px-3 py-2 bg-gray-50 border border-gray-200 rounded text-gray-500" style="border-radius: 4px !important;">
                        Total: {{ $admins->count() }} Sub-Admins
                    </span>
                    <a href="{{ route('admin.sub-admins.create') }}" class="admin-primary-btn px-4 py-2 text-xs font-black uppercase tracking-wider transition shadow-sm flex items-center gap-2 decoration-none cursor-pointer" style="border-radius: 4px !important;">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i> Add New Admin
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main List Container -->
    <div class="mt-6 px-1">
        <!-- Display Session Success/Error alerts -->
        @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-100 rounded text-emerald-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="check-circle-2" class="w-4 h-4"></i>
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-100 rounded text-red-800 text-xs font-bold flex items-center gap-2">
            <i data-lucide="alert-triangle" class="w-4 h-4"></i>
            {{ session('error') }}
        </div>
        @endif

        <!-- Card Container containing table -->
        <div class="bg-white rounded border border-gray-200 shadow-sm overflow-hidden dark:bg-gray-800 dark:border-gray-700">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-100 text-gray-400 dark:bg-gray-900/50 dark:border-gray-700">
                            <th class="p-4 text-[10px] font-black uppercase tracking-wider text-gray-500">Admin User</th>
                            <th class="p-4 text-[10px] font-black uppercase tracking-wider text-gray-500">Contact</th>
                            <th class="p-4 text-[10px] font-black uppercase tracking-wider text-gray-500">Allowed Page Access / Permissions</th>
                            <th class="p-4 text-[10px] font-black uppercase tracking-wider text-gray-500 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse($admins as $admin)
                        <tr class="hover:bg-gray-50/50 transition duration-150 dark:hover:bg-gray-900/10">
                            <!-- User Details -->
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-full overflow-hidden border border-gray-200 shadow-sm shrink-0">
                                        <img src="{{ $admin->profile_image_url }}" class="w-full h-full object-cover">
                                    </div>
                                    <div>
                                        <h4 class="text-xs font-black text-gray-900 uppercase tracking-wide leading-none dark:text-white">{{ $admin->name }}</h4>
                                        <span class="text-[9px] font-black text-orange-500 bg-orange-50 px-2 py-0.5 rounded uppercase tracking-wider mt-1.5 inline-block">Sub-Admin</span>
                                    </div>
                                </div>
                            </td>

                            <!-- Email / Phone -->
                            <td class="p-4">
                                <div class="space-y-1">
                                    <div class="flex items-center gap-1.5 text-xs text-gray-600 dark:text-gray-400">
                                        <i data-lucide="mail" class="w-3.5 h-3.5 text-gray-400"></i>
                                        <span>{{ $admin->email }}</span>
                                    </div>
                                    @if($admin->phone)
                                    <div class="flex items-center gap-1.5 text-xs text-gray-600 dark:text-gray-400">
                                        <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400"></i>
                                        <span>{{ $admin->phone }}</span>
                                    </div>
                                    @endif
                                </div>
                            </td>

                            <!-- Permissions badges -->
                            <td class="p-4">
                                <div class="flex flex-wrap gap-1.5 max-w-xl">
                                    @if(empty($admin->permissions))
                                        <span class="text-[9px] font-bold uppercase tracking-wider text-gray-400 bg-gray-50 border border-gray-100 px-2 py-1 rounded">No Pages Allowed</span>
                                    @else
                                        @foreach($admin->permissions as $perm)
                                            <span class="text-[9px] font-black uppercase tracking-wider text-indigo-600 bg-indigo-50 border border-indigo-100/50 px-2 py-1 rounded">
                                                {{ App\Http\Controllers\Admin\SubAdminController::$modules[$perm] ?? $perm }}
                                            </span>
                                        @endforeach
                                    @endif
                                </div>
                            </td>

                            <!-- Actions -->
                            <td class="p-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Edit -->
                                    <a href="{{ route('admin.sub-admins.edit', $admin->id) }}" class="w-8 h-8 text-white flex items-center justify-center transition shadow-sm cursor-pointer" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Edit Admin">
                                        <i data-lucide="edit-3" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                    </a>

                                    <!-- Delete -->
                                    <form action="{{ route('admin.sub-admins.destroy', $admin->id) }}" method="POST" class="inline" id="delete-form-{{ $admin->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="button" onclick="confirmDelete({{ $admin->id }})" class="w-8 h-8 text-white flex items-center justify-center transition shadow-sm cursor-pointer" style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;" title="Delete Admin">
                                            <i data-lucide="trash-2" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-12 text-center">
                                <div class="w-16 h-16 bg-gray-50 dark:bg-gray-900 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <i data-lucide="users-2" class="w-8 h-8 text-gray-300 dark:text-gray-600"></i>
                                </div>
                                <h3 class="text-xs font-black text-gray-400 uppercase tracking-widest">No Sub-Admins Found</h3>
                                <p class="text-[10px] text-gray-400 font-bold uppercase tracking-wider mt-1">Click the button in the header to create a new sub-admin.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'ARE YOU SURE?',
            text: "This sub-admin will be permanently deleted and will lose all access immediately!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ff4d4d',
            cancelButtonColor: '#9ca3af',
            confirmButtonText: 'YES, DELETE',
            cancelButtonText: 'CANCEL',
            customClass: {
                popup: 'rounded-2xl',
                confirmButton: 'rounded-lg px-4 py-2 font-bold uppercase tracking-wider text-xs',
                cancelButton: 'rounded-lg px-4 py-2 font-bold uppercase tracking-wider text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }
</script>

@endsection
