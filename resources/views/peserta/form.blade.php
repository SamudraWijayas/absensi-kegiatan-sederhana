@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">{{ isset($peserta) ? 'Edit Peserta' : 'Tambah Peserta' }}</h2>

    @if ($errors->any())
    <div class="mb-4">
        <ul class="list-disc list-inside text-red-600">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ isset($peserta) ? route('peserta.update', $peserta->id) : route('peserta.store') }}" method="POST">
        @csrf
        @if(isset($peserta))
        @method('PUT')
        @endif

        <div class="mb-4">
            <label for="nama" class="block text-gray-700 font-medium mb-2">Nama</label>
            <input type="text" name="nama" id="nama" value="{{ old('nama', $peserta->nama ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="utusan" class="block text-gray-700 font-medium mb-2">Utusan</label>
            <input type="text" name="utusan" id="utusan" value="{{ old('utusan', $peserta->utusan ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label for="kelompok" class="block text-gray-700 font-medium mb-2">Kelompok</label>
            <input type="text" name="kelompok" id="kelompok" value="{{ old('kelompok', $peserta->kelompok ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>
        <div class="mb-4">
            <label for="desa" class="block text-gray-700 font-medium mb-2">Desa</label>
            <input type="text" name="desa" id="desa" value="{{ old('desa', $peserta->desa ?? '') }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            {{ isset($peserta) ? 'Update' : 'Simpan' }}
        </button>
    </form>
</div>
@endsection
