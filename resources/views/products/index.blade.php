@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')

<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Apa yang kami produksi</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white">Katalog Produk</h1>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Filter Kategori --}}
        @if($categories->count() > 0)
        <div class="flex flex-wrap gap-2 mb-10">
            <a href="{{ route('products.index') }}"
               class="px-4 py-1.5 text-sm border {{ !request('category') ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                Semua
            </a>
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}"
               class="px-4 py-1.5 text-sm border {{ request('category') === $cat->slug ? 'bg-gray-900 text-white border-gray-900' : 'border-gray-300 text-gray-600 hover:border-gray-500' }} transition-colors">
                {{ $cat->name }}
            </a>
            @endforeach
        </div>
        @endif

        {{-- Grid Produk --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @forelse($products as $product)
            <div class="group border border-gray-100 hover:border-gray-300 hover:shadow-sm transition-all duration-200">
                <a href="{{ route('products.show', $product->slug) }}">
                    <div class="aspect-square bg-gray-50 overflow-hidden">
                        @if($product->image)
                        <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fas fa-image text-gray-300 text-3xl"></i>
                        </div>
                        @endif
                    </div>
                </a>
                <div class="p-4">
                    @if($product->category)
                    <p class="text-xs text-gray-400 mb-1">{{ $product->category->name }}</p>
                    @endif
                    <h3 class="font-semibold text-gray-900 mb-3">
                        <a href="{{ route('products.show', $product->slug) }}" class="hover:text-gray-600 transition-colors">
                            {{ $product->name }}
                        </a>
                    </h3>
                    <div class="flex gap-2">
                        <a href="{{ route('products.show', $product->slug) }}"
                           class="flex-1 text-center border border-gray-300 text-gray-700 py-2 text-xs font-medium hover:border-gray-500 transition-colors">
                            Detail
                        </a>
                        <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode(($product->whatsapp_message ?? 'Halo, saya tertarik dengan produk') . ': ' . $product->name) }}"
                           target="_blank"
                           class="flex-1 text-center bg-green-600 text-white py-2 text-xs font-medium hover:bg-green-700 transition-colors flex items-center justify-center gap-1">
                            <i class="fab fa-whatsapp"></i> WA
                        </a>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-4 py-20 text-center text-gray-400">Produk belum tersedia.</div>
            @endforelse
        </div>
    </div>
</section>

@endsection