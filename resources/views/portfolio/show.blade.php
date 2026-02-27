@extends('layouts.app')
@section('title', $portfolio->title)

@section('content')

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-2 text-xs text-gray-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gray-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('portfolio.index') }}" class="hover:text-gray-700">Portofolio</a>
            <span>/</span>
            <span class="text-gray-700">{{ $portfolio->title }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <div class="lg:col-span-2">
                @if($portfolio->image)
                <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->title }}" class="w-full object-cover">
                @endif
            </div>
            <div>
                @if($portfolio->category)
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ $portfolio->category->name }}</p>
                @endif
                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $portfolio->title }}</h1>

                @if($portfolio->description)
                <p class="text-gray-600 text-sm leading-relaxed mb-6">{{ $portfolio->description }}</p>
                @endif

                <div class="space-y-3 text-sm border-t border-gray-100 pt-6">
                    @if($portfolio->client_name)
                    <div class="flex items-center gap-3">
                        <span class="text-gray-400 w-20">Klien</span>
                        <span class="font-medium text-gray-800">{{ $portfolio->client_name }}</span>
                    </div>
                    @endif
                    @if($portfolio->year)
                    <div class="flex items-center gap-3">
                        <span class="text-gray-400 w-20">Tahun</span>
                        <span class="font-medium text-gray-800">{{ $portfolio->year }}</span>
                    </div>
                    @endif
                </div>

                <div class="mt-8">
                    <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode('Halo, saya tertarik dengan project seperti ' . $portfolio->title) }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-green-600 text-white px-5 py-2.5 text-sm font-medium hover:bg-green-700 transition-colors">
                        <i class="fab fa-whatsapp"></i> Pesan Project Serupa
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection