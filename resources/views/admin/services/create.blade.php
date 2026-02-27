@extends('layouts.admin')
@section('title', 'Tambah Layanan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Layanan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                    @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('description') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" value="{{ old('icon', 'fas fa-print') }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500"
                        placeholder="fas fa-print">
                    <p class="text-xs text-gray-400 mt-1">Contoh: fas fa-print, fas fa-palette, fas fa-bullhorn</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Layanan</label>
                    <input type="file" name="image" accept="image/*"
                        class="w-full border border-gray-300 px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">Opsional. Jika tidak diisi, akan tampil icon saja.</p>
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4">
                        <span class="text-sm text-gray-700">Aktif / Tampilkan</span>
                    </label>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Simpan</button>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection