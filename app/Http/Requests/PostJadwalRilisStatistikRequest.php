<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PostJadwalRilisStatistikRequest extends FormRequest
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
            'kegiatan_statistik_sektoral' => 'required',
            'nama_skpd'                   => 'required',
            'frekuensi_penyelenggaraan'   => 'required',
            'no_rekomendasi_statistik'    => 'required',
            'tanggal_rilis'               => 'required',
        ];
    }

    public function messages()
    {
        return [
            'required'           => ':attribute tidak boleh kosong!',
        ];
    }
}
