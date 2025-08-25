<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AbsenRequest;
use App\Models\Absensi;
use App\Models\Peserta;
use App\Models\Panitia;

class AbsensiController extends Controller
{
    public function absen(AbsenRequest $request)
    {
        // Coba cari QR code di tabel peserta
        $peserta = Peserta::where('qr_code', $request->kode_qr)->first();

        // Jika tidak ditemukan di peserta, coba cari di panitia
        $panitia = null;
        if (!$peserta) {
            $panitia = Panitia::where('qr_code', $request->kode_qr)->first();
        }

        // Jika tidak ditemukan di kedua tabel
        if (!$peserta && !$panitia) {
            return response()->json(['message' => 'QR Code tidak valid'], 404);
        }

        // Cek apakah sudah absen (baik peserta maupun panitia)
        $absenCheck = Absensi::where('sesi_id', $request->sesi_id);

        if ($peserta) {
            $absenCheck->where('peserta_id', $peserta->id);
        } else {
            $absenCheck->where('panitia_id', $panitia->id);
        }

        if ($absenCheck->first()) {
            return response()->json(['message' => 'Sudah absen'], 409);
        }

        // Simpan absensi
        $absen = Absensi::create([
            'sesi_id' => $request->sesi_id,
            'peserta_id' => $peserta ? $peserta->id : null,
            'panitia_id' => $panitia ? $panitia->id : null,
            'waktu_absen' => now('Asia/Jakarta'),
        ]);

        return response()->json(['message' => 'Absen berhasil', 'absen' => $absen]);
    }
}
