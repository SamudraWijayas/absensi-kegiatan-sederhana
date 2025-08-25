@extends('layout')

@section('content')
<div class="max-w-md mx-auto px-4">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">
        {{ isset($panitia) ? 'Edit Panitia' : 'Tambah Panitia' }}
    </h2>

    <form action="{{ isset($panitia) ? route('panitia.update', $panitia->id) : route('panitia.storeWeb') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md space-y-4">
        @csrf
        @if(isset($panitia))
            @method('PUT')
        @endif

        <div>
            <label for="nama" class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" id="nama" name="nama" required
                value="{{ old('nama', $panitia->nama ?? '') }}"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('nama')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="panitia" class="block text-sm font-medium text-gray-700 mb-1">Panitia</label>
            <input type="text" id="panitia" name="panitia" required
                value="{{ old('panitia', $panitia->panitia ?? '') }}"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            @error('panitia')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition duration-200">
            {{ isset($panitia) ? 'Perbarui' : 'Tambah' }}
        </button>
    </form>
</div>
@endsection
