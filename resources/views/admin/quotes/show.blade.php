@extends('layouts.admin')
@section('title', 'Detail Quote')

@section('content')
<div class="max-w-2xl space-y-4">
    <div class="bg-white rounded border border-gray-200 p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4 text-sm">
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Nama</p><p class="font-medium mt-1">{{ $quote->name }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Perusahaan</p><p class="font-medium mt-1">{{ $quote->company ?? '-' }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Email</p><p class="font-medium mt-1">{{ $quote->email }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Telepon</p><p class="font-medium mt-1">{{ $quote->phone }}</p></div>
            <div class="col-span-2"><p class="text-gray-500 text-xs uppercase tracking-wider">Produk</p><p class="font-medium mt-1">{{ $quote->product->name ?? 'Produk dihapus' }}</p></div>
            <div class="col-span-2"><p class="text-gray-500 text-xs uppercase tracking-wider">Catatan</p><p class="mt-1 text-gray-700">{{ $quote->notes ?? '-' }}</p></div>
        </div>

        {{-- Update Status --}}
        <div class="border-t border-gray-100 pt-4">
            <p class="text-sm font-medium text-gray-700 mb-2">Update Status</p>
            <form action="{{ route('admin.quotes.status', $quote) }}" method="POST" class="flex items-center gap-3">
                @csrf @method('PATCH')
                <select name="status" class="border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                    <option value="pending" {{ $quote->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processed" {{ $quote->status === 'processed' ? 'selected' : '' }}>Processed</option>
                    <option value="done" {{ $quote->status === 'done' ? 'selected' : '' }}>Done</option>
                </select>
                <button type="submit" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">Update</button>
            </form>
        </div>

        {{-- WA Button --}}
        <div class="border-t border-gray-100 pt-4 flex items-center gap-3">
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $quote->phone) }}?text={{ urlencode('Halo ' . $quote->name . ', kami dari Aremania Reklame ingin merespons permintaan quote Anda.') }}"
               target="_blank" class="bg-green-600 text-white px-4 py-2 text-sm hover:bg-green-700 transition-colors inline-flex items-center gap-2">
                <i class="fab fa-whatsapp"></i> Balas via WhatsApp
            </a>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm text-gray-500 hover:text-gray-800">← Kembali</a>
        </div>
    </div>
</div>
@endsection