<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{DataAttribute, DataStatistik, DefinisiOperasional, JenisData};

class AttributeController extends Controller
{
    public function index($id)
    {
        $jenis_data = JenisData::whereUuid($id)->first();
        $data = DataAttribute::where('jenis_data_id', $jenis_data->id)->get();
        return view('admin.attribute.index', compact('data', 'jenis_data'));
    }

    public function simpan(Request $request, $jenis_data_id)
    {
        $cekduplikat = DataAttribute::where('nama_attribute', $request->nama_attribute)->where('jenis_data_id', $jenis_data_id)->first();
        if ($cekduplikat) {
            toastr()->error('Data attribute sudah ada');
            return back();
        }

        if ($request->tipe_data == 'kecamatan') {
            $data1 = new DataAttribute;
            $data1->fill($request->all());
            $data1->nama_attribute = 'Kode Wilayah Kecamatan';
            $data1->tipe_data = 'text';
            $data1->jenis_data_id = $jenis_data_id;

            if ($data1->save()) {
                // SIMPAN KE TABEL DEFINISI OPERASIONAL
                $defop                       = new DefinisiOperasional;
                $defop->jenis_data_id        = $jenis_data_id;
                $defop->variabel             = $data1->nama_attribute;
                $defop->definisi_operasional = "";
                $defop->save();
            }
        } elseif ($request->tipe_data == 'kelurahan') {
            $arr = ['Kode Wilayah Kecamatan', 'Kecamatan', 'Kode Wilayah Kelurahan'];
            foreach ($arr as $item) {
                $data1 = new DataAttribute;
                $data1->fill($request->all());
                $data1->nama_attribute = $item;
                $data1->tipe_data = 'text';
                $data1->jenis_data_id = $jenis_data_id;

                if ($data1->save()) {
                    // SIMPAN KE TABEL DEFINISI OPERASIONAL
                    $defop                       = new DefinisiOperasional;
                    $defop->jenis_data_id        = $jenis_data_id;
                    $defop->variabel             = $item;
                    $defop->definisi_operasional = "";
                    $defop->save();
                }
            }
        }

        $data = new DataAttribute;
        $data->fill($request->all());
        $data->jenis_data_id = $jenis_data_id;
        
        if ($data->save()) {
            // SIMPAN KE TABEL DEFINISI OPERASIONAL
            $defop                       = new DefinisiOperasional;
            $defop->jenis_data_id        = $jenis_data_id;
            $defop->variabel             = $request->nama_attribute;
            $defop->definisi_operasional = "";
            $defop->save();
        }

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

        if ($data->update()) {
            // UPDATE KE TABEL DEFINISI OPERASIONAL
            $defop           = DefinisiOperasional::where('jenis_data_id', $request->jenis_data_id)->where('variabel', $request->nama_attribute)->first();

            if ($defop) {
                $defop->variabel = $request->nama_attribute;
                $defop->update();
            }
        }

        toastr()->success('Data Berhasil Diubah');
        return back();
    }

    public function hapus($id)
    {
        $data  = DataAttribute::whereUuid($id)->first();
        $stat  = DataStatistik::where('attribute_id', $data->id)->get();
        $defop = DefinisiOperasional::where('jenis_data_id', $data->jenis_data_id)->where('variabel', $data->nama_attribute)->first();
            
        if ($stat->count() > 0) {
            
            $stat->map(function ($item) {
                $item->delete();
            });

            }

        if ($defop && $defop->count() > 0) {
            $defop->delete();
        }
        
        $data->delete();
        // $cek = DataStatistik::where('jenis_data_id', $data->jenis_data->id)->where('attribute_id', $data->id)->first();

        // if ($cek) {
        //     toastr()->error('Data attribute tidak bisa di hapus karena telah digunakan');
        //     return back();
        // } else {
        //     $stat = DataStatistik::where('attribute_id', $data->id)->get();
            
        //     if ($stat->count() > 0) {
                
        //         $stat->map(function ($item) {
        //             $item->delete();
        //         });

        //         }
        //     $data->delete();
        // }

        toastr()->success('Data berhasil dihapus');
        return back();
    }
}
