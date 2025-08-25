@extends('layout')

@section('content')
<div class="space-y-6 lg:px-4 lg:py-6 px-2 py-2">

    {{-- Daftar Peserta --}}
    <div class="grid grid-cols-1 gap-6">
        <div class="bg-white shadow-lg rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 gap-4">
                <h2 class="text-2xl font-bold text-gray-800 mb-2">👥 Daftar Peserta</h2>
                <p class="text-gray-600 mb-1">Sesi: <span class="font-semibold">{{ $sesi->nama_sesi }}</span></p>
                <p class="text-gray-600 mb-6">
                    🕒 {{ \Carbon\Carbon::parse($sesi->waktu_mulai)->translatedFormat('H:i, d M Y') }}
                    - {{ \Carbon\Carbon::parse($sesi->waktu_selesai)->translatedFormat('H:i, d M Y') }}
                </p>

                {{-- Persentase Kehadiran --}}
                <div class="mb-4 text-gray-700">
                    <p class="font-semibold mb-2">Persentase Kehadiran:</p>
                    <div class="relative w-full max-w-md mx-auto">
                        <canvas id="attendanceChart" class="w-30 h-auto"></canvas>
                    </div>
<p class="text-sm mt-2 text-center text-gray-600">
Tepat Waktu: {{ number_format($persentaseTepatWaktu, 2) }}% |
Terlambat: {{ number_format($persentaseTerlambat, 2) }}% |
Tidak Hadir: {{ number_format($persentaseTidakHadir, 2) }}%

</p>


                </div>

                {{-- Tabel Peserta --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm divide-y divide-gray-200 whitespace-nowrap">
                        <thead class="bg-gray-50 text-gray-600 uppercase text-xs tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">No</th>
                                <th class="px-6 py-3 text-left">Nama Peserta</th>
                                <th class="px-6 py-3 text-left">Utusan</th>
                                <th class="px-6 py-3 text-left">Status Kehadiran</th>
                                <th class="px-6 py-3 text-left">Waktu Absen</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach($pesertas as $peserta)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-800 font-medium">
                                    {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td class="px-6 py-4 text-gray-800 font-medium">{{ $peserta->nama }}</td>
                                <td class="px-6 py-4 text-gray-700">{{ $peserta->utusan }}</td>
                                <td class="px-6 py-4">
                                    @if(in_array($peserta->id, $absensiPesertaIds))
                                        @php
                                            $absenTime = isset($absensiWaktu[$peserta->id]) ? \Carbon\Carbon::parse($absensiWaktu[$peserta->id]) : null;
                                            $sessionStart = \Carbon\Carbon::parse($sesi->waktu_mulai);
                                        @endphp
                                        @if($absenTime && $absenTime->lt($sessionStart))
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Hadir</span>
                                        @elseif(isset($absensiTerlambat[$peserta->id]) && $absensiTerlambat[$peserta->id])
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Terlambat</span>
                                        @else
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">Hadir</span>
                                        @endif
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">Tidak Hadir</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-700">
                                    {{ $absensiWaktu[$peserta->id] ?? '-' }}
                                </td>
                            </tr>
                            @endforeach

                            @if($pesertas->isEmpty())
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-400 italic">Tidak ada peserta pada sesi ini.</td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Tombol Kembali --}}
            <div class="px-6 py-4 border-t border-gray-200">
                <a href="{{ route('peserta.index') }}"
                    class="inline-flex items-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-md text-sm font-medium transition">
                    ← Kembali ke Daftar Sesi
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const chartCanvas = document.getElementById('attendanceChart');
        if (!chartCanvas) return;

        const ctx = chartCanvas.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Terlambat', 'Tidak Hadir'],
                datasets: [{
                   data: [
                        parseFloat("{{ number_format((float) ($persentaseTepatWaktu ?? 0), 2, '.', '') }}"),
                        parseFloat("{{ number_format((float) ($persentaseTerlambat ?? 0), 2, '.', '') }}"),
                        parseFloat("{{ number_format((float) ($persentaseTidakHadir ?? 0), 2, '.', '') }}")
                    ],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.7)',
                        'rgba(234, 179, 8, 0.7)',
                        'rgba(239, 68, 68, 0.7)'
                    ],
                    borderColor: [
                        'rgba(34, 197, 94, 1)',
                        'rgba(234, 179, 8, 1)',
                        'rgba(239, 68, 68, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#374151'
                        }
                    },
                    tooltip: {
                        enabled: true
                    }
                }
            }
        });
    });
</script>
@endsection
