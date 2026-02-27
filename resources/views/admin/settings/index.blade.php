@extends('layouts.admin')
@section('title', 'Pengaturan Website')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded border border-gray-200 p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-4">
            @csrf
            @foreach([
                'site_name'        => 'Nama Website',
                'tagline'          => 'Tagline',
                'whatsapp_number'  => 'Nomor WhatsApp (format: 628xxx)',
                'email'            => 'Email',
                'address'          => 'Alamat',
                'instagram'        => 'Username Instagram',
                'facebook'         => 'URL Facebook',
            ] as $key => $label)
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ $label }}</label>
                <input type="text" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}"
                    class="w-full border border-gray-300 px-3 py-2 text-sm focus:outline-none focus:border-gray-500">
            </div>
            @endforeach
            <div class="pt-2 border-t border-gray-100">
                <button type="submit" class="bg-gray-900 text-white px-5 py-2 text-sm hover:bg-gray-700 transition-colors">Simpan Pengaturan</button>
            </div>
        </form>
    </div>
</div>
@endsection