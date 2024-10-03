<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function notif($value = [])
    {
        $data = new Notifikasi;
        $data->uuid_jenis_data = $value[0];
        $data->dari            = $value[1];
        $data->user_id         = $value[2];
        $data->keterangan      = $value[3];

        if ($data->save()) {
            return true;
        } else {
            return false;
        }
    }

    public function update_status_baca($id, $user_id)
    {
        $data = Notifikasi::where('uuid_jenis_data', $id)->where('user_id', $user_id)->latest()->first();
        if ($data->status_baca == 0) {
            $data->status_baca = 1;
            $data->update();
        }
        return true;
    }
}
