@extends('layouts.admin')
@section('title', 'Portofolio')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Daftar Portofolio</h3>
        <a href="{{ route('admin.portfolios.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">+ Tambah Portofolio</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Judul</th>
                <th class="px-5 py-3 text-left">Klien</th>
                <th class="px-5 py-3 text-left">Kategori</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($portfolios as $portfolio)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($portfolio->image)
                        <img src="{{ Storage::url($portfolio->image) }}" class="w-10 h-10 object-cover rounded">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center"><i class="fas fa-image text-gray-400 text-xs"></i></div>
                        @endif
                        <span class="font-medium text-gray-800">{{ $portfolio->title }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $portfolio->client_name ?? '-' }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $portfolio->category->name ?? '-' }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $portfolio->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $portfolio->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                    <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" onsubmit="return confirm('Hapus portofolio ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada portofolio.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection