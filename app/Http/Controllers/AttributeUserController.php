<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, DataAttribute};

class AttributeUserController extends Controller
{
    public function index($id)
    {
        $jenis_data = JenisData::whereUuid($id)->first();
        $data = DataAttribute::where('jenis_data_id', $jenis_data->id)->get();
        return view('user.attribute.index', compact('data', 'jenis_data'));
    }

    public function simpan(Request $request, $jenis_data_id)
    {
        $cekduplikat = DataAttribute::where('nama_attribute', $request->nama_attribute)->where('jenis_data_id', $jenis_data_id)->first();
        if ($cekduplikat) {
            toastr()->error('Data attribute sudah ada');
            return back();
        }

        $data = new DataAttribute;
        $data->fill($request->all());
        $data->jenis_data_id = $jenis_data_id;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return back();
    }

    public function edit(Request $request)
    {
        $get = DataAttribute::where('uuid', $request->get('id'))->first();

        return response()->json($get);
    }

    public function update(Request $request, $id)
    {
        $cekduplikat = DataAttribute::where('uuid', '!=', $id)->where('nama_attribute', $request->nama_attribute)->where('jenis_data_id', $request->jenis_data_id)->first();
        if ($cekduplikat) {
            toastr()->error('Data attribute sudah ada');
            return back();
        }

        $data = DataAttribute::whereUuid($id)->first();
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return back();
    }

    public function hapus($id)
    {
        $data = DataAttribute::whereUuid($id)->delete();

        if ($data->attribute_detail()->exists()) {
            toastr()->error('Data attribute tidak bisa di hapus karena telah digunakan');
            return back();
        } else {
            $data->delete();
        }

        toastr()->success('Data berhasil dihapus');
        return back();
    }
}
