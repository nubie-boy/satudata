<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostJadwalRilisStatistikRequest;
use App\Models\JadwalRilisStatistik;
use App\Models\Skpd;
use Illuminate\Http\Request;

class JadwalRilisStatistikController extends Controller
{
    public function index()
    {
        $data = JadwalRilisStatistik::latest()->get();
        return view('admin.jadwal-rilis-statistik.index', compact('data'));
    }

    public function tambah()
    {
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();

        return view('admin.jadwal-rilis-statistik.tambah', compact('skpd'));
    }

    public function simpan(PostJadwalRilisStatistikRequest $request)
    {
        $simpan = new JadwalRilisStatistik;
        $simpan->fill($request->all());

        if ($simpan->save()) {
            toastr()->success('Data Berhasil Disimpan');
            return redirect()->route('admin.jadwalRilisStatistikIndex');
        }
    }

    public function edit($id)
    {
        $data = JadwalRilisStatistik::where('uuid', $id)->first();
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();

        return view('admin.jadwal-rilis-statistik.edit', compact('data','skpd'));
    }

    public function update(PostJadwalRilisStatistikRequest $request, $id)
    {
        $data = JadwalRilisStatistik::where('uuid', $id)->first();
        $data->fill($request->all());

        if ($data->update()) {
            toastr()->success('Data Berhasil Diubah');
            return redirect()->route('admin.jadwalRilisStatistikIndex');
        }
    }

    public function hapus($id)
    {
        $data = JadwalRilisStatistik::where('uuid', $id)->first();

        if ($data) {
            $data->delete();
            toastr()->success('Data Berhasil Dihapus');
        } else {
            toastr()->error('Data Gagal Dihapus');
        }

        return redirect()->back();
    }
}
