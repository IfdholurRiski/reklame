@extends('layouts.admin')
@section('title', 'Edit Artikel')

@push('styles')
<script src="https://cdn.jsdelivr.net/npm/tinymce@6/tinymce.min.js" referrerpolicy="origin"></script>
<script>
    tinymce.init({
        selector: '#content',
        plugins: 'lists link image table code',
        toolbar: 'undo redo | bold italic | bullist numlist | link image | table | code',
        height: 400,
        menubar: false,
    });
</script>
@endpush

@section('content')
<div class="max-w-3xl">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.blogs.update', $blog) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Judul Artikel <span class="text-red-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $blog->title) }}"
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category_id" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $blog->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select name="status" class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
                        <option value="draft" {{ old('status', $blog->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $blog->status) === 'published' ? 'selected' : '' }}>Published</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Excerpt / Ringkasan</label>
                <textarea name="excerpt" rows="2"
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('excerpt', $blog->excerpt) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Konten Artikel <span class="text-red-500">*</span></label>
                <textarea id="content" name="content" rows="10"
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">{{ old('content', $blog->content) }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail</label>
                @if($blog->thumbnail)
                <div class="mb-2">
                    <img src="{{ Storage::url($blog->thumbnail) }}" class="h-24 object-cover rounded border">
                    <p class="text-xs text-gray-400 mt-1">Upload baru untuk mengganti thumbnail</p>
                </div>
                @endif
                <input type="file" name="thumbnail" accept="image/*"
                    class="w-full border border-gray-300 px-3 py-2 text-sm">
            </div>

            <div class="flex items-center gap-3 pt-2 border-t border-gray-100">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Update Artikel</button>
                <a href="{{ route('admin.blogs.index') }}" class="text-sm text-gray-500 hover:text-gray-800">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection