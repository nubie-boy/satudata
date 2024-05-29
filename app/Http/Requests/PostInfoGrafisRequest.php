<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostInfoGrafisRequest extends FormRequest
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
            'foto'          => 'required|mimes:jpg,png|max:15360',
        ];
    }

    public function messages()
    {
        return [
            'required'      => ':attribute tidak boleh kosong',
            'foto.required' => 'File tidak boleh kosong',
            'foto.max'      => 'Ukuran file maksimal 15 MB',
            'foto.mimes'    => 'Format file harus JPG atau PNG'
        ];
    }
}
