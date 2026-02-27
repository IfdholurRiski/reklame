@extends('layouts.app')
@section('title', 'Layanan')

@section('content')

<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Yang Kami Kerjakan</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white">Layanan Kami</h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($services as $service)
            <div class="border border-gray-100 p-8 hover:border-gray-300 hover:shadow-sm transition-all duration-200">
                @if($service->image)
                <div class="aspect-video mb-5 overflow-hidden bg-gray-50">
                    <img src="{{ Storage::url($service->image) }}" alt="{{ $service->title }}" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-12 h-12 bg-gray-900 rounded flex items-center justify-center mb-5">
                    <i class="{{ $service->icon ?? 'fas fa-star' }} text-white"></i>
                </div>
                @endif
                <h3 class="text-lg font-bold text-gray-900 mb-3">{{ $service->title }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $service->description }}</p>
            </div>
            @empty
            <div class="col-span-3 py-20 text-center text-gray-400">Layanan akan segera tersedia.</div>
            @endforelse
        </div>

        {{-- CTA --}}
        <div class="mt-16 bg-gray-50 border border-gray-100 p-10 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-3">Tidak menemukan yang Anda cari?</h3>
            <p class="text-gray-500 mb-6">Hubungi kami untuk konsultasi kebutuhan custom Anda.</p>
            <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}"
               target="_blank"
               class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 text-sm font-medium hover:bg-green-700 transition-colors">
                <i class="fab fa-whatsapp"></i> Konsultasi via WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection