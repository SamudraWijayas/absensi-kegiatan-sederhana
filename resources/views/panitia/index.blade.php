@extends('layout')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">📋 Daftar Panitia</h2>
        <a href="{{ route('panitia.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md shadow text-sm">
            ➕ Tambah Panitia
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase tracking-wide text-xs">
                <tr>
                    <th class="py-3 px-6 text-left">No</th>
                    <th class="py-3 px-6 text-left">Nama</th>
                    <th class="py-3 px-6 text-left">Jabatan</th>
                    <th class="py-3 px-6 text-left">QR Code</th>
                    <th class="py-3 px-6 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                @forelse($panitias as $panitia)
                <tr class="hover:bg-gray-50 transition duration-200">
                    <td class="py-3 px-6">{{ $loop->iteration }}</td>
                    <td class="py-3 px-6">{{ $panitia->nama }}</td>
                    <td class="py-3 px-6">{{ $panitia->panitia }}</td>
                    <td class="py-3 px-6">
                        @php
                            $qrFile = 'panita' . str_replace(' ', '', $panitia->nama) . '.png';
                        @endphp
                        <img src="{{ asset('qr/panitia/' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $panitia->nama) . '.png') }}" alt="QR Code" class="w-10 h-10">
                    </td>
                    <td class="py-3 px-6 space-x-2">
                        <a href="{{ route('panitia.edit', $panitia->id) }}" class="text-blue-600 hover:underline text-sm">✏️ Edit</a>
                        <form action="{{ route('panitia.destroy', $panitia->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus panitia ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline text-sm">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-4 text-gray-500 italic">Tidak ada panitia terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
