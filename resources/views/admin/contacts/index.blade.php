@extends('layouts.admin')
@section('title', 'Pesan Kontak')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100">
        <h3 class="font-semibold text-gray-800">Pesan Masuk</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Nama</th>
                <th class="px-5 py-3 text-left">Email</th>
                <th class="px-5 py-3 text-left">Subjek</th>
                <th class="px-5 py-3 text-left">Tanggal</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($contacts as $contact)
            <tr class="hover:bg-gray-50 {{ !$contact->is_read ? 'bg-blue-50' : '' }}">
                <td class="px-5 py-3 font-medium text-gray-800 flex items-center gap-2">
                    @if(!$contact->is_read)<span class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>@endif
                    {{ $contact->name }}
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $contact->email }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $contact->subject ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $contact->created_at->format('d M Y') }}</td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.contacts.show', $contact) }}" class="text-gray-500 hover:text-gray-900 text-xs">Detail</a>
                    <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada pesan masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection