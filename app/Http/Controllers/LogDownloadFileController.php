<?php

namespace App\Http\Controllers;

use App\Models\JenisData;
use App\Models\LogDownloadFile;
use Illuminate\Http\Request;

class LogDownloadFileController extends Controller
{
    public function index()
    {
        $raw = LogDownloadFile::orderBy('id', 'DESC')->get();

        $data = $raw->map(function($item) {
            $jenis_data = JenisData::where('jenis_data', $item->jenis_data)->first();
            if ($jenis_data) {
                $item->jenis_data_uuid = $jenis_data->uuid;
            } else {
                $item->jenis_data_uuid = null;
            }
            return $item;
        });

        return view('admin.log-file-download.index', compact('data'));
    }

    public function hapus($id)
    {
        $data = LogDownloadFile::whereUuid($id)->delete();

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.LogFileDownloadIndex');
    }
}
