<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\Panitia;
use App\Models\Sesi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PanitiaController extends Controller
{
    public function create()
    {
        return view('panitia.form');
    }

    public function storeWeb(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'panitia' => 'required|string',
            // 'email' => 'required|email|unique:Panitias,email',
        ]);

        $kode = (string) Str::uuid(); // atau: Str::uuid()->toString();


        $Panitia = Panitia::create([
            'nama' => $request->nama,
            'panitia' => $request->panitia,
            'qr_code' => $kode,
        ]);

        $qrPath = public_path('qr/panitia');
        if (!File::exists($qrPath)) {
            File::makeDirectory($qrPath, 0755, true);
        }

        // sanitize participant name for filename
        $safeName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->nama);
        $fileName = $safeName . '.png';
        $filePath = $qrPath . '/' . $fileName;

        // Simpan sebagai PNG
        file_put_contents($filePath, QrCode::format('png')->size(300)->generate($kode));

        $qrUrl = asset('qr/panitia/' . $fileName);

        return redirect()->route('panitia.index')->with('success', 'Berhasil tambah Panitia')->with('qrUrl', $qrUrl);
    }

    public function index()
    {
        $panitias = Panitia::all();
        $sesis = Sesi::all();
        return view('panitia.index', compact('panitias', 'sesis'));
    }
    public function listPanitia()
    {
        $panitias = Panitia::all();
        $sesis = Sesi::all();
        return view('panitia.panitia', compact('panitias', 'sesis'));
    }

    public function edit($id)
    {
        $panitia = Panitia::findOrFail($id);
        return view('panitia.form', compact('panitia'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'panitia' => 'required|string',
        ]);

        $panitia = Panitia::findOrFail($id);
        $panitia->nama = $request->nama;
        $panitia->panitia = $request->panitia;
        $panitia->save();

        return redirect()->route('panitia.index')->with('success', 'Panitia berhasil diperbarui');
    }

    public function destroy($id)
    {
        $panitia = Panitia::findOrFail($id);
        $panitia->delete();

        return redirect()->route('panitia.index')->with('success', 'Panitia berhasil dihapus');
    }
}
