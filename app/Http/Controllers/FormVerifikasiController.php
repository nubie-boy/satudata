<?php

namespace App\Http\Controllers;

use App\Models\FormVerifikasi;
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
            'jawaban_3'      => $value[4],
            'jawaban_4'      => $value[5],
            'jawaban_5'      => $value[6],
            'jawaban_6'      => $value[7],
        ]);

        // $data = new FormVerifikasi;
        // $data->jenis_data_id      = $value[0];
        // $data->verifikator        = $value[1];
        // $data->jawaban_1          = $value[2];
        // $data->jawaban_2          = $value[3];
        // $data->jawaban_3          = $value[4];
        // $data->jawaban_4          = $value[5];
        // $data->jawaban_5          = $value[6];
        // $data->jawaban_6          = $value[7];

        // if ($data->save()) {
        //     return true;
        // } else {
        //     return false;
        // }
    }
}
