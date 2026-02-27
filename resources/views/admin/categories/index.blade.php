@extends('layouts.admin')
@section('title', 'Kategori')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Daftar Kategori</h3>
        <a href="{{ route('admin.categories.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">
            + Tambah Kategori
        </a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Nama</th>
                <th class="px-5 py-3 text-left">Tipe</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($categories as $category)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 font-medium text-gray-800">{{ $category->name }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs
                        {{ $category->type === 'product' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $category->type === 'portfolio' ? 'bg-purple-100 text-purple-700' : '' }}
                        {{ $category->type === 'blog' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ ucfirst($category->type) }}
                    </span>
                </td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="px-5 py-8 text-center text-gray-400">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection