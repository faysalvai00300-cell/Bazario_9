@extends('layouts.app')

@section('title', $landingPage->meta_title ?? $landingPage->title)
@section('meta_description', $landingPage->meta_description ?? '')

@section('content')
<div class="landing-page-wrapper" style="background-color: {{ $landingPage->bg_color ?? '#f9fafb' }}; min-height: 100vh; padding-bottom: 50px;">
    
    {{-- Hero Section --}}
    <div class="hero-section text-center py-10 px-4" style="background-color: {{ $landingPage->accent_color ?? '#FF6A00' }}; color: white;">
        @if($landingPage->badge_text)
            <span class="inline-block bg-white text-gray-900 font-bold px-3 py-1 rounded-full text-xs mb-4 shadow-sm uppercase tracking-wide">
                {{ $landingPage->badge_text }}
            </span>
        @endif
        
        <h1 class="text-3xl md:text-5xl font-extrabold mb-4">{{ $landingPage->title }}</h1>
        
        @if($landingPage->content)
            <p class="text-lg md:text-xl opacity-90 max-w-3xl mx-auto">{{ $landingPage->content }}</p>
        @endif
    </div>

    {{-- Product Section --}}
    <div class="container mx-auto px-4 mt-8">
        <div class="bg-white rounded-xl shadow-lg p-6 md:p-10 max-w-5xl mx-auto flex flex-col md:flex-row gap-8 items-center">
            
            {{-- Product Image --}}
            <div class="w-full md:w-1/2">
                @if($landingPage->product_image)
                    <img src="{{ asset('storage/' . $landingPage->product_image) }}" alt="{{ $landingPage->product_name }}" class="w-full h-auto rounded-lg shadow-md object-cover">
                @else
                    <div class="w-full aspect-square bg-gray-100 rounded-lg flex items-center justify-center text-gray-400">
                        <i data-lucide="image" class="w-16 h-16"></i>
                    </div>
                @endif
                
                @if($landingPage->gallery_images)
                    @php
                        $gallery = json_decode($landingPage->gallery_images, true) ?? [];
                    @endphp
                    @if(count($gallery) > 0)
                        <div class="flex gap-2 mt-4 overflow-x-auto pb-2">
                            @foreach($gallery as $img)
                                <img src="{{ asset('storage/' . $img) }}" class="w-20 h-20 object-cover rounded cursor-pointer border hover:border-orange-500">
                            @endforeach
                        </div>
                    @endif
                @endif
            </div>

            {{-- Product Details --}}
            <div class="w-full md:w-1/2 space-y-6">
                <h2 class="text-2xl md:text-4xl font-bold text-gray-800">{{ $landingPage->product_name }}</h2>
                
                <div class="flex items-end gap-3 border-b pb-4">
                    <span class="text-4xl font-black text-orange-600">৳{{ number_format($landingPage->product_price) }}</span>
                    @if($landingPage->old_price)
                        <span class="text-xl text-gray-400 line-through mb-1">৳{{ number_format($landingPage->old_price) }}</span>
                        <span class="bg-red-100 text-red-600 text-xs font-bold px-2 py-1 rounded-full mb-2">Save ৳{{ number_format($landingPage->old_price - $landingPage->product_price) }}</span>
                    @endif
                </div>

                @if($landingPage->product_description)
                    <div class="prose max-w-none text-gray-600 leading-relaxed">
                        {!! nl2br(e($landingPage->product_description)) !!}
                    </div>
                @endif
                
                @if($landingPage->video_url)
                    <div class="mt-4">
                        <a href="{{ $landingPage->video_url }}" target="_blank" class="text-blue-600 flex items-center gap-2 hover:underline">
                            <i data-lucide="play-circle" class="w-5 h-5"></i> Watch Video Review
                        </a>
                    </div>
                @endif

                {{-- Order Button --}}
                <div class="pt-6">
                    <a href="{{ route('checkout.index', ['landing_page' => $landingPage->slug]) }}" 
                       class="w-full block text-center py-4 rounded-xl text-white text-xl font-black uppercase tracking-wider transition-all hover:-translate-y-1 hover:shadow-xl"
                       style="background-color: {{ $landingPage->accent_color ?? '#FF6A00' }}; box-shadow: 0 10px 25px -5px {{ $landingPage->accent_color ?? '#FF6A00' }}80;">
                        {{ $landingPage->cta_text ?? 'Order Now' }}
                    </a>
                    
                    <p class="text-center text-xs text-gray-400 mt-4 font-semibold uppercase tracking-widest flex items-center justify-center gap-1">
                        <i data-lucide="shield-check" class="w-4 h-4 text-green-500"></i> 100% Secure Checkout
                    </p>
                </div>
                
            </div>
        </div>
    </div>
    
</div>
@endsection
