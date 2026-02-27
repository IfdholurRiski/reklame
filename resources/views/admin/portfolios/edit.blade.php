@extends('layouts.admin')
@section('title', 'Edit Portofolio')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $portfolio->title) }}" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Klien</label>
                    <input type="text" name="client_name" value="{{ old('client_name', $portfolio->client_name) }}" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                    <input type="number" name="year" value="{{ old('year', $portfolio->year) }}" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $portfolio->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', $portfolio->order) }}" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('description', $portfolio->description) }}</textarea>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>
                    @if($portfolio->image)
                    <div class="mb-2"><img src="{{ Storage::url($portfolio->image) }}" class="h-24 object-cover rounded border">
                    <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti</p></div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $portfolio->is_active ? 'checked' : '' }} class="w-4 h-4">
                        <span class="text-sm text-gray-700">Aktif / Tampilkan</span>
                    </label>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Update</button>
                <a href="{{ route('admin.portfolios.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection