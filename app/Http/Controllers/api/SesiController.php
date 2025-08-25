<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Sesi;
use App\Models\User;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;


class SesiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_sesi' => 'required|string',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date',
        ]);

        $sesi = Sesi::create($validated);
        return response()->json($sesi);
    }

    public function index()
    {
        return response()->json(Sesi::all());
    }

    public function edit($id)
    {
        $sesi = Sesi::findOrFail($id);
        return view('sesi.edit', compact('sesi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_sesi' => 'required|string',
            'waktu_mulai' => 'required|date',
            'waktu_selesai' => 'required|date',
        ]);

        $sesi = Sesi::findOrFail($id);
        $sesi->nama_sesi = $request->nama_sesi;
        $sesi->waktu_mulai = $request->waktu_mulai;
        $sesi->waktu_selesai = $request->waktu_selesai;
        $sesi->save();

        return redirect()->route('peserta.index')->with('success', 'Sesi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $sesi = Sesi::findOrFail($id);
        $sesi->delete();

        return redirect()->route('sesi.index')->with('success', 'Sesi berhasil dihapus');
    }

    public function panitia($id)
    {
        $sesi = Sesi::findOrFail($id);
        $panitias = User::all();

        $absensiPanitiaIds = Absensi::where('sesi_id', $id)
            ->whereNotNull('panitia_id')
            ->pluck('panitia_id')
            ->toArray();

        $absensiRecords = Absensi::where('sesi_id', $id)
            ->whereNotNull('panitia_id')
            ->get();

        $absensiWaktu = $absensiRecords
            ->mapWithKeys(function ($item) {
                return [$item->panitia_id => Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
            });

        $totalPanitia = $panitias->count();
        $jumlahHadir = count($absensiPanitiaIds);
        $jumlahTidakHadir = $totalPanitia - $jumlahHadir;

        $persentaseHadir = $totalPanitia > 0 ? round(($jumlahHadir / $totalPanitia) * 100, 2) : 0;
        $persentaseTidakHadir = $totalPanitia > 0 ? round(($jumlahTidakHadir / $totalPanitia) * 100, 2) : 0;

        return view('sesi.panitia', compact(
            'sesi',
            'panitias',
            'absensiPanitiaIds',
            'absensiWaktu',
            'persentaseHadir',
            'persentaseTidakHadir'
        ));
    }

    public function attendance($id)
    {
        $sesi = Sesi::findOrFail($id);

        // Panitia attendance data
        $panitias = User::all();
        $absensiPanitiaIds = Absensi::where('sesi_id', $id)
            ->whereNotNull('panitia_id')
            ->pluck('panitia_id')
            ->toArray();
        $absensiPanitiaRecords = Absensi::where('sesi_id', $id)
            ->whereNotNull('panitia_id')
            ->get();
        $absensiPanitiaWaktu = $absensiPanitiaRecords
            ->mapWithKeys(function ($item) {
                return [$item->panitia_id => Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
            });
        $totalPanitia = $panitias->count();
        $jumlahHadirPanitia = count($absensiPanitiaIds);
        $jumlahTidakHadirPanitia = $totalPanitia - $jumlahHadirPanitia;
        $persentaseHadirPanitia = $totalPanitia > 0 ? round(($jumlahHadirPanitia / $totalPanitia) * 100, 2) : 0;
        $persentaseTidakHadirPanitia = $totalPanitia > 0 ? round(($jumlahTidakHadirPanitia / $totalPanitia) * 100, 2) : 0;

        // Peserta attendance data
        $pesertas = \App\Models\Peserta::all();
        $absensiPesertaIds = Absensi::where('sesi_id', $id)
            ->whereNotNull('peserta_id')
            ->pluck('peserta_id')
            ->toArray();
        $absensiPesertaRecords = Absensi::where('sesi_id', $id)
            ->whereNotNull('peserta_id')
            ->get();
        $absensiPesertaWaktu = $absensiPesertaRecords
            ->mapWithKeys(function ($item) {
                return [$item->peserta_id => Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
            });
        $totalPeserta = $pesertas->count();
        $jumlahHadirPeserta = count($absensiPesertaIds);
        $jumlahTidakHadirPeserta = $totalPeserta - $jumlahHadirPeserta;
        $persentaseHadirPeserta = $totalPeserta > 0 ? round(($jumlahHadirPeserta / $totalPeserta) * 100, 2) : 0;
        $persentaseTidakHadirPeserta = $totalPeserta > 0 ? round(($jumlahTidakHadirPeserta / $totalPeserta) * 100, 2) : 0;

        return view('sesi.attendance', compact(
            'sesi',
            'panitias',
            'absensiPanitiaIds',
            'absensiPanitiaWaktu',
            'persentaseHadirPanitia',
            'persentaseTidakHadirPanitia',
            'pesertas',
            'absensiPesertaIds',
            'absensiPesertaWaktu',
            'persentaseHadirPeserta',
            'persentaseTidakHadirPeserta'
        ));
    }
    public function show($id)
{
    $sesi = Sesi::with('pesertas')->findOrFail($id);
    $pesertas = $sesi->pesertas;

    // Ambil data absensi peserta untuk sesi ini
    $absensi = Absensi::where('sesi_id', $id)->get();
    $absensiPesertaIds = $absensi->pluck('peserta_id')->toArray();
    $absensiWaktu = $absensi->pluck('waktu_absen', 'peserta_id')->toArray();

    $jumlahPeserta = $pesertas->count();
    $jumlahTepatWaktu = 0;
    $jumlahTerlambat = 0;

    foreach ($absensi as $item) {
        if ($item->waktu_absen < $sesi->waktu_mulai) {
            $jumlahTepatWaktu++;
        } else {
            $jumlahTerlambat++;
        }
    }

    $jumlahTidakHadir = $jumlahPeserta - ($jumlahTepatWaktu + $jumlahTerlambat);

    // Hitung persentase
    $persentaseHadir = ($jumlahTepatWaktu / $jumlahPeserta) * 100;
    $persentaseTerlambat = ($jumlahTerlambat / $jumlahPeserta) * 100;
    $persentaseTidakHadir = ($jumlahTidakHadir / $jumlahPeserta) * 100;

    return view('sesi.show', compact(
        'sesi',
        'pesertas',
        'absensiPesertaIds',
        'absensiWaktu',
        'persentaseHadir',
        'persentaseTerlambat',
        'persentaseTidakHadir'
    ));
}

}
