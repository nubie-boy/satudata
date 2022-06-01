<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StatistikRequest extends FormRequest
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
            'user_id'    => 'required',
            'jenis_data' => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required'         => ':attribute tidak boleh kosong!',
            'user_id.required' => 'SKPD belum dipilih',
        ];
    }
}
