@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Produk</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['products'] }}</p>
                </div>
                <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                    <i class="fas fa-box text-gray-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Total Portofolio</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['portfolios'] }}</p>
                </div>
                <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                    <i class="fas fa-images text-gray-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Pesan Belum Dibaca</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['contacts'] }}</p>
                </div>
                <div class="w-10 h-10 bg-blue-100 rounded flex items-center justify-center">
                    <i class="fas fa-envelope text-blue-600"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded border border-gray-200 p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Quote Baru</p>
                    <p class="text-3xl font-bold text-gray-900 mt-1">{{ $stats['quotes'] }}</p>
                </div>
                <div class="w-10 h-10 bg-yellow-100 rounded flex items-center justify-center">
                    <i class="fas fa-file-invoice text-yellow-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Latest Quotes --}}
        <div class="bg-white rounded border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800 text-sm">Request Quote Terbaru</h3>
                <a href="{{ route('admin.quotes.index') }}" class="text-xs text-gray-500 hover:text-gray-800">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($latestQuotes as $quote)
                <div class="px-5 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-800">{{ $quote->name }}</p>
                        <p class="text-xs text-gray-500">{{ $quote->product->name ?? 'Produk dihapus' }}</p>
                    </div>
                    <span class="text-xs px-2 py-1 rounded-full
                        {{ $quote->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $quote->status === 'processed' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $quote->status === 'done' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ ucfirst($quote->status) }}
                    </span>
                </div>
                @empty
                <p class="px-5 py-4 text-sm text-gray-400">Belum ada request quote.</p>
                @endforelse
            </div>
        </div>

        {{-- Latest Contacts --}}
        <div class="bg-white rounded border border-gray-200">
            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-semibold text-gray-800 text-sm">Pesan Kontak Terbaru</h3>
                <a href="{{ route('admin.contacts.index') }}" class="text-xs text-gray-500 hover:text-gray-800">Lihat semua →</a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($latestContacts as $contact)
                <div class="px-5 py-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-gray-800">{{ $contact->name }}</p>
                        @if(!$contact->is_read)
                        <span class="w-2 h-2 rounded-full bg-blue-500"></span>
                        @endif
                    </div>
                    <p class="text-xs text-gray-500 mt-0.5">{{ Str::limit($contact->message, 60) }}</p>
                </div>
                @empty
                <p class="px-5 py-4 text-sm text-gray-400">Belum ada pesan masuk.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection