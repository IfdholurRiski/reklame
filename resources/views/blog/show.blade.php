@extends('layouts.app')
@section('title', $blog->title)

@section('content')

<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center gap-2 text-xs text-gray-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gray-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('blog.index') }}" class="hover:text-gray-700">Blog</a>
            <span>/</span>
            <span class="text-gray-700">{{ Str::limit($blog->title, 40) }}</span>
        </div>

        @if($blog->category)
        <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ $blog->category->name }}</p>
        @endif
        <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-4">{{ $blog->title }}</h1>
        <p class="text-sm text-gray-400 mb-8">{{ $blog->published_at?->format('d F Y') }}</p>

        @if($blog->thumbnail)
        <div class="aspect-video overflow-hidden mb-8">
            <img src="{{ Storage::url($blog->thumbnail) }}" alt="{{ $blog->title }}" class="w-full h-full object-cover">
        </div>
        @endif

        <div class="prose prose-gray max-w-none text-gray-700 leading-relaxed">
            {!! $blog->content !!}
        </div>

        {{-- Related --}}
        @if($related->count() > 0)
        <div class="mt-16 pt-10 border-t border-gray-100">
            <h3 class="font-bold text-gray-900 mb-6">Artikel Lainnya</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach($related as $item)
                <a href="{{ route('blog.show', $item->slug) }}" class="group">
                    <div class="aspect-video bg-gray-100 overflow-hidden mb-3">
                        @if($item->thumbnail)
                        <img src="{{ Storage::url($item->thumbnail) }}" alt="{{ $item->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @endif
                    </div>
                    <h4 class="text-sm font-semibold text-gray-900 group-hover:text-gray-600 transition-colors leading-snug">{{ $item->title }}</h4>
                </a>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</section>

@endsection