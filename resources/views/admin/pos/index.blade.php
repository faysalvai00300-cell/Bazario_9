@extends('layouts.admin')
@section('title', 'Point of Sale')
@section('content')
<style>
#pos-app { display:flex; flex-direction:column; margin: 20px -1rem -1rem; overflow:hidden; background:#f5f6f8; border-top-left-radius: 6px; border-top-right-radius: 6px; box-shadow: 0 -1px 20px rgba(0,0,0,0.03), 0 4px 6px -2px rgba(0,0,0,0.03); border: 1px solid #e2e8f0; border-bottom: none; }
#pos-topbar { display:flex; align-items:center; justify-content:space-between; padding:12px 20px; background:#fff; border-bottom:1px solid #e2e8f0; flex-shrink:0; border-top-left-radius: 6px; border-top-right-radius: 6px; }
#pos-body { display:flex; flex:1; overflow:hidden; }
#pos-catalog { flex:1; display:flex; flex-direction:column; overflow:hidden; }
#pos-search-bar { display:flex; align-items:center; gap:12px; padding:0 16px; height:57px; box-sizing:border-box; background:#fff; border-bottom:1px solid #e2e8f0; flex-shrink:0; }
#pos-search-bar input, #pos-search-bar select { outline:none; transition: all 0.15s ease; }
#pos-search-bar input:focus, #pos-search-bar select:focus { border-color:#7b3fc4 !important; background-color:#f1f5f9 !important; box-shadow: 0 0 0 3px rgba(123,63,196,0.15) !important; }
#pos-grid-wrap { flex:1; overflow-y:auto; padding:16px; }
#pos-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(155px,1fr)); gap:14px; }
.pos-card { background:#fff; border:1px solid #cbd5e1; border-radius:6px; overflow:hidden; cursor:pointer; transition:all 0.18s; position:relative; display:flex; flex-direction:column; }
.pos-card:hover { border-color:#7b3fc4; box-shadow:0 6px 20px rgba(123,63,196,0.12); transform:translateY(-3px); }
.pos-card.added { border-color:#10b981; }
.pos-card .card-img { position:relative; }
.pos-card .card-img img { width:100%; aspect-ratio:1; object-fit:cover; display:block; }
.pos-card .badge-stock { position:absolute; top:7px; left:7px; font-size:9px; font-weight:800; padding:2px 7px; border-radius:20px; }
.pos-card .badge-added { position:absolute; top:7px; right:7px; width:22px; height:22px; background:#10b981; border-radius:50%; display:flex; align-items:center; justify-content:center; }
.pos-card .card-body { padding:9px 11px 11px; flex:1; }
.pos-card .card-name { font-size:11.5px; font-weight:700; color:#1f2937; line-height:1.3; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
.pos-card .card-sku { font-size:9px; color:#cbd5e1; margin:2px 0 5px; font-weight:600; }
.pos-card .card-price { font-size:14px; font-weight:900; color:#7b3fc4; }
.pos-card .card-old { font-size:10px; color:#cbd5e1; text-decoration:line-through; }
.pos-card .add-overlay { position:absolute; inset:0; background:rgba(123,63,196,0.92); display:flex; align-items:center; justify-content:center; opacity:0; transition:0.2s; border-radius:5px; }
.pos-card:hover .add-overlay { opacity:1; }
.pos-card .add-overlay span { color:#fff; font-size:11px; font-weight:900; letter-spacing:.08em; text-transform:uppercase; }
/* Cart Panel */
#pos-cart-panel { width:370px; flex-shrink:0; display:flex; flex-direction:column; background:#fff; border-left:1px solid #94a3b8; overflow:hidden; }
#cart-header { display:flex; align-items:center; justify-content:space-between; padding:0 16px; height:57px; box-sizing:border-box; border-bottom:1px solid #94a3b8; flex-shrink:0; }
#cart-customer { padding:10px 14px; border-bottom:1px solid #cbd5e1; flex-shrink:0; display:flex; flex-direction:column; gap:7px; }
#cart-customer input { width:100%; border:1.5px solid #94a3b8; border-radius:4px; padding:8px 11px; font-size:12px; outline:none; box-sizing:border-box; transition:all 0.15s ease; }
#cart-customer input:focus { border-color:#7b3fc4; box-shadow: 0 0 0 3px rgba(123,63,196,0.1); }
#cart-items { flex:1; overflow-y:auto; }
.cart-row { display:flex; align-items:center; gap:8px; padding:9px 14px; border-bottom:1px solid #f8f8f8; }
.qty-wrap { display:flex; align-items:center; background:#f9fafb; border:1px solid #cbd5e1; border-radius:4px; padding:2px; gap:1px; }
.qty-btn { width:25px; height:25px; border:1px solid #cbd5e1; border-radius:3px; background:#fff; font-size:15px; font-weight:900; cursor:pointer; display:flex; align-items:center; justify-content:center; color:#374151; transition:.1s; }
.qty-btn:hover { background:#7b3fc4; color:#fff; border-color:#7b3fc4; }
#cart-summary { padding:14px 16px; border-top:1px solid #cbd5e1; background:#fafafa; flex-shrink:0; }
.sum-row { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:3px 0; }
.sum-row input { width:68px; text-align:right; border:none; border-bottom:1.5px solid #cbd5e1; background:transparent; font-size:13px; font-weight:700; outline:none; }
.grand-row { display:flex; justify-content:space-between; align-items:center; border-top:1px solid #cbd5e1; padding-top:10px; margin-top:8px; }
.pay-methods { display:flex; gap:7px; margin:12px 0; }
.pay-btn { flex:1; padding:8px 0; border:1.5px solid #cbd5e1; border-radius:4px; font-size:11px; font-weight:800; text-transform:uppercase; background:#fff; cursor:pointer; color:#6b7280; transition:all 0.15s ease; }
.pay-btn.active { background:linear-gradient(135deg,#7b3fc4,#4f46e5); border-color:transparent; color:#fff; box-shadow:0 4px 12px rgba(79,70,229,0.25); }
.complete-btn { width:100%; padding:13px; background:linear-gradient(135deg,#7b3fc4,#4f46e5); color:#fff; font-weight:900; font-size:14px; text-transform:uppercase; letter-spacing:.08em; border:none; border-radius:4px; cursor:pointer; transition:.2s; box-shadow:0 4px 12px rgba(79,70,229,0.25); }
.complete-btn:hover:not(:disabled) { box-shadow:0 6px 20px rgba(79,70,229,0.4); transform:translateY(-1px); }
.complete-btn:disabled { opacity:.45; cursor:not-allowed; }
/* Modal */
.modal-bg { position:fixed; inset:0; background:rgba(0,0,0,.55); backdrop-filter:blur(5px); z-index:9999; display:flex; align-items:center; justify-content:center; }
.modal-card { background:#fff; border-radius:6px; border:1px solid #cbd5e1; padding:32px 28px; max-width:340px; width:90%; text-align:center; box-shadow:0 20px 60px rgba(0,0,0,.2); }
</style>

<div id="pos-app" x-data="pos()" style="height:0;">

    {{-- Top Bar --}}
    <div id="pos-topbar">
        <div style="display:flex;align-items:center;gap:10px;">
            <div style="width:38px;height:38px;background:linear-gradient(135deg,#7b3fc4,#4f46e5);border-radius:11px;display:flex;align-items:center;justify-content:center;box-shadow:0 4px 12px rgba(79,70,229,.3)">
                <svg style="width:18px;height:18px;" fill="none" stroke="#fff" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
            <div>
                <div style="font-weight:900;font-size:14px;color:#111;">Point of Sale</div>
                <div style="font-size:10px;color:#9ca3af;font-weight:600;">Bazario POS Terminal</div>
            </div>
        </div>
        <div style="display:flex;align-items:center;gap:6px;background:#f0fdf4;border:1px solid #bbf7d0;border-radius:20px;padding:5px 12px;">
            <div style="width:7px;height:7px;background:#22c55e;border-radius:50%;"></div>
            <span style="font-size:11px;font-weight:700;color:#16a34a;">Live Session</span>
        </div>
    </div>

    <div id="pos-body">

        {{-- ---- LEFT: Products ---- --}}
        <div id="pos-catalog">
            <div id="pos-search-bar">
                <!-- Search Input with Icon on Right (Compact w-280px) -->
                <div style="position:relative; width: 280px; flex-shrink: 0;">
                    <input type="text" x-model="search" @input.debounce.300ms="load()" placeholder="Search by name or SKU..." 
                           style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important; padding: 7.5px 36px 7.5px 12px !important; font-size: 13px !important; outline: none !important; width: 100% !important; background-color: #f1f5f9 !important; transition: all 0.15s ease;"
                           class="focus:border-[#7b3fc4]">
                    <i data-lucide="search" style="position: absolute !important; right: 10px !important; top: 50% !important; transform: translateY(-50%) !important; width: 15px !important; height: 15px !important; color: #9ca3af !important; pointer-events: none !important; border: none !important; background: transparent !important; margin: 0 !important; padding: 0 !important; display: block !important; box-shadow: none !important;"></i>
                </div>
                <!-- Category Select with Chevron Down (Compact w-180px) -->
                <div style="position:relative; width: 180px; flex-shrink: 0;">
                    <select x-model="catId" @change="load()" 
                            style="border: 1px solid rgba(0,0,0,0.15) !important; border-radius: 4px !important; padding: 7.5px 28px 7.5px 12px !important; font-size: 13px !important; outline: none !important; background-color: #f1f5f9 !important; width: 100% !important; -webkit-appearance: none !important; -moz-appearance: none !important; appearance: none !important; cursor: pointer !important; transition: all 0.15s ease;"
                            class="focus:border-[#7b3fc4]">
                        <option value="" style="background-color: #ffffff; color: #374151;">All Categories</option>
                        @foreach($categories as $c)
                            <option value="{{ $c->id }}" style="background-color: #ffffff; color: #374151;">{{ $c->name }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" style="position: absolute !important; right: 10px !important; top: 50% !important; transform: translateY(-50%) !important; width: 15px !important; height: 15px !important; color: #9ca3af !important; pointer-events: none !important; border: none !important; background: transparent !important; margin: 0 !important; padding: 0 !important; display: block !important; box-shadow: none !important;"></i>
                </div>
                <!-- Total Items Count Badge -->
                <div style="display:flex;align-items:center;background:#f5f3ff;border:1px solid rgba(0,0,0,0.15);border-radius:4px;padding:7.5px 12px;font-size:12px;font-weight:700;color:#7b3fc4;white-space:nowrap;">
                    <span x-text="products.length"></span>&nbsp;items
                </div>
            </div>

            <div id="pos-grid-wrap">
                <div id="pos-grid">
                    <template x-for="p in products" :key="p.id">
                        <div class="pos-card" :class="inCart(p.id)?'added':''" @click="add(p)">
                            <div class="card-img">
                                <img :src="p.thumbnail_url||'/placeholder.png'" :alt="p.name">
                                <span class="badge-stock"
                                    :style="p.stock>10?'background:#dcfce7;color:#16a34a':p.stock>0?'background:#fff7ed;color:#ea580c':'background:#fee2e2;color:#dc2626'"
                                    x-text="'Stk:'+p.stock"></span>
                                <div class="badge-added" x-show="inCart(p.id)">
                                    <svg style="width:11px;height:11px;" fill="none" stroke="#fff" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3.5" d="M5 13l4 4L19 7"/></svg>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="card-name" x-text="p.name"></div>
                                <div class="card-sku" x-text="'SKU: '+p.sku"></div>
                                <div style="display:flex;align-items:center;justify-content:space-between;">
                                    <div class="card-price" x-text="'৳'+p.effective_price.toLocaleString()"></div>
                                    <template x-if="p.sale_price>0&&p.sale_price<p.price">
                                        <div class="card-old" x-text="'৳'+p.price.toLocaleString()"></div>
                                    </template>
                                </div>
                            </div>
                            <div class="add-overlay"><span>＋ Add</span></div>
                        </div>
                    </template>
                    <template x-if="products.length===0">
                        <div style="grid-column:1/-1;text-align:center;padding:60px 0;color:#d1d5db;">
                            <svg style="width:44px;height:44px;margin:0 auto 10px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p style="font-weight:700;font-size:12px;text-transform:uppercase;letter-spacing:.1em;">No Products Found</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        {{-- ---- RIGHT: Cart ---- --}}
        <div id="pos-cart-panel">
            <div id="cart-header">
                <div style="display:flex;align-items:center;gap:8px;">
                    <svg style="width:16px;height:16px;color:#7b3fc4;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    <span style="font-weight:900;font-size:14px;color:#111;">Current Order</span>
                    <span x-show="cart.length>0" x-text="cart.length"
                        style="background:#7b3fc4;color:#fff;font-size:10px;font-weight:900;min-width:20px;height:20px;border-radius:10px;display:inline-flex;align-items:center;justify-content:center;padding:0 4px;"></span>
                </div>
                <button x-show="cart.length>0" @click="clear()" style="font-size:11px;font-weight:700;color:#ef4444;background:none;border:none;cursor:pointer;text-transform:uppercase;">✕ Clear</button>
            </div>

            <div id="cart-customer">
                <input type="text" x-model="cust.name" placeholder="Customer Name *" style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:7px;">
                    <!-- Phone Autocomplete wrapper -->
                    <div style="position:relative;">
                        <input type="text" x-model="cust.phone" @input="searchCustomers()" @focus="searchCustomers()" @click.away="showCustList = false" placeholder="Phone *" style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important; width: 100% !important; box-sizing: border-box !important;">
                        <!-- Autocomplete Suggestions List -->
                        <div x-show="showCustList && custSuggestions.length > 0" 
                             style="position:absolute; top:100%; left:0; right:0; background:#fff; border:1.5px solid #cbd5e1; border-radius:4px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1), 0 8px 10px -6px rgba(0,0,0,0.1); z-index:999999; max-height:220px; overflow-y:auto; margin-top:5px; padding:4px 0;"
                             x-cloak>
                            <template x-for="c in custSuggestions" :key="c.phone">
                                <div @click="selectCustomer(c)" 
                                     style="padding:9px 14px; cursor:pointer; border-bottom:1px solid #f1f5f9; transition: all 0.15s ease; text-align:left;"
                                     onmouseover="this.style.background='#f5f3ff'; this.style.color='#7b3fc4'"
                                     onmouseout="this.style.background='#fff'; this.style.color='inherit'">
                                    <div style="font-weight:800; font-size:12px; color:#1e293b;" x-text="c.phone"></div>
                                    <div style="font-size:11px; color:#64748b; margin-top:2px;" x-text="c.name + (c.address ? ' - ' + c.address : '')"></div>
                                </div>
                            </template>
                        </div>
                    </div>
                    <input type="text" x-model="cust.address" placeholder="Address" style="border: 1.5px solid #94a3b8 !important; border-radius: 4px !important;">
                </div>
            </div>

            <div id="cart-items">
                <template x-if="cart.length===0">
                    <div style="display:flex;flex-direction:column;align-items:center;justify-content:center;height:140px;color:#d1d5db;text-align:center;">
                        <svg style="width:40px;height:40px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        <p style="font-size:11px;font-weight:700;text-transform:uppercase;margin-top:8px;letter-spacing:.08em;">Cart is Empty</p>
                    </div>
                </template>
                <template x-for="(it,i) in cart" :key="it.id">
                    <div class="cart-row">
                        <div style="flex:1;min-width:0;">
                            <div style="font-size:12px;font-weight:700;color:#111;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" x-text="it.name"></div>
                            <div style="font-size:11px;font-weight:900;color:#ff7a1a;" x-text="'৳'+it.price.toLocaleString()"></div>
                        </div>
                        <div class="qty-wrap">
                            <button class="qty-btn" @click="qty(i,-1)">−</button>
                            <span style="font-size:12px;font-weight:900;color:#111;padding:0 7px;" x-text="it.qty"></span>
                            <button class="qty-btn" @click="qty(i,1)">+</button>
                        </div>
                        <span style="font-size:12px;font-weight:900;color:#111;min-width:54px;text-align:right;" x-text="'৳'+(it.price*it.qty).toLocaleString()"></span>
                        <button @click="remove(i)" style="background:none;border:none;cursor:pointer;color:#d1d5db;padding:2px;" title="Remove">
                            <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>

            <div id="cart-summary">
                <div class="sum-row"><span style="color:#6b7280; font-weight: 600;">Subtotal</span><span style="font-weight:700;" x-text="'৳'+sub().toLocaleString()"></span></div>
                <div class="sum-row" style="margin-top: 5px;">
                    <span style="color:#6b7280; font-weight: 600;">Shipping</span>
                    <input type="number" x-model.number="shipping" style="width: 80px !important; text-align: center !important; border: 1.5px solid #cbd5e1 !important; border-radius: 4px !important; padding: 5px 8px !important; font-size: 13px !important; font-weight: 700 !important; outline: none !important; background: #fff !important;">
                </div>
                <div class="sum-row" style="margin-top: 5px;">
                    <span style="color:#6b7280; font-weight: 600;">Discount</span>
                    <input type="number" x-model.number="discount" style="width: 80px !important; text-align: center !important; border: 1.5px solid #cbd5e1 !important; border-radius: 4px !important; padding: 5px 8px !important; font-size: 13px !important; font-weight: 700 !important; outline: none !important; color:#ef4444 !important; background: #fff !important;">
                </div>
                <div class="grand-row" style="border-top: 1px solid #cbd5e1 !important;">
                    <span style="font-weight:900;font-size:15px;">Grand Total</span>
                    <span style="font-weight:900;font-size:20px;color:#7b3fc4;" x-text="'৳'+total().toLocaleString()"></span>
                </div>
                <div class="pay-methods" style="display:flex; gap:7px; margin:12px 0;">
                    <template x-for="m in ['cash','card','mobile']" :key="m">
                        <button class="pay-btn" @click="pay=m" x-text="m"
                            :style="pay===m 
                                ? 'flex:1; padding:10px 0; border: 1.5px solid transparent !important; border-radius: 4px !important; font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; cursor: pointer !important; background: linear-gradient(135deg,#7b3fc4,#4f46e5) !important; color: #fff !important; box-shadow: 0 4px 12px rgba(79,70,229,0.25) !important;' 
                                : 'flex:1; padding:10px 0; border: 1.5px solid #cbd5e1 !important; border-radius: 4px !important; font-size: 11px !important; font-weight: 800 !important; text-transform: uppercase !important; cursor: pointer !important; background: #fff !important; color: #4b5563 !important;'"
                        ></button>
                    </template>
                </div>
                <button class="complete-btn" @click="done()" :disabled="cart.length===0||busy" style="border-radius: 4px !important;">
                    <span x-show="!busy">✓ Complete Sale</span>
                    <span x-show="busy">Processing...</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Success Modal --}}
    <div class="modal-bg" x-show="ok" x-cloak x-transition style="display:none; backdrop-filter: blur(6px); background: rgba(15, 23, 42, 0.45);">
        <div class="modal-card" style="border: 1px solid rgba(255,255,255,0.8); border-radius: 8px !important; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); max-width: 360px; width: 90%; padding: 30px 24px;">
            <!-- Icon -->
            <div style="width:56px;height:56px;background:linear-gradient(135deg,#10b981,#059669);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;box-shadow:0 10px 25px -5px rgba(16,185,129,0.4);">
                <svg style="width:26px;height:26px;" fill="none" stroke="#fff" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
            </div>
            
            <h3 style="font-size:22px;font-weight:900;color:#0f172a;margin:0 0 6px;letter-spacing:-0.02em;">Sale Complete!</h3>
            <p style="font-size:13px;color:#64748b;margin:0 0 14px;">The order has been created successfully</p>
            
            <!-- Order Number Badge -->
            <div style="margin-bottom: 24px;">
                <span style="display:inline-flex; align-items:center; background:#f5f3ff; border:1px solid #cbd5e1; border-radius:4px; padding:6px 16px; font-family:'Courier New', Courier, monospace; font-weight:800; font-size:15px; color:#7b3fc4;" x-text="lastId"></span>
            </div>
            
            <!-- Divider Line -->
            <div style="border-top: 1px solid #e2e8f0; margin-bottom: 20px;"></div>

            <!-- Primary Actions: Invoice -->
            <p style="text-align: left; font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 8px;">Invoice Actions</p>
            <div style="display:flex;gap:10px;margin: 0 0 20px;">
                <!-- Print Button -->
                <a :href="'/admin/orders-bulk-invoices?ids=' + lastDbId + '&print=1'" target="_blank" 
                   style="flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:11.5px;background:linear-gradient(135deg,#7b3fc4,#4f46e5);color:#fff;text-decoration:none;border-radius:4px;font-weight:800;font-size:12.5px;cursor:pointer;box-shadow:0 4px 12px rgba(123,63,196,0.25);transition:all 0.2s;">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4"/>
                    </svg>
                    Print
                </a>
                <!-- Download PDF Button -->
                <a :href="'/admin/orders-bulk-invoices?ids=' + lastDbId + '&download=1'" target="_blank" 
                   style="flex:1;display:flex;align-items:center;justify-content:center;gap:8px;padding:11.5px;background:#10b981;color:#fff;text-decoration:none;border-radius:4px;font-weight:800;font-size:12.5px;cursor:pointer;box-shadow:0 4px 12px rgba(16,185,129,0.2);transition:all 0.2s;">
                    <svg style="width:14px;height:14px;" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                    </svg>
                    Download PDF
                </a>
            </div>

            <!-- Secondary Actions: System -->
            <p style="text-align: left; font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 8px;">POS Actions</p>
            <div style="display:flex;gap:10px;">
                <button @click="reset()" style="flex:1;padding:11.5px;background:#fff;border:1.5px solid #cbd5e1;border-radius:4px;font-weight:800;font-size:12.5px;color:#334155;cursor:pointer;transition:all 0.15s ease;">New Sale</button>
                <button @click="ok=false" style="flex:1;padding:11.5px;background:#f1f5f9;border:1.5px solid #cbd5e1;border-radius:4px;font-weight:800;font-size:12.5px;color:#475569;cursor:pointer;transition:all 0.15s ease;">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Fix height dynamically
document.addEventListener('DOMContentLoaded', function() {
    var el = document.getElementById('pos-app');
    if (el) {
        function setH() { el.style.height = (window.innerHeight - el.getBoundingClientRect().top) + 'px'; }
        setH();
        window.addEventListener('resize', setH);
    }
});

function pos() {
    return {
        products:[], cart:[], search:'', catId:'',
        shipping:0, discount:0, pay:'cash', busy:false, ok:false, lastId:'', lastDbId:'',
        cust:{name:'',phone:'',address:''}, custSuggestions:[], showCustList:false,
        init(){ this.load(); },
        async load(){
            const r = await fetch(`{{ route('admin.pos.products') }}?search=${encodeURIComponent(this.search)}&category=${this.catId}`);
            this.products = await r.json();
        },
        inCart(id){ return this.cart.some(i=>i.id===id); },
        add(p){
            const i=this.cart.findIndex(x=>x.id===p.id);
            if(i>-1) this.cart[i].qty++;
            else this.cart.push({id:p.id,name:p.name,sku:p.sku,price:p.effective_price,qty:1});
        },
        remove(i){ this.cart.splice(i,1); },
        qty(i,d){ const q=this.cart[i].qty+d; if(q>0) this.cart[i].qty=q; else this.remove(i); },
        sub(){ return this.cart.reduce((s,i)=>s+i.price*i.qty,0); },
        total(){ return Math.max(0,this.sub()+this.shipping-this.discount); },
        clear(){ if(confirm('Clear order?')){ this.cart=[]; this.cust={name:'',phone:'',address:''}; this.shipping=0; this.discount=0; this.custSuggestions=[]; this.showCustList=false; } },
        reset(){ this.cart=[]; this.cust={name:'',phone:'',address:''}; this.shipping=0; this.discount=0; this.ok=false; this.custSuggestions=[]; this.showCustList=false; },
        async searchCustomers() {
            if (this.cust.phone.length < 3) {
                this.custSuggestions = [];
                this.showCustList = false;
                return;
            }
            try {
                const r = await fetch(`/admin/pos/customers?phone=${encodeURIComponent(this.cust.phone)}`);
                this.custSuggestions = await r.json();
                this.showCustList = true;
            } catch(e) {
                console.error(e);
            }
        },
        selectCustomer(c) {
            this.cust.name = c.name;
            this.cust.phone = c.phone;
            this.cust.address = c.address || '';
            this.custSuggestions = [];
            this.showCustList = false;
        },
        async done(){
            if(!this.cust.name||!this.cust.phone){ alert('Please enter customer name and phone.'); return; }
            if(!this.cart.length) return;
            this.busy=true;
            try{
                const r=await fetch(`{{ route('admin.pos.store') }}`,{
                    method:'POST', headers:{'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},
                    body:JSON.stringify({customer_name:this.cust.name,customer_phone:this.cust.phone,customer_address:this.cust.address,items:this.cart.map(i=>({id:i.id,quantity:i.qty})),shipping_charge:this.shipping,discount:this.discount})
                });
                const d=await r.json();
                if(d.success){ this.lastId='#'+(d.order_id||'N/A'); this.lastDbId=d.id; this.ok=true; }
                else alert('Error: '+d.message);
            }catch(e){ alert('An error occurred.'); }
            finally{ this.busy=false; }
        }
    }
}
</script>
@endpush
@endsection
