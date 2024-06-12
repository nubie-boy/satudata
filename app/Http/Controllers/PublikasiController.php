<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostPublikasiRequest;
use Illuminate\Http\Request;
use App\Models\Publikasi;
use App\Models\Skpd;
use Dotenv\Store\File\Reader;
use Illuminate\Support\Facades\File;

class PublikasiController extends Controller
{
    public function formatSizeUnits($bytes)
    {
        if ($bytes >= 1073741824)
        {
            $bytes = number_format($bytes / 1073741824, 2) . ' GB';
        }
        elseif ($bytes >= 1048576)
        {
            $bytes = number_format($bytes / 1048576, 2) . ' MB';
        }
        elseif ($bytes >= 1024)
        {
            $bytes = number_format($bytes / 1024, 2) . ' KB';
        }
        elseif ($bytes > 1)
        {
            $bytes = $bytes . ' bytes';
        }
        elseif ($bytes == 1)
        {
            $bytes = $bytes . ' byte';
        }
        else
        {
            $bytes = '0 bytes';
        }

        return $bytes;
    }

    public function index()
    {
        $data = Publikasi::latest()->get();
        return view('admin.publikasi.index', compact('data'));
    }

    public function tambah()
    {
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();
        return view('admin.publikasi.tambah', compact('skpd'));
    }

    public function simpan(PostPublikasiRequest $request)
    { 
        if ($request->hasFile('foto')) {
            $foto      = $request->file('foto');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d H:i:s');
            $ext       = $foto->getClientOriginalExtension();
            $size      = $this->formatSizeUnits($foto->getSize());
            $namafile  = $name . '-' . $date . '.' . $ext;

            $simpan                = new Publikasi;
            $simpan->judul         = $request->judul;
            $simpan->skpd_id       = $request->skpd_id;
            $simpan->tanggal_rilis = $request->tanggal_rilis;
            $simpan->ukuran_file   = $size;
            $simpan->deskripsi     = $request->deskripsi;
            $simpan->file          = $namafile;
            $simpan->save();
            $foto->storeAs('public/publikasi', $namafile);

            toastr()->success("Data berhasil disimpan");
        }
        return redirect()->route('admin.publikasiIndex');
    }

    public function edit($uuid)
    {
        $data = Publikasi::where('uuid', $uuid)->first();
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();
        return view('admin.publikasi.edit', compact('data', 'skpd'));
    }

    public function update(Request $request, $id)
    {
        $data = Publikasi::where('uuid', $id)->first();
        $foto_lama = $data->file;

        if ($request->hasFile('foto')) {
            if (!empty($data->file)) {
                $image_path  = public_path("storage/publikasi/" . $data->file);
                if (File::exists($image_path)) {
                    File::delete($image_path);
                }
            }
            $foto      = $request->file('foto');
            $getname   = $foto->getClientOriginalName();
            $fetch     = explode('.', $getname);
            $name      = $fetch[0];
            $date      = date('Y-m-d H:i:s');
            $ext       = $foto->getClientOriginalExtension();
            $size      = $this->formatSizeUnits($foto->getSize());
            $namafile  = $name . '-' . $date . '.' . $ext;
            $foto->storeAs('public/publikasi', $namafile);  
        } else {
            $namafile = $foto_lama;
            $size     = $data->ukuran_file;
        }

        $data->judul         = $request->judul;
        $data->skpd_id       = $request->skpd_id;
        $data->tanggal_rilis = $request->tanggal_rilis;
        $data->ukuran_file   = $size;
        $data->deskripsi     = $request->deskripsi;
        $data->file          = $namafile;
        $data->update();

        toastr()->success("Data berhasil diubah");
        return redirect()->route('admin.publikasiIndex');
    }

    public function hapus($uuid)
    {
        $data       = Publikasi::where('uuid', $uuid)->first();

        if ($data->file) {
            $image_path  = public_path("storage/publikasi/" . $data->file);
            File::delete($image_path);
        }

        if ($data->delete()){
            toastr()->success("Data berhasil dihapus");
        } else {
            toastr()->error("Data gagal dihapus");
        }

        return redirect()->route('admin.publikasiIndex');
    }
}
