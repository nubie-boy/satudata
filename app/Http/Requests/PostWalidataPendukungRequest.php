<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostWalidataPendukungRequest extends FormRequest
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
            'username' => 'required|alpha_dash',
        ];
    }

    public function messages()
    {
        return [
            'required'           => ':attribute tidak boleh kosong!',
            'alpha_dash'         => 'Username Tidak Boleh Menggunakan Karakter Spasi'
        ];
    }
}
