<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Sesi;
use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PesertaController extends Controller
{
    public function storeWeb(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'utusan' => 'required|string',
            'kelompok' => 'required|string',
            'desa' => 'required|string',
            // 'email' => 'required|email|unique:pesertas,email',
        ]);

        $kode = (string) Str::uuid(); // atau: Str::uuid()->toString();


        $peserta = Peserta::create([
            'nama' => $request->nama,
            'utusan' => $request->utusan,
            'kelompok' => $request->kelompok,
            'desa' => $request->desa,
            'qr_code' => $kode,
        ]);

        $qrPath = public_path('qr');
        if (!File::exists($qrPath)) {
            File::makeDirectory($qrPath, 0755, true);
        }

        // sanitize participant name for filename
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->nama);
        $fileName = $safeName . '.png';
        $filePath = $qrPath . '/' . $fileName;

        // Simpan sebagai PNG
        file_put_contents($filePath, QrCode::format('png')->size(300)->generate($kode));

        $qrUrl = asset('qr/' . $fileName);

        return redirect()->route('peserta.index')->with('success', 'Berhasil tambah peserta')->with('qrUrl', $qrUrl);
    }

    public function index()
    {
        $pesertas = Peserta::all();
        $sesis = Sesi::all();
        return view('peserta.index', compact('pesertas', 'sesis'));
    }
    public function listpeserta()
    {
        $pesertas = Peserta::all();
        $sesis = Sesi::all();
        return view('peserta.peserta', compact('pesertas', 'sesis'));
    }

    public function edit($id)
    {
        $peserta = Peserta::findOrFail($id);
        return view('peserta.form', compact('peserta'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'utusan' => 'required|string',
            'kelompok' => 'required|string',
            'desa' => 'required|string',
        ]);

        $peserta = Peserta::findOrFail($id);
        $peserta->nama = $request->nama;
        $peserta->utusan = $request->utusan;
        $peserta->kelompok = $request->kelompok;
        $peserta->desa = $request->desa;
        $peserta->save();

        return redirect()->route('peserta.peserta')->with('success', 'Peserta berhasil diperbarui');
    }

    public function destroy($id)
    {
        $peserta = Peserta::findOrFail($id);
        $peserta->delete();

        return redirect()->route('peserta.peserta')->with('success', 'Peserta berhasil dihapus');
    }
    
}
