<?php

namespace App\Helpers;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrHelper
{
    public static function generateBase64($kode)
    {
        return base64_encode(QrCode::format('png')->size(200)->generate($kode));
    }

    public static function saveToPublic($kode)
    {
        $qrCode = QrCode::format('png')->size(200)->generate($kode);
        $filePath = public_path('qr/' . $kode . '.png');

        if (!file_exists(dirname($filePath))) {
            mkdir(dirname($filePath), 0755, true);
        }

        file_put_contents($filePath, $qrCode);
        return 'qr/' . $kode . '.png';
    }
}
