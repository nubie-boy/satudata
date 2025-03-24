<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use App\Models\LogDownloadFile;

class LogFileDownloadExport implements FromView
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function view(): View
    {
        $data = LogDownloadFile::orderBy('id', 'DESC')->get();

        return view('admin.log-file-download.excel', compact('data'));
    }
}
