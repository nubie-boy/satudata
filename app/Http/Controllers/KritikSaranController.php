<?php

namespace App\Http\Controllers;

use App\Models\KritikSaran;
use Illuminate\Http\Request;

class KritikSaranController extends Controller
{
    public function index()
    {
        $data = KritikSaran::orderBy('id', 'DESC')->get();
        return view('admin.kritik-saran.index', compact('data'));
    }

    public function hapus($id)
    {
        $data = KritikSaran::where('id', $id)->delete();

        toastr()->success("Data berhasil dihapus");
        return redirect()->route('admin.kritikSaranIndex');
    }
}
