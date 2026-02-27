@extends('layouts.app')
@section('title', $product->name)

@section('content')

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <div class="flex items-center gap-2 text-xs text-gray-400 mb-8">
            <a href="{{ route('home') }}" class="hover:text-gray-700">Beranda</a>
            <span>/</span>
            <a href="{{ route('products.index') }}" class="hover:text-gray-700">Produk</a>
            <span>/</span>
            <span class="text-gray-700">{{ $product->name }}</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            {{-- Gambar --}}
            <div class="aspect-square bg-gray-50 overflow-hidden">
                @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center">
                    <i class="fas fa-image text-gray-300 text-5xl"></i>
                </div>
                @endif
            </div>

            {{-- Detail --}}
            <div>
                @if($product->category)
                <p class="text-xs text-gray-400 uppercase tracking-wider mb-2">{{ $product->category->name }}</p>
                @endif
                <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>

                @if($product->description)
                <p class="text-gray-600 leading-relaxed mb-8">{{ $product->description }}</p>
                @endif

                {{-- CTA Buttons --}}
                <div class="flex flex-col sm:flex-row gap-3 mb-10">
                    <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode(($product->whatsapp_message ?? 'Halo, saya tertarik dengan produk') . ': ' . $product->name) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center gap-2 bg-green-600 text-white px-6 py-3 text-sm font-medium hover:bg-green-700 transition-colors">
                        <i class="fab fa-whatsapp text-lg"></i> Pesan via WhatsApp
                    </a>
                    <button onclick="document.getElementById('quote-form').scrollIntoView({behavior:'smooth'})"
                            class="inline-flex items-center justify-center gap-2 border border-gray-300 text-gray-700 px-6 py-3 text-sm font-medium hover:border-gray-500 transition-colors">
                        <i class="fas fa-file-invoice"></i> Request Quote
                    </button>
                </div>

                <div class="border-t border-gray-100 pt-6 space-y-2 text-sm text-gray-500">
                    <p class="flex items-center gap-2"><i class="fas fa-check text-green-500 w-4"></i> Konsultasi desain gratis</p>
                    <p class="flex items-center gap-2"><i class="fas fa-check text-green-500 w-4"></i> Bahan berkualitas premium</p>
                    <p class="flex items-center gap-2"><i class="fas fa-check text-green-500 w-4"></i> Pengerjaan tepat waktu</p>
                </div>
            </div>
        </div>

        {{-- Form Request Quote --}}
        <div id="quote-form" class="mt-16 max-w-2xl">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Request Quote</h2>
            <p class="text-gray-500 text-sm mb-6">Isi form berikut, tim kami akan menghubungi Anda segera.</p>

            @if(session('success'))
            <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded text-sm mb-4 flex items-center gap-2">
                <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
            </div>
            @endif

            <form action="{{ route('products.quote', $product) }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                            class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                        <input type="text" name="company" value="{{ old('company') }}"
                            class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">No. WhatsApp <span class="text-red-500">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                            class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan / Spesifikasi</label>
                        <textarea name="notes" rows="3" placeholder="Contoh: ukuran, jumlah, bahan, deadline..."
                            class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('notes') }}</textarea>
                    </div>
                </div>
                <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 text-sm font-medium hover:bg-gray-700 transition-colors">
                    Kirim Request Quote
                </button>
            </form>
        </div>
    </div>
</section>

@endsection