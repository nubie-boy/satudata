<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AkunRequest extends FormRequest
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
            'required'   => ':attribute Tidak Boleh Kosong!',
            'alpha_dash' => 'Username Tidak Boleh Menggunakan Karakter Spasi'
        ];
    }
}
