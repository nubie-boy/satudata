<?php

namespace App\Http\Controllers;

use App\Models\DataAttribute;
use App\Models\DefinisiOperasional;
use Illuminate\Http\Request;

class DefinisiOperasionalController extends Controller
{
    public function simpan(Request $request, $jenis_data_id)
    {
        $cekduplikat = DefinisiOperasional::where('variabel', $request->variabel)->where('definisi_operasional', $request->definisi_operasional)->where('jenis_data_id', $jenis_data_id)->first();
        if ($cekduplikat) {
            toastr()->error('Data sudah ada');
            return redirect()->back()->with('def_focus', true);
        }

        $data = new DefinisiOperasional;
        $data->fill($request->all());
        $data->jenis_data_id = $jenis_data_id;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->back()->with('def_focus', true);
    }

    public function edit(Request $request)
    {
        $json = DefinisiOperasional::where('uuid', $request->get('id'))->first();

        return response()->json($json);
    }

    public function update(Request $request, $uuid)
    {
        // $cekduplikat = DefinisiOperasional::where('variabel', $request->variabel)->where('definisi_operasional', $request->definisi_operasional)->where('jenis_data_id', $jenis_data_id)->where('uuid', '!=', $uuid)->first();
        // if ($cekduplikat) {
        //     toastr()->error('Data sudah ada');
        //     return redirect()->back()->with('def_focus', true);
        // }

        $data = DefinisiOperasional::where('uuid', $uuid)->first();

        if ($request->attribute_id) {
            $attribute_id = $request->attribute_id;
        } else {
            $get = DataAttribute::where('jenis_data_id', $data->jenis_data_id)->where('nama_attribute', $request->variabel)->first();
            $attribute_id = $get->id;        
        }

        // dd($attribute_id);

        // $data->fill($request->all());
        $data->attribute_id         = $attribute_id;
        $data->variabel             = $request->variabel;
        $data->definisi_operasional = $request->definisi_operasional;
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->back()->with('def_focus', true);
    }

    public function hapus($uuid)
    {
        $data = DefinisiOperasional::whereUuid($uuid)->delete();

        toastr()->success('Data berhasil dihapus');
        return redirect()->back()->with('def_focus', true);
    }
}
