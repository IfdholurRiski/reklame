@extends('layouts.admin')
@section('title', 'Edit Layanan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.services.update', $service) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Layanan <span class="text-red-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $service->title) }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="4"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('description', $service->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Icon (Font Awesome class)</label>
                    <input type="text" name="icon" value="{{ old('icon', $service->icon) }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                    <p class="text-xs text-gray-400 mt-1">Contoh: fas fa-print, fas fa-palette, fas fa-bullhorn</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', $service->order) }}"
                        class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Layanan</label>
                    @if($service->image)
                    <div class="mb-2">
                        <img src="{{ Storage::url($service->image) }}" class="h-24 object-cover rounded border">
                        <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti gambar</p>
                    </div>
                    @endif
                    <input type="file" name="image" accept="image/*" class="w-full border border-gray-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $service->is_active ? 'checked' : '' }} class="w-4 h-4">
                        <span class="text-sm text-gray-700">Aktif / Tampilkan</span>
                    </label>
                </div>
            </div>
            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Update</button>
                <a href="{{ route('admin.services.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection