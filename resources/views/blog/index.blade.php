@extends('layouts.app')
@section('title', 'Blog')

@section('content')

<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Tips & Insight</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white">Blog</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('blog.index') }}"
               class="px-4 py-1.5 text-sm border {{ !request('category') ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('blog.index', ['category' => $cat->slug]) }}"
               class="px-4 py-1.5 text-sm border {{ request('category') === $cat->slug ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($blogs as $blog)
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
                @if($blog->category)
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-1">{{ $blog->category->name }}</p>
                @endif
                <h2 class="font-semibold text-gray-900 group-hover:text-gray-600 transition-colors leading-snug mb-2">{{ $blog->title }}</h2>
                @if($blog->excerpt)
                <p class="text-sm text-gray-500 leading-relaxed mb-3">{{ Str::limit($blog->excerpt, 100) }}</p>
                @endif
                <p class="text-xs text-gray-400">{{ $blog->published_at?->format('d M Y') }}</p>
            </a>
            @empty
            <div class="col-span-3 py-20 text-center text-gray-400">Artikel belum tersedia.</div>
            @endforelse
        </div>

        {{-- Pagination --}}
        @if($blogs->hasPages())
        <div class="mt-10">{{ $blogs->links() }}</div>
        @endif
    </div>
</section>

@endsection