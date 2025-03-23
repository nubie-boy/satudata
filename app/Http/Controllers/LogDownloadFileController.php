<?php

namespace App\Http\Controllers;

use App\Exports\DataStatistikExport;
use App\Models\JenisData;
use App\Models\LogDownloadFile;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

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

    function download_excel($id) {
        $jenis_data = JenisData::where('uuid', $id)->first();
        
        return Excel::download(new DataStatistikExport, $jenis_data->jenis_data . '.xlsx');
    }

    // public function get_excel($jenis_data_id)
    // {
    //     $jenis_data = JenisData::where('uuid', $jenis_data_id)->first();

    //     return Excel::download(new DataStatistikExport, $jenis_data->jenis_data . '.xlsx');
    // }

    public function hapus($id)
    {
        $data = LogDownloadFile::whereUuid($id)->delete();

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.LogFileDownloadIndex');
    }
}
