@extends('layout')

@section('content')
<div class="max-w-full mx-auto px-4">

    {{-- Judul --}}
    <h2 class="text-3xl font-bold text-gray-800 mb-6">🗓️ Manajemen Sesi Absensi</h2>

    {{-- Form Tambah Sesi --}}
<form action="{{ route('sesi.store') }}" method="POST" class="bg-white p-6 rounded-xl shadow space-y-6">
        @csrf
        <div class="space-y-4">
            {{-- Nama Sesi --}}
            <div>
                <label for="nama_sesi" class="block text-sm font-semibold text-gray-700">Nama Sesi</label>
                <input type="text" name="nama_sesi" id="nama_sesi" required
                    class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm placeholder:text-sm @error('nama_sesi') border-red-500 @enderror"
                    placeholder="Contoh: Sesi Pagi - Materi 1" value="{{ old('nama_sesi') }}">
                @error('nama_sesi')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Mulai --}}
            <div>
                <label for="waktu_mulai" class="block text-sm font-semibold text-gray-700">Waktu Mulai</label>
                <input type="datetime-local" name="waktu_mulai" id="waktu_mulai" required
                    class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm @error('waktu_mulai') border-red-500 @enderror"
                    value="{{ old('waktu_mulai') }}">
                @error('waktu_mulai')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Waktu Selesai --}}
            <div>
                <label for="waktu_selesai" class="block text-sm font-semibold text-gray-700">Waktu Selesai</label>
                <input type="datetime-local" name="waktu_selesai" id="waktu_selesai" required
                    class="mt-1 w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shadow-sm @error('waktu_selesai') border-red-500 @enderror"
                    value="{{ old('waktu_selesai') }}">
                @error('waktu_selesai')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Tombol --}}
        <div>
            <button type="submit"
                class="inline-flex items-center bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg font-semibold transition shadow">
                ➕ Tambah Sesi
            </button>
        </div>
    </form>

    {{-- Table Sesi --}}
    <div class="mt-10 bg-white rounded-xl shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase tracking-wide text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Sesi</th>
                    <th class="px-6 py-3 text-left">Mulai</th>
                    <th class="px-6 py-3 text-left">Selesai</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse ($sesis as $sesi)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">
                        <a href="{{ route('absensi.form', ['sesi_id' => $sesi->id]) }}"
                            class="text-blue-600 hover:underline">{{ $sesi->nama_sesi }}</a>
                        <div class="flex gap-2 mt-2 flex-wrap">
                            <a href="{{ route('sesi.peserta', ['id' => $sesi->id]) }}"
                                class="text-white bg-indigo-600 hover:bg-indigo-700 px-3 py-1 text-xs rounded-md">👥
                                Kehadiran Peserta</a>
                            <a href="{{ route('sesi.panitia', ['id' => $sesi->id]) }}"
                                class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 text-xs rounded-md">👥
                                Kehadiran Penitia</a>
                            <a href="{{ route('sesi.edit', $sesi->id) }}"
                                class="text-white bg-yellow-400 hover:bg-yellow-500 px-3 py-1 text-xs rounded-md">✏️
                                Edit</a>
                            <form action="{{ route('sesi.destroy', $sesi->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus sesi ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="text-white bg-red-500 hover:bg-red-600 px-3 py-1 text-xs rounded-md">🗑️
                                    Hapus</button>
                            </form>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ $sesi->waktu_mulai }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ $sesi->waktu_selesai }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">Belum ada sesi tersedia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
