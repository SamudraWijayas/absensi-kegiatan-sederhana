@extends('layout')

@section('content')
<div class="space-y-6 lg:px-4 lg:py-6 px-2 py-2">

    {{-- Daftar Peserta --}}
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
                <h3 class="text-2xl font-semibold text-gray-800">Daftar Peserta</h3>
            </div>

            <!-- Tabel Responsif -->
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-gray-700 whitespace-nowrap">
                    <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="text-left px-4 py-3 border-b border-gray-200">ID</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">Nama</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">Utusan</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">Kelompok</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">Desa</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">QR Code</th>
                            <th class="text-left px-4 py-3 border-b border-gray-200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($pesertas as $peserta) 
                        <tr class="hover:bg-blue-50 transition duration-200">
                            <td class="px-4 py-4">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>

                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-100 text-blue-600 rounded-full w-8 h-8 flex items-center justify-center font-semibold uppercase">
                                        {{ strtoupper(substr($peserta->nama, 0, 1)) }}
                                    </div>
                                    <span class="truncate max-w-[200px]">{{ $peserta->nama }}</span>
                                </div>
                            </td>

                            <td class="px-4 py-4">{{ $peserta->utusan }}</td>
                            <td class="px-4 py-4">{{ $peserta->kelompok }}</td>
                            <td class="px-4 py-4">{{ $peserta->desa }}</td>
                            <td class="py-3 px-6">
                                @php
                                    $qrFile = 'peserta' . str_replace(' ', '', $peserta->nama) . '.png';
                                @endphp
                                <img src="{{ asset('qr/' . preg_replace('/[^A-Za-z0-9_\-]/', '_', $peserta->nama) . '.png') }}" alt="QR Code" class="w-10 h-10">
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-col sm:flex-row gap-2">
                                    <a href="{{ route('peserta.edit', $peserta->id) }}" class="text-blue-600 hover:underline text-sm">Edit</a>
                                    <form action="{{ route('peserta.destroy', $peserta->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus peserta ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline text-sm">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
