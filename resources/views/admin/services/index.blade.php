@extends('layouts.admin')
@section('title', 'Layanan')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Daftar Layanan</h3>
        <a href="{{ route('admin.services.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">+ Tambah Layanan</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Layanan</th>
                <th class="px-5 py-3 text-left">Urutan</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($services as $service)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($service->image)
                        <img src="{{ Storage::url($service->image) }}" class="w-10 h-10 object-cover rounded">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                            <i class="{{ $service->icon ?? 'fas fa-cogs' }} text-gray-400 text-sm"></i>
                        </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-800">{{ $service->title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">{{ Str::limit($service->description, 50) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $service->order }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $service->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.services.edit', $service) }}" class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                    <form action="{{ route('admin.services.destroy', $service) }}" method="POST" onsubmit="return confirm('Hapus layanan ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada layanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection