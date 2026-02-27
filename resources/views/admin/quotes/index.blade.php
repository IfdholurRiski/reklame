@extends('layouts.admin')
@section('title', 'Request Quote')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100">
        <h3 class="font-semibold text-gray-800">Daftar Request Quote</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Nama</th>
                <th class="px-5 py-3 text-left">Produk</th>
                <th class="px-5 py-3 text-left">Kontak</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Tanggal</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($quotes as $quote)
            <tr class="hover:bg-gray-50 {{ !$quote->is_read ? 'bg-blue-50' : '' }}">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $quote->name }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $quote->product->name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $quote->phone }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $quote->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $quote->status === 'processed' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $quote->status === 'done' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ ucfirst($quote->status) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $quote->created_at->format('d M Y') }}</td>
                <td class="px-5 py-3">
                    <a href="{{ route('admin.quotes.show', $quote) }}" class="text-gray-500 hover:text-gray-900 text-xs">Detail</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-5 py-8 text-center text-gray-400">Belum ada request quote.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection