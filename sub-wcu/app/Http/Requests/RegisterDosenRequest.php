<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterDosenRequest extends FormRequest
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
    public function rules()
    {
        return [
            'nidn' => 'required|unique:tb_dosen,nidn',
            'nama' => 'required',
            'foto' => 'required',
            'email' => [
                        'required',
                        'email',
                        'unique:tb_dosen,email',
                        function ($attribute, $value, $fail) {
                            if (!str_ends_with($value, '@unand.ac.id')) {
                                $fail('Email harus menggunakan domain @unand.ac.id.');
                            }
                        },
                        ],
            'password' => 'required|min:8',
            'id_fakultas' => 'required',
            'id_jurusan' => 'required',

        ];
    }
    public function messages():array
    {
        return [
            'nidn.required' => 'NIDN tidak boleh kosong!',
            'nidn.unique' => 'NIDN telah terdaftar',
            'nama.required' => 'Nama Lengkap tidak boleh kosong!',
            'foto.required' => 'Foto tidak boleh kosong!',
            'email.email' => 'Pastikan email yang di masukkan!',
            'email.required' => 'Email tidak boleh kosong!',
            'email.unique' => 'Email telah terdaftar',
            'email.custom_domain' => 'Email harus menggunakan domain @unand.ac.id.',
            'password.required' => 'Password tidak boleh kosong!',
            'password.min' => 'Minimal password harus 8 charakter!',
            'id_fakultas.required' => 'Fakultas Wajib dipilih!',
            'id_jurusan.required' => 'Jurusan Wajib dipilih!',

        ];
    }
}
