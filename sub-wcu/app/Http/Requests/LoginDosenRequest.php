<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginDosenRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules():array
    {
        return [
            'nidn' => 'required|exists:tb_dosen,nidn',
            'password' => 'required|min:8'
        ];
    }

    public function messages():array
    {
        return [
            'nidn.required' => 'NIDN tidak boleh kosong!',
            'password.required' => 'Password tidak boleh kosong!',
            'password.min' => 'Minimal password harus 8 charakter!'
        ];
    }
}
