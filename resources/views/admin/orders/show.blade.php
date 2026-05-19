@extends('layouts.admin')
@section('title', 'Order #' . $order->order_number)
@section('content')

{{-- ===== STICKY TOP ACTION BAR ===== --}}
<div x-data="{ statusOpen: false }" style="position:sticky;top:64px;z-index:50;background:#f5f6f8;padding-top:12px;padding-bottom:12px;margin-top:-12px;margin-bottom:16px;">
    <div class="bg-white border border-gray-200 shadow-sm px-5 py-4" style="border-radius: 4px !important;">
        <div class="flex flex-wrap items-center justify-between gap-4">

            {{-- Left: Back + Order Info --}}
            <div class="flex items-center gap-4">
                <a href="{{ route('admin.orders.index') }}"
                   class="w-9 h-9 bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-600 hover:text-white transition shadow-sm border border-indigo-100" style="border-radius: 4px !important;">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                </a>

                <div class="flex items-center gap-4">
                    <div class="shadow-sm" style="width: 36px; height: 36px; background-color: #FF6A00 !important; border: none !important; border-radius: 4px !important; display: flex; align-items: center; justify-content: center; shrink-0: 0;">
                        <i data-lucide="shopping-bag" style="width: 16px; height: 16px; color: #ffffff !important;"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-[14px] font-black text-gray-900 uppercase tracking-tight">Order #{{ $order->order_number }}</span>
                            <span class="text-[9px] font-black uppercase px-2 py-0.5 rounded tracking-widest border
                                {{ $order->status == 'pending'    ? 'bg-orange-100 text-orange-600 border-orange-200' : '' }}
                                {{ $order->status == 'confirmed'  ? 'bg-blue-100 text-blue-600 border-blue-200' : '' }}
                                {{ $order->status == 'processing' ? 'bg-yellow-100 text-yellow-600 border-yellow-200' : '' }}
                                {{ $order->status == 'shipped'    ? 'bg-indigo-100 text-indigo-600 border-indigo-200' : '' }}
                                {{ $order->status == 'delivered'  ? 'bg-green-100 text-green-600 border-green-200' : '' }}
                                {{ $order->status == 'cancelled'  ? 'bg-rose-100 text-rose-600 border-rose-200' : '' }}
                                {{ $order->status == 'returned'   ? 'bg-slate-100 text-slate-600 border-slate-200' : '' }}">
                                {{ $order->status }}
                            </span>
                        </div>
                        <span class="text-[10px] text-gray-400 font-bold">{{ $order->created_at->format('d M, Y · h:i A') }}</span>
                    </div>
                </div>
            </div>

            {{-- Right: Action Buttons (All Orders Style) --}}
            <div class="flex flex-wrap items-center gap-3">

                {{-- STATUS DROPDOWN BUTTON --}}
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open"
                        class="px-5 py-1.5 bg-[#4f46e5] text-white text-[12px] font-bold flex items-center gap-1.5 hover:bg-indigo-700 transition shadow-sm" style="border-radius: 4px !important;">
                        <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> Status
                    </button>
                    <div x-show="open" x-cloak @click.away="open = false"
                        class="absolute left-0 mt-2 w-48 bg-white border border-gray-100 shadow-2xl z-[3000]" style="border-radius: 4px !important;">
                        @foreach(['pending','confirmed','processing','shipped','delivered','cancelled','returned'] as $st)
                            <form action="{{ route('admin.orders.status', $order) }}" method="POST">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="{{ $st }}">
                                <button type="submit"
                                    class="w-full text-left px-4 py-2.5 text-[12px] font-bold capitalize hover:bg-indigo-50 hover:text-indigo-600 transition
                                    {{ $order->status == $st ? 'text-indigo-600 bg-indigo-50' : 'text-gray-700' }}">
                                    {{ $st }}
                                </button>
                            </form>
                        @endforeach
                    </div>
                </div>

                {{-- COURIER SEPARATOR LABEL --}}
                <span class="text-[10px] text-gray-900 font-black uppercase tracking-widest hidden lg:block ml-4">Couriers:</span>

                @if($order->courier_status !== 'sent')
                    {{-- STEADFAST --}}
                    <form action="{{ route('admin.orders.send-to-courier', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="courier_type" value="steadfast">
                        <button type="submit"
                            class="px-4 py-1.5 bg-[#22d3ee] text-white text-[12px] font-bold hover:bg-cyan-600 transition shadow-sm" style="border-radius: 4px !important;">
                            Steadfast
                        </button>
                    </form>
                    {{-- PATHAO --}}
                    <form action="{{ route('admin.orders.send-to-courier', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="courier_type" value="pathao">
                        <button type="submit"
                            class="px-4 py-1.5 bg-[#f59e0b] text-white text-[12px] font-bold hover:bg-amber-600 transition shadow-sm" style="border-radius: 4px !important;">
                            Pathao
                        </button>
                    </form>
                    {{-- REDX --}}
                    <form action="{{ route('admin.orders.send-to-courier', $order) }}" method="POST">
                        @csrf
                        <input type="hidden" name="courier_type" value="redx">
                        <button type="submit"
                            class="px-4 py-1.5 bg-[#ea580c] text-white text-[12px] font-bold hover:bg-orange-600 transition shadow-sm" style="border-radius: 4px !important;">
                            RedX
                        </button>
                    </form>
                @else
                    {{-- Already Dispatched --}}
                    <div class="flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-700 border border-green-200 text-[12px] font-bold" style="border-radius: 4px !important;">
                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                        {{ $order->courier_name }}: {{ $order->courier_tracking_id }}
                    </div>
                @endif

                {{-- INVOICE --}}
                <a href="{{ route('admin.orders.bulk-invoices', ['ids' => $order->id]) }}" target="_blank"
                    class="px-4 py-1.5 bg-sky-50 text-sky-600 text-[12px] font-bold flex items-center gap-1.5 hover:bg-sky-600 hover:text-white transition shadow-sm border border-sky-100" style="border-radius: 4px !important;" title="Print Invoice">
                    <i data-lucide="printer" class="w-3.5 h-3.5"></i> Invoice
                </a>
            </div>
        </div>
    </div>
</div>

{{-- ===== MAIN GRID ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- ============ LEFT COLUMN ============ --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- ORDER ITEMS --}}
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">
                    Order Items <span class="text-gray-400">({{ $order->items->count() }})</span>
                </span>
            </div>
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest w-24"></th>
                        <th class="px-3 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest">Product</th>
                        <th class="px-3 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest text-center">Qty</th>
                        <th class="px-3 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest text-right">Price</th>
                        <th class="px-3 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest text-right">Total</th>
                        <th class="px-5 py-2.5 text-[9px] font-black text-gray-400 uppercase tracking-widest w-10"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($order->items as $item)
                    <tr class="hover:bg-indigo-50/30 transition-colors group">
                        <td class="px-5 py-4" x-data="{ open: false }">
                            <img @click="open = true" src="{{ $item->product ? $item->product->getColorImageUrl($item->color) : asset('placeholder.png') }}"
                                alt="{{ $item->product_name }}"
                                class="w-20 h-20 object-cover border border-gray-200 bg-gray-50 shadow-sm cursor-pointer hover:opacity-80 transition"
                                style="border-radius: 4px !important;">
                            
                            {{-- Lightbox Modal --}}
                            <div x-show="open" x-cloak class="fixed inset-0 z-[4000] p-8 flex items-center justify-center bg-black/80 backdrop-blur-sm" @click="open = false" @keydown.escape.window="open = false">
                                <div class="relative flex items-center justify-center w-full h-full p-4">
                                    <img src="{{ $item->product ? $item->product->getColorImageUrl($item->color) : asset('placeholder.png') }}" 
                                         style="max-height: 70vh; width: auto; max-width: 90vw; object-fit: contain;" 
                                         class="rounded-xl shadow-2xl">
                                </div>
                                <button @click="open = false" class="fixed top-6 right-6 text-white bg-white/20 p-2 rounded-full hover:bg-white/40 transition z-[4010]">
                                    <i data-lucide="x" class="w-6 h-6"></i>
                                </button>
                            </div>
                        </td>
                        <td class="px-3 py-4">
                            <div class="text-[14px] font-black text-gray-900">{{ $item->product_name }}</div>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                @if($item->product && $item->product->sku)
                                    <span class="text-[12px] bg-slate-100 text-slate-600 px-2.5 py-1.5 font-bold border border-slate-200 flex items-center gap-1.5" style="border-radius: 4px !important;">
                                        <i data-lucide="tag" class="w-4 h-4 text-slate-400"></i> {{ $item->product->sku }}
                                    </span>
                                @endif
                                @if($item->size)
                                    <span class="text-[12px] bg-amber-50 text-amber-700 px-2.5 py-1.5 font-bold border border-amber-200 flex items-center gap-1.5" style="border-radius: 4px !important;">
                                        <i data-lucide="ruler" class="w-4 h-4 text-amber-500"></i> Size: {{ $item->size }}
                                    </span>
                                @endif
                                @if($item->color)
                                    <span x-data="{ colorOpen: false }" class="inline-flex items-center gap-2 text-[12px] bg-blue-50 text-blue-700 px-2.5 py-1.5 font-bold border border-blue-200 cursor-pointer hover:bg-blue-100 transition" style="border-radius: 4px !important;" @click="colorOpen = true">
                                        @if(str_starts_with($item->color, '#'))
                                            <span style="background:{{ $item->color }}" class="w-4 h-4 rounded-full border border-gray-300 shadow-sm"></span>
                                        @else
                                            <i data-lucide="palette" class="w-4 h-4 text-blue-500"></i>
                                        @endif
                                        {{ $item->color }}

                                        {{-- Color Modal --}}
                                        <div x-show="colorOpen" x-cloak class="fixed inset-0 z-[5000] flex items-center justify-center bg-black/80 backdrop-blur-sm" @click.stop="colorOpen = false" @keydown.escape.window="colorOpen = false">
                                            <div class="bg-white p-6 rounded-xl shadow-2xl flex flex-col items-center justify-center min-w-[250px] transform scale-100 transition-transform" @click.stop>
                                                @if(str_starts_with($item->color, '#'))
                                                    <div style="background:{{ $item->color }}" class="w-32 h-32 rounded-full shadow-inner mb-4 border-4 border-white ring-4 ring-gray-100"></div>
                                                @else
                                                    <div class="w-32 h-32 rounded-full bg-blue-50 text-blue-500 flex items-center justify-center mb-4 border-4 border-white ring-4 ring-blue-100 shadow-inner">
                                                        <i data-lucide="palette" class="w-16 h-16"></i>
                                                    </div>
                                                @endif
                                                <div class="text-xl font-black text-gray-900 uppercase tracking-widest">{{ $item->color }}</div>
                                                <div class="text-xs text-gray-400 font-bold mt-1 uppercase">Selected Color</div>
                                                
                                                <button @click="colorOpen = false" class="mt-6 px-6 py-2 bg-gray-100 text-gray-700 rounded-full font-bold text-sm hover:bg-gray-200 transition">
                                                    Close
                                                </button>
                                            </div>
                                        </div>
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-4 text-center">
                            <form action="{{ route('admin.order-items.update', $item) }}" method="POST" class="flex items-center justify-center gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1"
                                    class="w-14 h-7 text-[11px] font-bold border border-gray-200 px-2 focus:outline-none focus:ring-2 focus:ring-indigo-400/20 text-center"
                                    style="border-radius: 4px !important;">
                                <button type="submit"
                                    class="w-7 h-7 text-white flex items-center justify-center transition shadow-sm cursor-pointer"
                                    style="background-color: #3b82f6 !important; border: none !important; border-radius: 4px !important;" title="Save">
                                    <i data-lucide="check" class="w-3 h-3" style="color: #ffffff !important;"></i>
                                </button>
                            </form>
                        </td>
                        <td class="px-3 py-4 text-right">
                            <span class="text-[12px] font-bold text-gray-500">৳{{ number_format($item->price) }}</span>
                        </td>
                        <td class="px-3 py-4 text-right">
                            <span class="text-[13px] font-black text-gray-900">৳{{ number_format($item->total) }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <form action="{{ route('admin.order-items.remove', $item) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                    class="w-7 h-7 text-white flex items-center justify-center transition shadow-sm cursor-pointer"
                                    style="background-color: #ef4444 !important; border: none !important; border-radius: 4px !important;">
                                    <i data-lucide="trash-2" class="w-3.5 h-3.5" style="color: #ffffff !important;"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PAYMENT SUMMARY --}}
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Payment Summary</span>
            </div>
            <div class="p-5">
                <div class="space-y-2.5 text-[12px]">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 font-bold">Subtotal</span>
                        <span class="font-black text-gray-900">৳{{ number_format($order->subtotal) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-500 font-bold">Shipping Fee</span>
                        <span class="font-black text-gray-900">৳{{ number_format($order->shipping) }}</span>
                    </div>
                    @if($order->discount > 0)
                    <div class="flex justify-between items-center">
                        <span class="text-green-600 font-bold">Discount {{ $order->promo_code ? "({$order->promo_code})" : '' }}</span>
                        <span class="font-black text-green-600">-৳{{ number_format($order->discount) }}</span>
                    </div>
                    @endif
                    <div class="flex justify-between items-center pt-3 border-t border-gray-100 mt-1">
                        <span class="text-[14px] font-black text-gray-900 uppercase tracking-tight">Total</span>
                        <span class="text-[22px] font-black text-[#FF6A00]">৳{{ number_format($order->total) }}</span>
                    </div>
                </div>
            </div>

            {{-- Payment Method Row --}}
            <div class="mx-5 mb-5 border border-gray-100 bg-gray-50 flex flex-wrap items-center justify-between gap-4 px-5 py-4" style="border-radius: 4px !important;">
                <div>
                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Payment Method</div>
                    <div class="text-[12px] font-black text-gray-900 uppercase flex items-center gap-2">
                        @if($order->payment_method === 'cod')
                            <i data-lucide="banknote" class="w-4 h-4 text-green-500"></i> Cash on Delivery
                        @elseif($order->payment_method === 'bkash')
                            <i data-lucide="smartphone" class="w-4 h-4 text-pink-500"></i> bKash
                        @else
                            <i data-lucide="smartphone" class="w-4 h-4 text-red-500"></i> Nagad
                        @endif
                    </div>
                    @if($order->transaction_id)
                        <div class="text-[10px] mt-1.5 text-gray-500 font-bold">TrxID: <span class="text-orange-600 font-black select-all tracking-wider">{{ $order->transaction_id }}</span></div>
                    @endif
                    @if($order->payment_phone)
                        <div class="text-[10px] mt-0.5 text-gray-500 font-bold">Paid from: <span class="text-gray-900 font-black">{{ $order->payment_phone }}</span></div>
                    @endif
                </div>
                <div class="text-right">
                    <div class="text-[9px] font-black text-gray-400 uppercase tracking-widest mb-1.5">Payment Status</div>
                    <span class="px-3 py-1 text-[9px] font-black uppercase tracking-widest border {{ $order->payment_status === 'paid' ? 'bg-green-100 text-green-700 border-green-200' : 'bg-rose-100 text-rose-600 border-rose-200' }}"
                        style="border-radius: 4px !important; display: inline-block !important;">
                        {{ $order->payment_status }}
                    </span>
                    <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST" class="mt-2">
                        @csrf @method('PATCH')
                        <button type="submit" name="payment_status" value="{{ $order->payment_status === 'paid' ? 'pending' : 'paid' }}"
                            class="text-[10px] font-black text-indigo-600 hover:underline uppercase tracking-wider">
                            Mark as {{ $order->payment_status === 'paid' ? 'Pending' : 'Paid' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ============ RIGHT COLUMN ============ --}}
    <div class="flex flex-col gap-5 h-full">

        {{-- CUSTOMER DETAILS --}}
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Customer Details</span>
            </div>
            <div class="p-5">
                {{-- Avatar + Name --}}
                <div class="flex items-center gap-3 mb-4 pb-4 border-b border-gray-100">
                    <div class="w-10 h-10 font-black flex items-center justify-center text-[15px] uppercase flex-shrink-0 shadow-sm"
                         style="background-color: #FF6A00 !important; color: #ffffff !important; border: none !important; border-radius: 4px !important;">
                        {{ substr($order->name, 0, 1) }}
                    </div>
                    <div>
                        <div class="text-[13px] font-black text-gray-900">{{ $order->name }}</div>
                        <div class="text-[10px] text-gray-400 font-bold">
                            {{ $order->user ? 'Since ' . $order->user->created_at->format('M Y') : 'Guest Customer' }}
                        </div>
                    </div>
                </div>
                {{-- Info Rows --}}
                <div class="space-y-3">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0"></i>
                        <span class="text-[11px] text-gray-700 font-bold truncate">{{ $order->email }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0"></i>
                        <span class="text-[11px] text-gray-700 font-bold">{{ $order->phone }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-indigo-500 flex-shrink-0"></i>
                        <span class="text-[11px] font-black text-indigo-600">{{ $order->thana }}, {{ $order->city }}</span>
                    </div>
                    @if($order->ip_address)
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="globe" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0"></i>
                        <span class="text-[10px] font-mono font-bold text-gray-600 bg-gray-100 px-2 py-0.5 border border-gray-200" style="border-radius: 4px !important;">{{ $order->ip_address }}</span>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- SHIPPING ADDRESS --}}
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden flex-1 flex flex-col" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white flex items-center justify-between">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Shipping Address</span>
                <button onclick="copyShippingAddress(this)"
                    class="flex items-center gap-1 text-[9px] font-black text-indigo-600 bg-indigo-50 px-2 py-1 border border-indigo-100 hover:bg-indigo-600 hover:text-white transition uppercase tracking-wider"
                    style="border-radius: 4px !important;">
                    <i data-lucide="copy" class="w-3 h-3"></i> Copy
                </button>
            </div>
            <div id="shipping-address-content" class="p-5 space-y-1.5 flex-1">
                <div class="text-[14px] font-black text-gray-900">{{ $order->name }}</div>
                <div class="text-[12px] text-gray-600 font-bold leading-relaxed">{{ $order->address }}</div>
                <div class="text-[12px] text-gray-600 font-bold"><span class="text-gray-400">থানা:</span> {{ $order->thana }}</div>
                <div class="text-[12px] text-gray-600 font-bold"><span class="text-gray-400">জেলা:</span> {{ $order->city }}</div>
                <div class="text-[12px] text-gray-600 font-bold"><span class="text-gray-400">বিভাগ:</span> {{ $order->state }}</div>
                @if($order->postal_code)
                <div class="text-[12px] text-gray-600 font-bold"><span class="text-gray-400">Postal:</span> {{ $order->postal_code }}</div>
                @endif
                <div class="text-[12px] text-gray-600 font-bold pt-1.5"><span class="text-gray-400">Phone:</span> <span class="font-black text-gray-900">{{ $order->phone }}</span></div>
            </div>
        </div>

        {{-- ORDER NOTE --}}
        @if($order->notes)
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">অর্ডার নোট</span>
            </div>
            <div class="p-5">
                <div class="text-[11px] text-amber-700 bg-amber-50 border border-amber-100 px-4 py-3 font-bold italic leading-relaxed" style="border-radius: 4px !important;">
                    {{ $order->notes }}
                </div>
            </div>
        </div>
        @endif

        {{-- ADMIN NOTE --}}
        @if($order->admin_note)
        <div class="bg-white border border-gray-200 shadow-sm overflow-hidden" style="border-radius: 4px !important;">
            <div class="px-5 py-3 border-b border-gray-100 bg-white">
                <span class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Admin Note</span>
            </div>
            <div class="p-5">
                <div class="text-[11px] text-indigo-700 bg-indigo-50 border border-indigo-100 px-4 py-3 font-bold leading-relaxed" style="border-radius: 4px !important;">
                    {{ $order->admin_note }}
                </div>
            </div>
        </div>
        @endif

    </div>{{-- end right column --}}
</div>{{-- end grid --}}

<script>
function copyShippingAddress(btn) {
    const text = document.getElementById('shipping-address-content').innerText;
    navigator.clipboard.writeText(text).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i data-lucide="check" class="w-3 h-3 inline mr-1"></i> Copied!';
        if (window.lucide) lucide.createIcons();
        setTimeout(() => { btn.innerHTML = orig; if (window.lucide) lucide.createIcons(); }, 2000);
    });
}
</script>

@endsection