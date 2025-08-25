@extends('layout')

@section('content')
<div class="max-w-full mx-auto px-4">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Absen Peserta</h2>

    <form id="absensi-form" action="{{ route('absensi.store') }}" method="POST" class="bg-white p-6 rounded-lg shadow-md space-y-4">
        @csrf

        <div>
            <label for="kode_qr" class="block text-sm font-medium text-gray-700 mb-1">Kode QR</label>
            <input type="hidden" id="kode_qr" name="kode_qr" required readonly
                class="w-full px-4 py-2 border rounded-md bg-gray-100 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Sesi</label>
            <input type="text" value="{{ $sesi->nama_sesi }}" readonly
                class="w-full px-4 py-2 border rounded-md bg-gray-100 text-gray-700 cursor-not-allowed">
            <input type="hidden" name="sesi_id" value="{{ $sesi->id }}">
        </div>

        <button type="submit"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md text-sm font-semibold transition duration-200">
            Absen
        </button>
    </form>

    <div class="mt-6">
        <div id="qr-reader" class="w-full max-w-sm mx-auto border rounded-md bg-gray-100"></div>
    </div>
</div>
@endsection

@section('scripts')
<!-- SweetAlert CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- QR Code Scanner -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
    const qrReaderDiv = document.getElementById('qr-reader');
    const kodeQrInput = document.getElementById('kode_qr');
    const absensiForm = document.getElementById('absensi-form');

    let html5QrCode;
    let scanning = false;
    let isProcessing = false; // ← Tambahan flag

    function showMessage(msg, isError = false) {
        isProcessing = true; // ← Set saat alert muncul
        Swal.fire({
            icon: isError ? 'error' : 'success',
            title: isError ? 'Gagal' : 'Berhasil',
            text: msg,
            timer: 2000,
            showConfirmButton: false,
            didOpen: () => {
                stopScan(); // ← Hentikan pemindaian saat alert muncul
            },
            willClose: () => {
                isProcessing = false; // ← Reset flag setelah alert ditutup
            }
        });
    }

    absensiForm.addEventListener('submit', function(event) {
        event.preventDefault(); // Hindari submit manual
    });

    window.addEventListener('load', () => {
        html5QrCode = new Html5Qrcode("qr-reader");

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras && cameras.length) {
                scanning = true;
                html5QrCode.start(
                    { facingMode: "environment" },
                    {
                        fps: 10,
                        qrbox: 250
                    },
                    qrCodeMessage => {
                        if (isProcessing) return; // ← Cegah pemrosesan dobel

                        isProcessing = true; // Set agar tidak ada scan lain
                        kodeQrInput.value = qrCodeMessage;
                        showMessage("QR Code terdeteksi: " + qrCodeMessage);

                        const formData = new FormData(absensiForm);
                        fetch(absensiForm.action, {
                            method: absensiForm.method,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': formData.get('_token'),
                                'Accept': 'application/json',
                            },
                            body: formData
                        })
                        .then(response => {
                            if (response.ok) {
                                return response.json();
                            } else {
                                return response.text().then(text => {
                                    throw new Error(text || 'Gagal mengirim');
                                });
                            }
                        })
                        .then(data => {
                            showMessage(data.message || 'Absen berhasil');
                            setTimeout(() => window.location.reload(), 1000);
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            showMessage('Gagal absen: ' + error.message, true);
                        });
                    },
                    errorMessage => {
                        // Ignore scan errors
                    }
                );
            } else {
                showMessage("Kamera tidak ditemukan", true);
            }
        }).catch(err => {
            showMessage("Gagal mengakses kamera: " + err, true);
        });
    });

    function stopScan() {
        if (!scanning) return;
        html5QrCode.stop().then(() => {
            scanning = false;
            qrReaderDiv.innerHTML = '';
        }).catch(err => {
            console.warn("Gagal menghentikan kamera:", err);
        });
    }
</script>

@endsection
