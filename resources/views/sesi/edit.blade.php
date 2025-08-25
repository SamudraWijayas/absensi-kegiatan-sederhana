@extends('layout')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-md">
    <h2 class="text-xl font-semibold mb-4">Edit Sesi</h2>

    @if ($errors->any())
    <div class="mb-4">
        <ul class="list-disc list-inside text-red-600">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route('sesi.update', $sesi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nama_sesi" class="block text-gray-700 font-medium mb-2">Nama Sesi</label>
            <input type="text" name="nama_sesi" id="nama_sesi" value="{{ old('nama_sesi', $sesi->nama_sesi) }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="waktu_mulai" class="block text-gray-700 font-medium mb-2">Waktu Mulai</label>
            <input type="datetime-local" name="waktu_mulai" id="waktu_mulai" value="{{ old('waktu_mulai', \Carbon\Carbon::parse($sesi->waktu_mulai)->format('Y-m-d\TH:i')) }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label for="waktu_selesai" class="block text-gray-700 font-medium mb-2">Waktu Selesai</label>
            <input type="datetime-local" name="waktu_selesai" id="waktu_selesai" value="{{ old('waktu_selesai', \Carbon\Carbon::parse($sesi->waktu_selesai)->format('Y-m-d\TH:i')) }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            Update
        </button>
    </form>
</div>
@endsection
