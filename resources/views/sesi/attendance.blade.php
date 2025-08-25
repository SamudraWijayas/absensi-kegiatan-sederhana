@extends('layout')

@section('content')
<div class="max-w-full mx-auto px-4">

    <h2 class="text-3xl font-bold text-gray-800 mb-6">📋 Kehadiran Panitia dan Peserta - {{ $sesi->nama_sesi }}</h2>

    {{-- Panitia Attendance --}}
    <div class="mb-10 bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-semibold mb-4">Panitia</h3>
        <p>Total Panitia: {{ $panitias->count() }}</p>
        <p>Hadir: {{ count($absensiPanitiaIds) }} ({{ $persentaseHadirPanitia }}%)</p>
        <p>Tidak Hadir: {{ $panitias->count() - count($absensiPanitiaIds) }} ({{ $persentaseTidakHadirPanitia }}%)</p>

        <table class="min-w-full divide-y divide-gray-200 text-sm mt-4">
            <thead class="bg-gray-100 text-gray-600 uppercase tracking-wide text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Panitia</th>
                    <th class="px-6 py-3 text-left">Waktu Absen</th>
                    <th class="px-6 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach ($panitias as $panitia)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $panitia->name }}</td>
                    <td class="px-6 py-4 text-gray-700">
                        {{ $absensiPanitiaWaktu[$panitia->id] ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if (in_array($panitia->id, $absensiPanitiaIds))
                        <span class="text-green-600 font-semibold">Hadir</span>
                        @else
                        <span class="text-red-600 font-semibold">Tidak Hadir</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Peserta Attendance --}}
    <div class="mb-10 bg-white p-6 rounded-xl shadow">
        <h3 class="text-xl font-semibold mb-4">Peserta</h3>
        <p>Total Peserta: {{ $pesertas->count() }}</p>
        <p>Hadir: {{ count($absensiPesertaIds) }} ({{ $persentaseHadirPeserta }}%)</p>
        <p>Tidak Hadir: {{ $pesertas->count() - count($absensiPesertaIds) }} ({{ $persentaseTidakHadirPeserta }}%)</p>

        <table class="min-w-full divide-y divide-gray-200 text-sm mt-4">
            <thead class="bg-gray-100 text-gray-600 uppercase tracking-wide text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nama Peserta</th>
                    <th class="px-6 py-3 text-left">Waktu Absen</th>
                    <th class="px-6 py-3 text-left">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach ($pesertas as $peserta)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $peserta->nama }}</td>
                    <td class="px-6 py-4 text-gray-700">
                        {{ $absensiPesertaWaktu[$peserta->id] ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        @if (in_array($peserta->id, $absensiPesertaIds))
                        <span class="text-green-600 font-semibold">Hadir</span>
                        @else
                        <span class="text-red-600 font-semibold">Tidak Hadir</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>
        <a href="{{ route('sesi.index') }}" class="inline-flex items-center bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg font-semibold transition shadow">
            ← Kembali ke Daftar Sesi
        </a>
    </div>
</div>
@endsection
