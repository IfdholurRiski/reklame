@extends('layouts.admin')
@section('title', 'Tambah Kategori')

@section('content')
<div class="max-w-lg">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.categories.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tipe</label>
                <select name="type" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                    <option value="">-- Pilih Tipe --</option>
                    <option value="product" {{ old('type') === 'product' ? 'selected' : '' }}>Product</option>
                    <option value="portfolio" {{ old('type') === 'portfolio' ? 'selected' : '' }}>Portfolio</option>
                    <option value="blog" {{ old('type') === 'blog' ? 'selected' : '' }}>Blog</option>
                </select>
            </div>
            <div class="flex items-center gap-3 pt-2">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Simpan</button>
                <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection