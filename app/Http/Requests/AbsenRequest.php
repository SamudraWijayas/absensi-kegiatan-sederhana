<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AbsenRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'kode_qr' => 'required|string',
            'sesi_id' => 'required|exists:sesis,id'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
?>