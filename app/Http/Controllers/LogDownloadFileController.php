<?php

namespace App\Http\Controllers;

use App\Exports\LogFileDownloadExport;
use App\Models\JenisData;
use App\Models\LogDownloadFile;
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

    function excel() {        
        return Excel::download(new LogFileDownloadExport, 'LogDownloadFile.xlsx');
        // $data = LogDownloadFile::orderBy('id', 'DESC')->get();
        
        // return view('admin.log-file-download.excel', compact('data'));
    }

    public function hapus($id)
    {
        $data = LogDownloadFile::whereUuid($id)->delete();

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.LogFileDownloadIndex');
    }
}
