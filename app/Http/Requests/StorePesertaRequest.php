<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePesertaRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pesertas,email'
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
?>