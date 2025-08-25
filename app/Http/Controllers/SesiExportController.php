<?php

namespace App\Http\Controllers;

use App\Models\Sesi;
use App\Models\Peserta;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromCollection as ExcelFromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings as ExcelWithHeadings;
use Illuminate\Support\Collection;

class SesiExportController extends Controller
{
    public function export($id)
    {
        $sesi = Sesi::findOrFail($id);
        $pesertas = Peserta::all();

        // Ambil absensi peserta untuk sesi ini
        $absensiPesertaIds = Absensi::where('sesi_id', $id)->pluck('peserta_id')->toArray();

        // Ambil absensi peserta dengan waktu absen untuk sesi ini
        $absensiRecords = Absensi::where('sesi_id', $id)->get();

        // Ambil waktu absen peserta untuk sesi ini, keyed by peserta_id
        $absensiWaktu = $absensiRecords
            ->mapWithKeys(function ($item) {
                return [$item->peserta_id => \Illuminate\Support\Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
            });

        // Hitung peserta yang terlambat (waktu_absen > waktu_mulai sesi + 5 menit grace period)
        $absensiTerlambat = $absensiRecords->mapWithKeys(function ($item) use ($sesi) {
            $waktuAbsen = \Illuminate\Support\Carbon::parse($item->waktu_absen);
            $waktuMulai = \Illuminate\Support\Carbon::parse($sesi->waktu_mulai);
            $lateThreshold = $waktuMulai->copy()->addMinutes(5);
            return [$item->peserta_id => $waktuAbsen->gt($lateThreshold)];
        });

        $data = collect();

        foreach ($pesertas as $index => $peserta) {
            $status = 'Tidak Hadir';
            if (in_array($peserta->id, $absensiPesertaIds)) {
                if (isset($absensiTerlambat[$peserta->id]) && $absensiTerlambat[$peserta->id]) {
                    $status = 'Terlambat';
                } else {
                    $status = 'Hadir';
                }
            }
            $waktuAbsen = $absensiWaktu[$peserta->id] ?? '-';

            $data->push([
                'No' => $index + 1,
                'Nama Peserta' => $peserta->nama,
                'Utusan' => $peserta->utusan,
                'Status Kehadiran' => $status,
                'Waktu Absen' => $waktuAbsen,
            ]);
        }

        return Excel::download(new class($data) implements ExcelFromCollection, ExcelWithHeadings {
            private $data;
            public function __construct($data)
            {
                $this->data = $data;
            }
            public function collection()
            {
                return new Collection($this->data);
            }
            public function headings(): array
            {
                return ['No', 'Nama Peserta', 'Utusan', 'Status Kehadiran', 'Waktu Absen'];
            }
        }, 'peserta_sesi_'.$sesi->id.'.xlsx');
    }
}
