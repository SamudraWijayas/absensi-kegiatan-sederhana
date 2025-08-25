@extends('layout')

@section('content')
<div class="space-y-6 px-4">


    {{-- Barcode & QR --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
            <h2 class="font-semibold text-gray-800">📋 Daftar Sesi Absensi</h2>
            <span class="text-sm text-gray-500">Total {{ count($sesis ?? []) }} sesi tersedia</span>
        </div>

        <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-gray-200 text-sm border border-gray-200 rounded-lg shadow-sm">
        <thead class="bg-gray-100 text-gray-700 uppercase tracking-wide text-xs">
            <tr>
                <th class="px-6 py-3 text-left">📌 Nama Sesi</th>
                <th class="px-6 py-3 text-left">🕒 Mulai</th>
                <th class="px-6 py-3 text-left">🕔 Selesai</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-100">
            @forelse ($sesis as $sesi)
                <tr class="hover:bg-gray-50 transition-all duration-200">
                    <td class="px-6 py-4 font-medium text-gray-800">
                        <a href="{{ route('absensi.form', ['sesi_id' => $sesi->id]) }}" class="text-blue-600 hover:underline">
                            {{ $sesi->nama_sesi }}
                        </a>
                        <div class="flex flex-wrap gap-2 mt-2">
                            <a href="{{ route('sesi.peserta', ['id' => $sesi->id]) }}"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 text-xs rounded-md shadow">
                                Kehadiran Peserta
                            </a>
                            <a href="{{ route('sesi.panitia', ['id' => $sesi->id]) }}"
                                class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 text-xs rounded-md shadow">
                            Kehadiran Panitia
                            </a>
                            <a href="{{ route('sesi.edit', $sesi->id) }}"
                                class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 text-xs rounded-md shadow">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('sesi.destroy', $sesi->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus sesi ini?');" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 text-xs rounded-md shadow">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($sesi->waktu_mulai)->translatedFormat('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-gray-700">{{ \Carbon\Carbon::parse($sesi->waktu_selesai)->translatedFormat('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-6 py-4 text-center text-gray-400 italic">
                        Belum ada sesi tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

    </div>

        <div class="bg-white rounded shadow p-4 w-full">
            <h3 class="font-semibold mb-4">Tambah Peserta</h3>

            @if(session('success'))

            <div class="bg-indigo-900 text-center py-4 lg:px-4">
                <div class="p-2 bg-indigo-800 items-center text-indigo-100 leading-none lg:rounded-full flex lg:inline-flex" role="alert">
                    <span class="flex rounded-full bg-indigo-500 uppercase px-2 py-1 text-xs font-bold mr-3">New</span>
                    <span class="font-semibold mr-2 text-left flex-auto">{{ session('success') }}</span>
                    <svg class="fill-current opacity-75 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M12.95 10.707l.707-.707L8 4.343 6.586 5.757 10.828 10l-4.242 4.243L8 15.657l4.95-4.95z"/></svg>
                </div>
            </div>
            @endif

            @if ($errors->any())
            <div class="bg-indigo-900 text-center py-4 lg:px-4">
                <div class="p-2 bg-indigo-800 items-center text-indigo-100 leading-none lg:rounded-full flex lg:inline-flex" role="alert">
                    <span class="flex rounded-full bg-indigo-500 uppercase px-2 py-1 text-xs font-bold mr-3">New</span>
                    @foreach ($errors->all() as $error)
                    <span class="font-semibold mr-2 text-left flex-auto">{{ $error }}</span>
                    @endforeach
                    <svg class="fill-current opacity-75 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path d="M12.95 10.707l.707-.707L8 4.343 6.586 5.757 10.828 10l-4.242 4.243L8 15.657l4.95-4.95z"/></svg>
                </div>
            </div>
            @endif
            <form action="{{ route('peserta.store') }}" method="POST">
            @csrf
                <div class="mb-2">
                    <label class="text-sm font-medium">Nama</label>
                    <input type="text" placeholder="Masukkan nama kegiatan" name="nama" class="w-full border border-gray-200 rounded px-3 py-2 mt-1 text-sm" />
                </div>
    
                <div class="mb-2">
                    <label class="text-sm font-medium">Utusan</label>
                    <input type="text" placeholder="Utusan" name="utusan" class="w-full border border-gray-200 rounded px-3 py-2 mt-1 text-sm" />
                </div>
                <div class="mb-2">
                    <label class="text-sm font-medium">Kelompok</label>
                    <input type="text" placeholder="Kelompok" name="kelompok" class="w-full border border-gray-200 rounded px-3 py-2 mt-1 text-sm" />
                </div>
                <div class="mb-2">
                    <label class="text-sm font-medium">Desa</label>
                    <input type="text" placeholder="Desa" name="desa" class="w-full border border-gray-200 rounded px-3 py-2 mt-1 text-sm" />
                </div>
                <button class="bg-blue-600 text-white cursor-pointer px-4 py-2 rounded w-full text-sm flex items-center justify-center gap-2">Simpan & Generate QR</button>
            </form>


            <div class="bg-white border border-dashed border-gray-300 rounded-lg p-6 mt-4 mb-4 flex items-center justify-center text-center shadow-sm">
                @isset($qrUrl)
                <div>
                    <h5 class="text-lg font-semibold text-gray-700 mb-3">QR Code Kegiatan</h5>
                    <img src="{{ $qrUrl }}" alt="QR Code" class="mx-auto w-40 h-40 object-contain border rounded-lg shadow-md">
                    <p class="text-sm text-gray-500 mt-2">Pindai kode ini untuk melakukan absensi</p>
                </div>
                @endisset
</div>


            
        </div>

    </div>

    {{-- Riwayat Absensi --}}
    

</div>
@endsection
