<?php

use App\Http\Controllers\Api\AbsensiController;
use App\Http\Controllers\SesiController;
use App\Models\Absensi;
use App\Models\Sesi;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\PanitiaController;

Route::post('/absensi', [AbsensiController::class, 'absen'])->name('absensi.store');


use App\Http\Controllers\Api\PesertaController;

// Panitia routes
Route::get('/panitia', [PanitiaController::class, 'index'])->name('panitia.index');
Route::get('/panitia/create', [PanitiaController::class, 'create'])->name('panitia.create');
Route::post('/panitia', [PanitiaController::class, 'storeWeb'])->name('panitia.storeWeb');
Route::get('/panitia/{id}/edit', [PanitiaController::class, 'edit'])->name('panitia.edit');
Route::put('/panitia/{id}', [PanitiaController::class, 'update'])->name('panitia.update');
Route::delete('/panitia/{id}', [PanitiaController::class, 'destroy'])->name('panitia.destroy');

// Tampilkan form peserta
Route::get('/peserta/form', function () {
    return view('peserta.form');
})->name('peserta.form');

// Tampilkan daftar peserta umum
Route::get('/', [PesertaController::class, 'index'])->name('peserta.index');
Route::get('/list-peserta', [PesertaController::class, 'listpeserta'])->name('peserta.peserta');

// Simpan peserta & generate QR
Route::post('/peserta', [PesertaController::class, 'storeWeb'])->name('peserta.store'); 

// Edit peserta
Route::get('/peserta/{id}/edit', [PesertaController::class, 'edit'])->name('peserta.edit');
Route::put('/peserta/{id}', [PesertaController::class, 'update'])->name('peserta.update');
Route::delete('/peserta/{id}', [PesertaController::class, 'destroy'])->name('peserta.destroy');

// Tampilkan form absensi untuk sesi tertentu
Route::get('/absensi/{sesi_id}', function ($sesi_id) {
    $sesi = Sesi::findOrFail($sesi_id);
    return view('absensi.form', compact('sesi'));
})->name('absensi.form');

// Simpan absensi manual
Route::post('/absensi', [AbsensiController::class, 'absen'])->name('absensi.store');

Route::get('/peserta', function () {
    return view('peserta.form');
})->name('peserta.form');


// Tampilkan semua sesi & form tambah
Route::get('/sesi', function () {
    $sesis = Sesi::all();
    return view('sesi.index', compact('sesis'));
})->name('sesi.index');

// Simpan sesi
use Carbon\Carbon;

Route::post('/sesi', function (Illuminate\Http\Request $request) {
    $request->validate([
        'nama_sesi' => 'required|string',
        'waktu_mulai' => 'required|date',
        'waktu_selesai' => 'required|date|after:waktu_mulai',
    ]);

    $data = $request->only(['nama_sesi', 'waktu_mulai', 'waktu_selesai']);
    $data['waktu_mulai'] = Carbon::parse($data['waktu_mulai'])->format('Y-m-d H:i:s');
    $data['waktu_selesai'] = Carbon::parse($data['waktu_selesai'])->format('Y-m-d H:i:s');

    Sesi::create($data);
    return redirect()->route('sesi.index');
})->name('sesi.store');

// Edit sesi
Route::get('/sesi/{id}/edit', [App\Http\Controllers\Api\SesiController::class, 'edit'])->name('sesi.edit');
Route::put('/sesi/{id}', [App\Http\Controllers\Api\SesiController::class, 'update'])->name('sesi.update');
Route::delete('/sesi/{id}', [App\Http\Controllers\Api\SesiController::class, 'destroy'])->name('sesi.destroy');


// Tampilkan daftar peserta dan kehadiran dalam sesi

use App\Http\Controllers\SesiExportController;

Route::get('/sesi/{id}/peserta', function ($id) {
    $sesi = App\Models\Sesi::findOrFail($id);
    $pesertas = App\Models\Peserta::all();

    // Ambil absensi peserta untuk sesi ini
    $absensiPesertaIds = Absensi::where('sesi_id', $id)->pluck('peserta_id')->toArray();

    // Ambil absensi peserta dengan waktu absen untuk sesi ini
    $absensiRecords = Absensi::where('sesi_id', $id)->get();

    // Ambil waktu absen peserta untuk sesi ini, keyed by peserta_id
    $absensiWaktu = $absensiRecords
        ->mapWithKeys(function ($item) {
            return [$item->peserta_id => \Illuminate\Support\Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
        });

    // Hitung peserta yang terlambat (waktu_absen > waktu_mulai sesi + 10 menit grace period)
    $absensiTerlambat = $absensiRecords->mapWithKeys(function ($item) use ($sesi) {
        $waktuAbsen = \Illuminate\Support\Carbon::parse($item->waktu_absen);
        $waktuMulai = \Illuminate\Support\Carbon::parse($sesi->waktu_mulai);
        $lateThreshold = $waktuMulai->copy()->addMinutes(10);
        return [$item->peserta_id => $waktuAbsen->gt($lateThreshold)];
    });

    // Hitung jumlah peserta
 $totalPeserta = $pesertas->count();
$jumlahTepatWaktu = 0;
$jumlahTerlambat = 0;
$jumlahTidakHadir = 0;

foreach ($pesertas as $peserta) {
    if (in_array($peserta->id, $absensiPesertaIds)) {
        $isLate = $absensiTerlambat[$peserta->id] ?? false;
        if ($isLate) {
            $jumlahTerlambat++;
        } else {
            $jumlahTepatWaktu++;
        }
    } else {
        $jumlahTidakHadir++;
    }
}

// Hitung persentase berdasarkan total peserta
$persentaseTepatWaktu = $totalPeserta > 0 ? round(($jumlahTepatWaktu / $totalPeserta) * 100, 2) : 0;
$persentaseTerlambat = $totalPeserta > 0 ? round(($jumlahTerlambat / $totalPeserta) * 100, 2) : 0;
$persentaseTidakHadir = $totalPeserta > 0 ? round(($jumlahTidakHadir / $totalPeserta) * 100, 2) : 0;


    return view('sesi.peserta', compact('sesi', 'pesertas', 'absensiPesertaIds', 'absensiWaktu', 'absensiTerlambat', 'persentaseTepatWaktu', 'persentaseTerlambat', 'persentaseTidakHadir'));
})->name('sesi.peserta');

Route::get('/sesi/{id}/peserta/export', [SesiExportController::class, 'export'])->name('sesi.peserta.export');

Route::get('/sesi/{id}/panitia', function ($id) {
    $sesi = App\Models\Sesi::findOrFail($id);
    $panitias = App\Models\Panitia::all();

    // Ambil absensi panitia untuk sesi ini
    $absensiPanitiaIds = Absensi::where('sesi_id', $id)->pluck('panitia_id')->toArray();

    // Ambil absensi panitia dengan waktu absen untuk sesi ini, keyed by panitia_id
    $absensiRecords = Absensi::where('sesi_id', $id)->get();

    // Ambil waktu absen panitia untuk sesi ini, keyed by panitia_id
    $absensiWaktu = $absensiRecords
        ->mapWithKeys(function ($item) {
            return [$item->panitia_id => \Illuminate\Support\Carbon::parse($item->waktu_absen)->translatedFormat('H:i, d M Y')];
        });

    // Hitung panitia yang terlambat (waktu_absen > waktu_mulai sesi)
    $absensiTerlambat = $absensiRecords->mapWithKeys(function ($item) use ($sesi) {
        $waktuAbsen = \Illuminate\Support\Carbon::parse($item->waktu_absen);
        $waktuMulai = \Illuminate\Support\Carbon::parse($sesi->waktu_mulai);
        $lateThreshold = $waktuMulai->copy()->addMinutes(20);
        return [$item->panitia_id => $waktuAbsen->gt($lateThreshold)];
    });

    // Hitung jumlah panitia
    $totalPanitia = $panitias->count();

    // Hitung jumlah hadir, terlambat, dan tidak hadir
    $jumlahHadir = count(array_filter($absensiPanitiaIds, function ($id) use ($absensiTerlambat) {
        return !($absensiTerlambat[$id] ?? false);
    }));
    $jumlahTerlambat = count(array_filter($absensiPanitiaIds, function ($id) use ($absensiTerlambat) {
        return $absensiTerlambat[$id] ?? false;
    }));
    $jumlahTidakHadir = $totalPanitia - count($absensiPanitiaIds);

    // Hitung persentase
    $persentaseHadir = $totalPanitia > 0 ? round(($jumlahHadir / $totalPanitia) * 100, 2) : 0;
    $persentaseTerlambat = $totalPanitia > 0 ? round(($jumlahTerlambat / $totalPanitia) * 100, 2) : 0;
    $persentaseTidakHadir = $totalPanitia > 0 ? round(($jumlahTidakHadir / $totalPanitia) * 100, 2) : 0;

    return view('sesi.panitia', compact('sesi', 'panitias', 'absensiPanitiaIds', 'absensiWaktu', 'absensiTerlambat', 'persentaseHadir', 'persentaseTerlambat', 'persentaseTidakHadir'));
})->name('sesi.panitia');
