@extends('layouts.admin')
@section('title', 'Detail Pesan')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded border border-gray-200 p-6 space-y-4 text-sm">
        <div class="grid grid-cols-2 gap-4">
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Nama</p><p class="font-medium mt-1">{{ $contact->name }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Email</p><p class="font-medium mt-1">{{ $contact->email }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Telepon</p><p class="font-medium mt-1">{{ $contact->phone ?? '-' }}</p></div>
            <div><p class="text-gray-500 text-xs uppercase tracking-wider">Subjek</p><p class="font-medium mt-1">{{ $contact->subject ?? '-' }}</p></div>
            <div class="col-span-2"><p class="text-gray-500 text-xs uppercase tracking-wider">Pesan</p><p class="mt-1 text-gray-700 leading-relaxed">{{ $contact->message }}</p></div>
        </div>
        <div class="border-t border-gray-100 pt-4 flex items-center gap-3">
            <a href="mailto:{{ $contact->email }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">Balas via Email</a>
            <a href="{{ route('admin.contacts.index') }}" class="text-sm text-gray-500 hover:text-gray-800">← Kembali</a>
        </div>
    </div>
</div>
@endsection