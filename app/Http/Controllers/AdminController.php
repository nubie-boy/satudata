<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, Skpd};
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y'))->count();
        $jenis_data                     = JenisData::get();
        $skpd                           = Skpd::count();
        return view('admin.index', compact('count_data_statistik', 'jenis_data', 'count_data_statistik_tahun_ini', 'skpd'));
    }
}
