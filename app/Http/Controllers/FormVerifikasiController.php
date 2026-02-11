<?php

namespace App\Http\Controllers;

use App\Models\FormVerifikasi;
use App\Models\FormVerifikasiRenduk;
use Illuminate\Http\Request;

class FormVerifikasiController extends Controller
{
    public function simpan($value = [])
    {
        FormVerifikasi::updateOrCreate(
            [
                'jenis_data_id'  => $value[0],
                'verifikator'    => $value[1],
            ],
        [ 
            'jenis_data_id'  => $value[0],
            'verifikator'    => $value[1],
            'jawaban_1'      => $value[2],
            'jawaban_2'      => $value[3],
            'jawaban_3'      => $value[4]
        ]);
    }

    public function simpanRenduk($value = [])
    {
        FormVerifikasiRenduk::updateOrCreate(
            [
                'renduk_id'   => $value[0],
                'verifikator' => $value[1],
            ],
        [ 
            'renduk_id'    => $value[0],
            'verifikator'  => $value[1],
            'pertanyaan'   => $value[2],
            'jawaban'      => $value[3],
        ]);
    }
}
