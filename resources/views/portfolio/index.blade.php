@extends('layouts.app')
@section('title', 'Portofolio')

@section('content')

<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Hasil Kerja Kami</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white">Portofolio</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('portfolio.index') }}"
               class="px-4 py-1.5 text-sm border {{ !request('category') ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('portfolio.index', ['category' => $cat->slug]) }}"
               class="px-4 py-1.5 text-sm border {{ request('category') === $cat->slug ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse($portfolios as $portfolio)
            <a href="{{ route('portfolio.show', $portfolio->slug) }}" class="group relative overflow-hidden bg-gray-100 aspect-square block">
                @if($portfolio->image)
                <img src="{{ Storage::url($portfolio->image) }}" alt="{{ $portfolio->title }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100">
                    <i class="fas fa-image text-gray-300 text-3xl"></i>
                </div>
                @endif
                <div class="absolute inset-0 bg-gray-900 bg-opacity-0 group-hover:bg-opacity-70 transition-all duration-300 flex items-end p-5">
                    <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <p class="text-white font-semibold">{{ $portfolio->title }}</p>
                        @if($portfolio->client_name)<p class="text-gray-300 text-sm mt-0.5">{{ $portfolio->client_name }}</p>@endif
                        @if($portfolio->category)<p class="text-gray-400 text-xs mt-1">{{ $portfolio->category->name }}</p>@endif
                    </div>
                </div>
            </a>
            @empty
            <div class="col-span-3 py-20 text-center text-gray-400">Portofolio belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

@endsection