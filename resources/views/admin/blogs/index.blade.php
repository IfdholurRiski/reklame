@extends('layouts.admin')
@section('title', 'Blog')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Daftar Artikel</h3>
        <a href="{{ route('admin.blogs.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">+ Tulis Artikel</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Artikel</th>
                <th class="px-5 py-3 text-left">Kategori</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Tanggal</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($blogs as $blog)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($blog->thumbnail)
                        <img src="{{ Storage::url($blog->thumbnail) }}" class="w-10 h-10 object-cover rounded">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center">
                            <i class="fas fa-newspaper text-gray-400 text-xs"></i>
                        </div>
                        @endif
                        <span class="font-medium text-gray-800">{{ Str::limit($blog->title, 50) }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $blog->category->name ?? '-' }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $blog->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                        {{ $blog->status === 'published' ? 'Published' : 'Draft' }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500">
                    {{ $blog->published_at ? $blog->published_at->format('d M Y') : '-' }}
                </td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                    <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada artikel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection