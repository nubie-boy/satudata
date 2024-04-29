<?php

namespace App\Http\Controllers;

use App\Models\LogDownloadFile;
use Illuminate\Http\Request;

class LogDownloadFileController extends Controller
{
    public function index()
    {
        $data = LogDownloadFile::orderBy('id', 'DESC')->get();
        return view('admin.log-file-download.index', compact('data'));
    }
}
