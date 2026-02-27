@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')

{{-- HERO --}}
<section class="bg-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Tentang Kami</p>
        <h1 class="text-4xl md:text-5xl font-bold text-white max-w-2xl">Mitra Branding & Reklame Terpercaya</h1>
    </div>
</section>

{{-- ABOUT CONTENT --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div>
                <p class="text-xs text-gray-400 uppercase tracking-widest mb-3">Siapa Kami</p>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Aremania Reklame</h2>
                <div class="space-y-4 text-gray-600 leading-relaxed">
                    <p>Aremania Reklame adalah perusahaan jasa yang bergerak di bidang printing, branding, dan reklame yang berpusat di Malang, Jawa Timur.</p>
                    <p>Kami melayani berbagai kebutuhan visual branding untuk perusahaan korporat, bisnis UMKM lokal, instansi pemerintah, event organizer, hingga sektor politik dengan standar kualitas profesional.</p>
                    <p>Dengan pengalaman dan tim yang berdedikasi, kami hadir untuk memastikan identitas brand Anda tampil kuat, konsisten, dan berkesan.</p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="bg-gray-50 p-6 border border-gray-100">
                    <p class="text-4xl font-bold text-gray-900 mb-1">100+</p>
                    <p class="text-sm text-gray-500">Project Selesai</p>
                </div>
                <div class="bg-gray-900 p-6">
                    <p class="text-4xl font-bold text-white mb-1">50+</p>
                    <p class="text-sm text-gray-400">Klien Puas</p>
                </div>
                <div class="bg-gray-900 p-6">
                    <p class="text-4xl font-bold text-white mb-1">5+</p>
                    <p class="text-sm text-gray-400">Tahun Pengalaman</p>
                </div>
                <div class="bg-gray-50 p-6 border border-gray-100">
                    <p class="text-4xl font-bold text-gray-900 mb-1">3</p>
                    <p class="text-sm text-gray-500">Bidang Layanan</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- VISI MISI --}}
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-white border border-gray-100 p-8">
                <div class="w-10 h-10 bg-gray-900 rounded flex items-center justify-center mb-4">
                    <i class="fas fa-eye text-white text-sm"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-4">Visi</h3>
                <p class="text-gray-600 leading-relaxed">Menjadi mitra branding dan reklame terdepan di Jawa Timur yang dipercaya oleh berbagai kalangan bisnis dan instansi dalam mewujudkan identitas visual yang kuat dan profesional.</p>
            </div>
            <div class="bg-gray-900 p-8">
                <div class="w-10 h-10 bg-white rounded flex items-center justify-center mb-4">
                    <i class="fas fa-bullseye text-gray-900 text-sm"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-4">Misi</h3>
                <ul class="text-gray-400 space-y-2 text-sm leading-relaxed">
                    <li class="flex items-start gap-2"><i class="fas fa-check text-gray-500 mt-0.5 flex-shrink-0"></i> Memberikan solusi printing dan branding berkualitas tinggi</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check text-gray-500 mt-0.5 flex-shrink-0"></i> Mengutamakan kepuasan dan kepercayaan klien</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check text-gray-500 mt-0.5 flex-shrink-0"></i> Berinovasi dalam desain dan teknologi reklame</li>
                    <li class="flex items-start gap-2"><i class="fas fa-check text-gray-500 mt-0.5 flex-shrink-0"></i> Membangun kemitraan jangka panjang yang saling menguntungkan</li>
                </ul>
            </div>
        </div>
    </div>
</section>

{{-- TIM --}}
@if($team->count() > 0)
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-12">
            <p class="text-xs text-gray-400 uppercase tracking-widest mb-2">Orang-orang di balik layar</p>
            <h2 class="text-3xl font-bold text-gray-900">Tim Kami</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($team as $member)
            <div class="text-center">
                <div class="w-24 h-24 mx-auto mb-4 overflow-hidden rounded-full bg-gray-100">
                    @if($member->photo)
                    <img src="{{ Storage::url($member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center"><i class="fas fa-user text-gray-300 text-2xl"></i></div>
                    @endif
                </div>
                <h3 class="font-semibold text-gray-900">{{ $member->name }}</h3>
                <p class="text-sm text-gray-500 mt-0.5">{{ $member->position }}</p>
                @if($member->bio)
                <p class="text-xs text-gray-400 mt-2 leading-relaxed">{{ $member->bio }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection