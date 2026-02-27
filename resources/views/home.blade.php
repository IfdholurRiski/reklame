@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- HERO SECTION --}}
<section class="min-h-screen bg-gray-900 flex items-center relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-20 left-10 w-72 h-72 bg-white rounded-full blur-3xl"></div>
        <div class="absolute bottom-20 right-10 w-96 h-96 bg-white rounded-full blur-3xl"></div>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 relative z-10">
        <div class="max-w-3xl">
            <p class="text-gray-400 text-sm tracking-widest uppercase mb-4">Printing · Branding · Reklame</p>
            <h1 class="text-5xl md:text-6xl font-bold text-white leading-tight mb-6">
                Wujudkan Identitas<br>
                <span class="text-gray-300">Brand Anda</span>
            </h1>
            <p class="text-gray-400 text-lg leading-relaxed mb-10 max-w-xl">
                Aremania Reklame hadir sebagai mitra profesional untuk kebutuhan printing, branding, dan reklame bisnis Anda. Kualitas terbaik untuk korporat, UMKM, pemerintahan, hingga event organizer.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="{{ route('products.index') }}" class="bg-white text-gray-900 px-8 py-3 font-medium text-sm hover:bg-gray-100 transition-colors">
                    Lihat Produk
                </a>
                <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode('Halo Aremania Reklame, saya ingin berkonsultasi') }}"
                   target="_blank"
                   class="border border-gray-600 text-gray-300 px-8 py-3 font-medium text-sm hover:border-gray-400 hover:text-white transition-colors inline-flex items-center gap-2">
                    <i class="fab fa-whatsapp text-green-400"></i> Konsultasi Gratis
                </a>
            </div>
        </div>
    </div>
</section>

{{-- LAYANAN SECTION --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="text-xs text-gray-400 uppercase tracking-widest mb-2">Apa yang kami tawarkan</p>
            <h2 class="text-3xl font-bold text-gray-900">Layanan Kami</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $service)
            <div class="border border-gray-100 p-6 hover:border-gray-300 hover:shadow-sm transition-all duration-200">
                <div class="w-10 h-10 bg-gray-900 rounded flex items-center justify-center mb-4">
                    <i class="{{ $service->icon ?? 'fas fa-star' }} text-white text-sm"></i>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">{{ $service->title }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $service->description }}</p>
            </div>
            @empty
            <div class="col-span-3 py-10 text-center text-gray-400">Layanan akan segera tersedia.</div>
            @endforelse
        </div>
        <div class="mt-8">
            <a href="{{ route('services') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium inline-flex items-center gap-1">
                Lihat semua layanan <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
    </div>
</section>

{{-- PORTOFOLIO SECTION --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-widest mb-2">Hasil Kerja Kami</p>
                <h2 class="text-3xl font-bold text-gray-900">Portofolio</h2>
            </div>
            <a href="{{ route('portfolio.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium hidden md:flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($portfolios as $portfolio)
            <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="group relative overflow-hidden bg-gray-200 aspect-square block">
                @if($portfolio->image)
                <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->title }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                    <i class="fas fa-image text-gray-300 text-3xl"></i>
                </div>
                @endif
                <div class="absolute inset-0 bg-gray-900 bg-opacity-0 group-hover:bg-opacity-60 transition-all duration-300 flex items-end p-4">
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-white font-medium text-sm">{{ $portfolio->title }}</p>
                        @if($portfolio->client_name)
                        <p class="text-gray-300 text-xs mt-0.5">{{ $portfolio->client_name }}</p>
                        @endif
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-3 py-10 text-center text-gray-400">Portofolio akan segera tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- CTA SECTION --}}
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Memulai Project Anda?</h2>
        <p class="text-gray-400 mb-8 max-w-xl mx-auto">Konsultasikan kebutuhan printing dan branding Anda bersama tim kami. Gratis konsultasi, tanpa komitmen.</p>
        <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode('Halo Aremania Reklame, saya ingin konsultasi project') }}"
           target="_blank"
           class="inline-flex items-center gap-2 bg-green-600 text-white px-8 py-3 font-medium text-sm hover:bg-green-700 transition-colors">
            <i class="fab fa-whatsapp text-lg"></i> Chat WhatsApp Sekarang
        </a>
    </div>
</section>

{{-- BLOG SECTION --}}
@if($blogs->count() > 0)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-widest mb-2">Tips & Insight</p>
                <h2 class="text-3xl font-bold text-gray-900">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="text-sm text-gray-600 hover:text-gray-900 font-medium hidden md:flex items-center gap-1">
                Lihat semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($blogs as $blog)
            <a href="{{ route('blog.show', $blog->slug) }}" class="group">
                <div class="aspect-video bg-gray-100 overflow-hidden mb-4">
                    @if($blog->thumbnail)
                    <img src="{{ Storage::url($blog->thumbnail) }}" alt="{{ $blog->title }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i class="fas fa-newspaper text-gray-300 text-2xl"></i>
                    </div>
                    @endif
                </div>
                <p class="text-xs text-gray-400 mb-1">{{ $blog->published_at?->format('d M Y') }}</p>
                <h3 class="font-semibold text-gray-900 group-hover:text-gray-600 transition-colors leading-snug">{{ $blog->title }}</h3>
                @if($blog->excerpt)
                <p class="text-gray-500 text-sm mt-1 leading-relaxed">{{ Str::limit($blog->excerpt, 80) }}</p>
                @endif
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection