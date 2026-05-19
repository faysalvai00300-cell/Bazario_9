@extends('layouts.admin')
@section('title', 'Customer Details - ' . $customer->name)
@section('content')

    <div class="mb-8">
        {{-- ===== STICKY TOP ACTION BAR ===== --}}
        <div style="position:sticky;top:64px;z-index:50;background:#f5f6f8;padding-top:12px;padding-bottom:12px;margin-top:-12px;margin-bottom:16px;">
            <div class="bg-white border border-gray-200 shadow-sm px-5 py-3" style="border-radius: 4px !important;">
                <div class="flex flex-wrap items-center justify-between gap-4">

                    {{-- Left: Back + Customer Info --}}
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.customers.index') }}"
                           class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100" style="border-radius: 4px !important;">
                            <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        </a>

                        <div class="flex items-center gap-4">
                            <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                                <i data-lucide="user" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-[14px] font-black text-gray-900 uppercase tracking-tight">Customer: {{ $customer->name }}</span>
                                    <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded tracking-widest border bg-green-100 text-green-600 border-green-200">
                                        Verified
                                    </span>
                                </div>
                                <span class="text-[10px] text-gray-400 font-bold">Joined {{ $customer->created_at->format('d M, Y') }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Right: Actions --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <button onclick="location.reload()" class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100" style="border-radius: 4px !important;" title="Reload Page">
                            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                        </button>
                        <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST" onsubmit="return confirm('⚠️ Are you sure you want to delete this customer? This action cannot be undone.')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background-color: #e11d48 !important; color: #ffffff !important; display: inline-flex !important; align-items: center !important; gap: 6px !important; border: none !important; cursor: pointer !important; padding: 6px 16px !important; font-size: 12px !important; font-weight: 700 !important; border-radius: 4px !important;" class="hover:bg-rose-700 transition shadow-sm">
                                <i data-lucide="trash-2" style="width: 14px !important; height: 14px !important; color: #ffffff !important;"></i> Delete Customer
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Customer Info Card -->
            <div class="lg:col-span-1 space-y-6 min-w-0">
                <div class="bg-white border border-gray-200 shadow-sm p-6 dark:bg-gray-800 dark:border-gray-700" style="border-radius: 4px !important;">
                    <div class="flex flex-col items-center text-center mb-6">
                        <div class="w-24 h-24 rounded-full bg-orange-50 text-orange-600 flex items-center justify-center mb-4 ring-8 ring-orange-50/50 border-2 border-orange-200 shadow-sm flex-shrink-0 aspect-square mx-auto">
                            <i data-lucide="user" class="w-10 h-10"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">{{ $customer->name }}</h3>
                        <p class="text-sm text-gray-500">{{ $customer->email }}</p>
                        <span class="mt-3 px-3 py-1 bg-green-100 text-green-600 text-[10px] font-black uppercase rounded tracking-wider dark:bg-green-900/20 dark:text-green-400">
                            Verified Member
                        </span>
                    </div>

                    <div class="space-y-4 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <div class="flex items-center justify-between text-sm gap-2">
                            <span class="text-gray-500">Phone:</span>
                            <span class="font-bold text-gray-900 dark:text-white break-all text-right">{{ $customer->phone ?? 'N/A' }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm gap-2">
                            <span class="text-gray-500">Joined:</span>
                            <span class="font-bold text-gray-900 dark:text-white text-right">{{ $customer->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm gap-2">
                            <span class="text-gray-500">Total Orders:</span>
                            <span class="font-bold text-orange-600 text-right">{{ $customer->orders->count() }}</span>
                        </div>
                        <div class="flex items-center justify-between text-sm gap-2">
                            <span class="text-gray-500">Total Spent:</span>
                            <span class="font-bold text-green-600 text-right">৳{{ number_format($customer->orders->where('status', 'delivered')->sum('total')) }}</span>
                        </div>

                        <!-- Account Status Alert -->
                        <div class="bg-orange-50 p-4 border border-orange-200 dark:bg-orange-900/10 dark:border-orange-900/20" style="border-radius: 4px !important;">
                            <h4 class="text-[9px] font-black text-orange-800 uppercase tracking-widest mb-1.5 dark:text-orange-400">Account Status</h4>
                            <p class="text-xs text-orange-700 leading-relaxed dark:text-orange-300/80">
                                @if(isset($customer->is_guest) && $customer->is_guest)
                                    This is a <span class="font-bold uppercase text-[9px]">Guest Customer</span>. They have not
                                    registered an account yet but have placed orders.
                                @else
                                    This is a <span class="font-bold uppercase text-[9px]">Registered Member</span>.
                                    The customer has <span class="font-bold text-red-600">{{ $customer->orders->where('status', 'cancelled')->count() }}</span>
                                    cancelled orders.
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Messaging Section (Moved to Left Column) -->
                @if(!(isset($customer->is_guest) && $customer->is_guest))
                <!-- Send Message Accordion -->
                <div x-data="{ showMessageForm: true }" class="bg-white border border-gray-200 shadow-sm overflow-hidden dark:bg-gray-800 dark:border-gray-700 min-w-0 flex flex-col h-fit transition-all duration-300" style="border-radius: 4px !important;">
                    <!-- Toggle Button -->
                    <button type="button" @click="showMessageForm = !showMessageForm" class="w-full p-4 flex items-center justify-between hover:bg-orange-50/50 transition-colors cursor-pointer group text-left border-b border-transparent outline-none" :class="showMessageForm ? 'border-gray-100 bg-orange-50/30' : ''">
                        <div class="flex items-center gap-3">
                            <div class="shadow-sm flex items-center justify-center group-hover:scale-110 group-hover:bg-orange-500 transition-all duration-300" style="width: 28px; height: 28px; background-color: #ea580c !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="message-square-plus" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest dark:text-white transition-colors group-hover:text-orange-600">Send New Message</h4>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5 group-hover:text-orange-500 transition-colors">Click to compose</p>
                            </div>
                        </div>
                        <div class="w-7 h-7 rounded-full bg-gray-50 flex items-center justify-center border border-gray-200 group-hover:border-orange-200 group-hover:bg-orange-50 transition-colors">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400 transition-transform duration-300 group-hover:text-orange-500" :class="showMessageForm ? 'rotate-180 text-orange-600' : ''"></i>
                        </div>
                    </button>

                    <!-- Expandable Form -->
                    <div x-show="showMessageForm" 
                         x-transition:enter="transition ease-out duration-300" 
                         x-transition:enter-start="opacity-0 -translate-y-4" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-200" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 -translate-y-4" 
                         x-cloak 
                         class="p-4 bg-gray-50/30">
                        <form action="{{ route('admin.customers.message', $customer->id) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <textarea name="message" rows="2" required
                                    style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;"
                                    class="w-full px-3 py-2 bg-white text-xs focus:outline-none focus:ring-2 focus:ring-orange-400/20 focus:border-orange-500 transition-all shadow-sm dark:bg-gray-900 dark:border-gray-700 dark:text-white"
                                    placeholder="Write your message to the customer..."></textarea>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                <label for="has_gift" style="display: flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; gap: 6px !important; white-space: nowrap !important; margin: 0 !important; width: 100% !important; border-radius: 4px !important;" class="sm:col-span-1 bg-white text-orange-700 px-4 py-2 border border-orange-200 text-[10px] font-black uppercase tracking-widest cursor-pointer hover:bg-orange-50 transition shadow-sm">
                                    <input type="checkbox" name="has_gift" id="has_gift" value="1" class="w-3.5 h-3.5 text-orange-500 border-orange-300 rounded focus:ring-orange-500 cursor-pointer" style="margin: 0 !important;">
                                    <i data-lucide="gift" class="w-3.5 h-3.5"></i>
                                    <span>Send with Gift</span>
                                </label>
                                <button type="submit" style="width: 100% !important; margin: 0 !important; display: block !important; border-radius: 4px !important;"
                                    class="sm:col-span-2 py-2 bg-gray-900 text-white font-black text-[10px] uppercase tracking-widest hover:bg-[#FF6A00] transition-all duration-300 shadow-md shadow-gray-200 hover:shadow-orange-200">
                                    Send Message
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Message History Accordion -->
                <div x-data="{ showHistory: false }" class="bg-white border border-gray-200 shadow-sm overflow-hidden dark:bg-gray-800 dark:border-gray-700 min-w-0 flex flex-col h-fit transition-all duration-300" style="border-radius: 4px !important;">
                    <!-- Toggle Button -->
                    <button type="button" @click="showHistory = !showHistory" class="w-full p-4 flex items-center justify-between hover:bg-orange-50/50 transition-colors cursor-pointer group text-left border-b border-transparent outline-none" :class="showHistory ? 'border-gray-100 bg-orange-50/30' : ''">
                        <div class="flex items-center gap-3">
                            <div class="shadow-sm flex items-center justify-center group-hover:scale-110 group-hover:bg-orange-500 transition-all duration-300" style="width: 28px; height: 28px; background-color: #ea580c !important; border: none !important; border-radius: 4px !important;">
                                <i data-lucide="history" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-black text-gray-900 uppercase tracking-widest dark:text-white transition-colors group-hover:text-orange-600">Communication History <span class="text-gray-400">({{ $customer->messages->count() }})</span></h4>
                                <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest mt-0.5 group-hover:text-orange-500 transition-colors">Click to view past messages</p>
                            </div>
                        </div>
                        <div class="w-7 h-7 rounded-full bg-gray-50 flex items-center justify-center border border-gray-200 group-hover:border-orange-200 group-hover:bg-orange-50 transition-colors">
                            <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-gray-400 transition-transform duration-300 group-hover:text-orange-500" :class="showHistory ? 'rotate-180 text-orange-600' : ''"></i>
                        </div>
                    </button>

                    <!-- Expandable History -->
                    <div x-show="showHistory" 
                         x-transition:enter="transition ease-out duration-300" 
                         x-transition:enter-start="opacity-0 -translate-y-4" 
                         x-transition:enter-end="opacity-100 translate-y-0" 
                         x-transition:leave="transition ease-in duration-200" 
                         x-transition:leave-start="opacity-100 translate-y-0" 
                         x-transition:leave-end="opacity-0 -translate-y-4" 
                         x-cloak 
                         class="p-4 sm:p-5 bg-gray-50/30">
                        <div class="space-y-4 max-h-[450px] overflow-y-auto pr-2 custom-scrollbar">
                            @forelse($customer->messages as $msg)
                            <div class="p-4 sm:p-5 bg-gray-50 border border-gray-200 dark:bg-gray-900 dark:border-gray-700 relative group transition-all hover:border-orange-200" style="border-radius: 4px !important;">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                    <span class="text-[10px] font-black text-orange-500 uppercase tracking-widest flex items-center gap-1.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-orange-500"></span>
                                        {{ $msg->is_admin ? 'Sent by Admin' : 'From Customer' }}
                                        @if($msg->has_gift)
                                            <i data-lucide="gift" class="w-3 h-3 ml-1"></i>
                                        @endif
                                    </span>
                                    <div class="flex items-center justify-between sm:justify-end gap-3 w-full sm:w-auto">
                                        <span class="text-[9px] text-gray-400 font-bold tracking-tight">{{ $msg->created_at->format('d M, Y • h:i A') }}</span>
                                        <form action="{{ route('admin.customers.message.destroy', $msg->id) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors opacity-0 group-hover:opacity-100 focus:opacity-100" title="Delete Message">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <p class="text-xs sm:text-[13px] text-gray-700 dark:text-gray-300 leading-relaxed font-medium">{{ $msg->message }}</p>
                            </div>
                            @empty
                            <div class="py-10 text-center text-gray-400">
                                <i data-lucide="message-square" class="w-10 h-10 mx-auto mb-3 opacity-20"></i>
                                <p class="text-[10px] font-bold uppercase tracking-widest">No message history yet</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>


            <!-- Orders History -->
            <div class="lg:col-span-2 min-w-0">
                <div class="bg-white border border-gray-200 shadow-sm overflow-hidden dark:bg-gray-800 dark:border-gray-700" style="border-radius: 4px !important;">
                    <div class="px-5 py-3 border-b border-gray-100 bg-white">
                        <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">
                            Order History <span class="text-gray-400">({{ $customer->orders->count() }})</span>
                        </span>
                    </div>

                    <div class="overflow-x-auto custom-scrollbar">
                        <table class="w-full text-left border-collapse min-w-[650px]">
                            <thead class="bg-gray-200">
                                <tr class="border-b border-gray-300">
                                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Order ID</th>
                                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Date</th>
                                    <th class="px-4 py-4 text-left text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Status</th>
                                    <th style="text-align: right !important;" class="px-4 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Amount</th>
                                    <th style="text-align: right !important; padding-right: 1.5rem !important;" class="px-4 py-4 text-[10px] font-black text-gray-900 uppercase tracking-widest border-b border-gray-100">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white">
                                @forelse($customer->orders as $order)
                                    <tr class="hover:bg-indigo-50/50 even:bg-gray-50 border-b-2 border-gray-200 transition-colors group">
                                        <td class="px-4 py-6">
                                            <div class="flex flex-col">
                                                <span class="text-[13px] font-black text-indigo-600 group-hover:underline cursor-pointer">#{{ $order->order_number }}</span>
                                                <span class="text-[10px] text-gray-400 font-bold uppercase tracking-tighter">{{ $order->payment_method ?? 'COD' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-6">
                                            <div class="flex flex-col gap-0.5">
                                                <div class="flex items-center text-gray-900">
                                                    <span class="text-[12px] font-black tracking-tighter">{{ $order->created_at->format('d M, Y') }}</span>
                                                </div>
                                                <div class="flex items-center text-gray-400">
                                                    <span class="text-[10px] font-bold">{{ $order->created_at->format('h:i A') }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-6">
                                            <span class="px-2.5 py-1 rounded text-[10px] font-black uppercase tracking-wider
                                                {{ $order->status === 'pending' ? 'bg-orange-100 text-orange-600 border border-orange-200' : '' }}
                                                {{ $order->status === 'confirmed' ? 'bg-cyan-100 text-cyan-600 border border-cyan-200' : '' }}
                                                {{ $order->status === 'delivered' ? 'bg-green-100 text-green-600 border border-green-200' : '' }}
                                                {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-600 border border-red-200' : '' }}
                                                {{ !in_array($order->status, ['pending', 'confirmed', 'delivered', 'cancelled']) ? 'bg-blue-100 text-blue-600 border border-blue-200' : '' }}">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-6 text-right">
                                            <span class="text-[13px] font-black text-gray-900 whitespace-nowrap">৳{{ number_format($order->total) }}</span>
                                        </td>
                                        <td class="px-4 py-6 pr-6">
                                            <div class="flex items-center justify-end">
                                                <a href="{{ route('admin.orders.show', $order) }}" class="w-8 h-8 text-white flex items-center justify-center transition shadow-sm cursor-pointer" style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="View Order">
                                                    <i data-lucide="eye" class="w-4 h-4" style="color: #ffffff !important;"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                            <div class="flex flex-col items-center">
                                                <i data-lucide="shopping-bag" class="w-10 h-10 text-gray-200 mb-2"></i>
                                                <p class="text-xs font-bold uppercase tracking-widest">No orders found for this customer.</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>


    </div>
@endsection