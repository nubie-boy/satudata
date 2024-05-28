<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostPublikasiRequest extends FormRequest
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
            'judul'         => 'required',
            'tanggal_rilis' => 'required',
            'deskripsi'     => 'required',
            'foto'          => 'required|mimes:pdf|max:102400',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute tidak boleh kosong',
            'max'      => 'Ukuran file maksimal 10 MB',
            'mimes'    => 'Format file harus berupa PDF'
        ];
    }
}
