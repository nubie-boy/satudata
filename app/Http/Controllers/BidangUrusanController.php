<?php

namespace App\Http\Controllers;

use App\Models\BidangUrusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class BidangUrusanController extends Controller
{
    public function index()
    {
        $data = BidangUrusan::latest()->get();
        return view('admin.bidang-urusan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $cekduplikat = BidangUrusan::where('bidang_urusan', $request->bidang_urusan)->first();
        if ($cekduplikat) {
            toastr()->error('Bidang urusan sudah ada');
            return back();
        }

        if ($request->hasFile('icon')) {
            $foto      = $request->file('icon');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d');
            $ext       = $foto->getClientOriginalExtension();
            $namafile  = $name . '-' . $date . '.' . $ext;
        }

        $data                = new BidangUrusan();
        $data->bidang_urusan = $request->bidang_urusan;
        $data->icon          = $namafile;
        
        if ($data->save()) {
            $foto->storeAs('public/tema', $namafile);
            toastr()->success('Data berhasil disimpan');
        } else {
            toastr()->error('Data gagal disimpan');
        }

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

        $data = BidangUrusan::where('uuid', $id)->first();

        if ($request->hasFile('icon')) {
            if (!empty($data->icon)) {
                $image_path  = public_path("storage/tema/" . $data->icon);
                if (File::exists($image_path)) {
                    File::delete($image_path);
                }
            }
            $foto      = $request->file('icon');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d');
            $ext       = $foto->getClientOriginalExtension();
            $namafile  = $name . '-' . $date . '.' . $ext;
            $foto->storeAs('public/tema', $namafile);  
        } else {
            $namafile = $request->icon_lama;
        }

        $data->bidang_urusan = $request->bidang_urusan;
        $data->icon          = $namafile;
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
        }

        if ($data->icon) {
            $image_path  = public_path("storage/tema/" . $data->icon);
            if (File::delete($image_path)) {
                $data->delete();
            }
        }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.bidangUrusanIndex');
    }
}
