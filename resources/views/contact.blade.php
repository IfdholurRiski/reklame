@extends('layouts.app')
@section('title', 'Kontak')

@section('content')

<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Hubungi Kami</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white">Kontak</h1>
    </div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">

            {{-- Info Kontak --}}
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Ayo Berkolaborasi</h2>
                <p class="text-gray-500 mb-8 leading-relaxed">Ceritakan kebutuhan project Anda. Tim kami siap memberikan solusi terbaik untuk branding dan reklame bisnis Anda.</p>

                <div class="space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                            <i class="fab fa-whatsapp text-green-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">WhatsApp</p>
                            <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}" target="_blank"
                               class="text-sm text-gray-500 hover:text-gray-800 transition-colors">
                                +{{ \App\Models\SiteSetting::get('whatsapp_number') }}
                            </a>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-envelope text-gray-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Email</p>
                            <p class="text-sm text-gray-500">{{ \App\Models\SiteSetting::get('email') }}</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-gray-600"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Alamat</p>
                            <p class="text-sm text-gray-500">{{ \App\Models\SiteSetting::get('address') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-8">
                    <a href="https://wa.me/{{ \App\Models\SiteSetting::get('whatsapp_number') }}?text={{ urlencode('Halo Aremania Reklame, saya ingin berkonsultasi') }}"
                       target="_blank"
                       class="inline-flex items-center gap-2 bg-green-600 text-white px-6 py-3 text-sm font-medium hover:bg-green-700 transition-colors">
                        <i class="fab fa-whatsapp text-lg"></i> Chat Langsung di WhatsApp
                    </a>
                </div>
            </div>

            {{-- Form --}}
            <div>
                @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 text-sm mb-4 flex items-center gap-2">
                    <i class="fas fa-check-circle text-green-500"></i> {{ session('success') }}
                </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone') }}"
                                class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Subjek</label>
                            <input type="text" name="subject" value="{{ old('subject') }}"
                                class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pesan <span class="text-red-500">*</span></label>
                            <textarea name="message" rows="5"
                                class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>{{ old('message') }}</textarea>
                        </div>
                    </div>
                    <button type="submit" class="bg-gray-900 text-white px-6 py-2.5 text-sm font-medium hover:bg-gray-700 transition-colors w-full">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection