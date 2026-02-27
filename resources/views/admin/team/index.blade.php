@extends('layouts.admin')
@section('title', 'Tim')

@section('content')
<div class="bg-white rounded border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
        <h3 class="font-semibold text-gray-800">Daftar Anggota Tim</h3>
        <a href="{{ route('admin.team.create') }}" class="bg-gray-900 text-white px-4 py-2 text-sm hover:bg-gray-700 transition-colors">+ Tambah Anggota</a>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3 text-left">Anggota</th>
                <th class="px-5 py-3 text-left">Posisi</th>
                <th class="px-5 py-3 text-left">Urutan</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @forelse($team as $member)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        @if($member->photo)
                        <img src="{{ Storage::url($member->photo) }}" class="w-10 h-10 object-cover rounded-full">
                        @else
                        <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-gray-400 text-sm"></i>
                        </div>
                        @endif
                        <span class="font-medium text-gray-800">{{ $member->name }}</span>
                    </div>
                </td>
                <td class="px-5 py-3 text-gray-500">{{ $member->position }}</td>
                <td class="px-5 py-3 text-gray-500">{{ $member->order }}</td>
                <td class="px-5 py-3">
                    <span class="px-2 py-1 rounded-full text-xs {{ $member->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                    </span>
                </td>
                <td class="px-5 py-3 flex items-center gap-3">
                    <a href="{{ route('admin.team.edit', $member) }}" class="text-gray-500 hover:text-gray-900 text-xs">Edit</a>
                    <form action="{{ route('admin.team.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus anggota ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 text-xs">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada anggota tim.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection