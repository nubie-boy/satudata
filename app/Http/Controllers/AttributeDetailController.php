<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AttributeDetail;
use App\Models\DataStatistik;

class AttributeDetailController extends Controller
{
    public function simpan(Request $request, $attribute_id)
    {
        $cekduplikat = AttributeDetail::where('attribute_id', $attribute_id)->where('detail_attribute', $request->detail_attribute)->first();
        if ($cekduplikat) {
            toastr()->error('Data detail attribute sudah ada');
            return back();
        }

        $data = new AttributeDetail;
        $data->fill($request->all());
        $data->attribute_id = $attribute_id;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return back();
    }

    public function edit(Request $request)
    {
        $get = AttributeDetail::where('uuid', $request->get('id'))->first();

        return response()->json($get);
    }

    public function update(Request $request, $id, $attribute_id)
    {
        $cekduplikat = AttributeDetail::where('uuid', '!=', $id)->where('attribute_id', $attribute_id)->where('detail_attribute', $request->detail_attribute)->first();
        if ($cekduplikat) {
            toastr()->error('Data detail attribute sudah ada');
            return back();
        }

        $data = AttributeDetail::whereUuid($id)->first();
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return back();
    }

    public function hapus($id)
    {
        $data = AttributeDetail::whereUuid($id)->first();

        $stat  = DataStatistik::where('attribute_detail_id', $data->id)->get();
            
        if ($stat->count() > 0) {
            
            $stat->map(function ($item) {
                $item->delete();
            });

        }

        $data->delete();

        toastr()->success('Data berhasil dihapus');
        return back();
    }
}
