<?php

namespace App\Http\Controllers;

use App\Models\BidangUrusan;
use Illuminate\Http\Request;

class BidangUrusanController extends Controller
{
    public function index()
    {
        $data = BidangUrusan::orderBy('bidang_urusan')->get();
        return view('admin.bidang-urusan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $cekduplikat = BidangUrusan::where('bidang_urusan', $request->bidang_urusan)->first();
        if ($cekduplikat) {
            toastr()->error('Bidang urusan sudah ada');
            return back();
        }

        $data            = new BidangUrusan();
        $data->bidang_urusan = $request->bidang_urusan;
        $data->save();

        toastr()->success('Data berhasil disimpan');
        return redirect()->route('admin.bidangUrusanIndex');
    }

    public function edit(Request $request)
    {
        $get = BidangUrusan::where('uuid', $request->get('id'))->first();

        return response()->json($get);
    }

    public function update(Request $request, $id)
    {
        $cekduplikat = BidangUrusan::where('uuid', '!=', $id)->get();
        foreach ($cekduplikat as $cek) {
            if ($cek->bidang_urusan == $request->bidang_urusan) {
                toastr()->error('Bidang urusan sudah ada');
                return back();
            }
        }

        $data                = BidangUrusan::where('uuid', $id)->first();
        $data->bidang_urusan = $request->bidang_urusan;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->route('admin.bidangUrusanIndex');
    }

    public function destroy($id)
    {
        $data = BidangUrusan::where('uuid', $id)->first();

        if ($data->jenis_data()->exists()) {
            toastr()->error('Bidang urusan tidak bisa di hapus karena telah digunakan');
            return back();
        } else {
            $data->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.bidangUrusanIndex');
    }
}
