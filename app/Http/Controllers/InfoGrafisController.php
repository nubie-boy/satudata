<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostInfoGrafisRequest;
use App\Models\InfoGrafis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class InfoGrafisController extends Controller
{
    public function index()
    {
        $data = InfoGrafis::latest()->get();
        return view('admin.infografis.index', compact('data'));
    }

    public function tambah()
    {
        return view('admin.infografis.tambah');
    }

    public function simpan(PostInfoGrafisRequest $request)
    { 
        if ($request->hasFile('foto')) {
            $foto      = $request->file('foto');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d');
            $ext       = $foto->getClientOriginalExtension();
            $namafile  = $name . '-' . $date . '.' . $ext;

            $simpan                = new InfoGrafis;
            $simpan->judul         = $request->judul;
            $simpan->foto          = $namafile;
            if ($simpan->save()) {
                $foto->storeAs('public/infografis', $namafile);
                toastr()->success("Data berhasil disimpan");
            }
        }
        return redirect()->route('admin.infografisIndex');
    }

    public function edit($uuid)
    {
        $data = InfoGrafis::where('uuid', $uuid)->first();
        return view('admin.infografis.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = InfoGrafis::where('uuid', $id)->first();

        if ($request->hasFile('foto')) {
            if (!empty($data->foto)) {
                $image_path  = public_path("storage/infografis/" . $data->foto);
                if (File::exists($image_path)) {
                    File::delete($image_path);
                }
            }
            $foto      = $request->file('foto');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d');
            $ext       = $foto->getClientOriginalExtension();
            $namafile  = $name . '-' . $date . '.' . $ext;
            $foto->storeAs('public/infografis', $namafile);  
        } else {
            $namafile = $request->foto_lama;
        }

        $data->judul   = $request->judul;
        $data->foto    = $namafile;
        $data->update();

        toastr()->success("Data berhasil diubah");
        return redirect()->route('admin.infografisIndex');
    }

    public function hapus($uuid)
    {
        $data       = InfoGrafis::where('uuid', $uuid)->first();

        if ($data->foto) {
            $image_path  = public_path("storage/infografis/" . $data->foto);
            File::delete($image_path);
        }

        if ($data->delete()){
            toastr()->success("Data berhasil dihapus");
        } else {
            toastr()->error("Data gagal dihapus");
        }

        return redirect()->route('admin.infografisIndex');
    }
}
