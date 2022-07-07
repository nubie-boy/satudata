<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{DataStatistik, JenisData};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DataStatistikController extends Controller
{
    public function index($jenis_data_id)
    {
        $jenis_data = JenisData::where('uuid', $jenis_data_id)->first();

        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input) as input"))->where('jenis_data_id', $jenis_data->id)
            ->groupBy('kode_input')
            ->get()
            ->map(function ($row) {
                $result = explode(',', $row->input);
                foreach ($result as $item) {
                    [$key, $value] = $item;
                    $row->{$key} = $value;
                }
                return collect($row);
            });

        $getsum = DataStatistik::select('attribute_detail_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_detail_id')
            ->get()
            ->map(function ($item, $key) {
                $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_detail_id = '$item->attribute_detail_id' AND input REGEXP '^-?[0-9]+$' GROUP BY kode_input AND attribute_detail_id");

                $data = DataStatistik::hydrate($coba);
                if (count($data) > 0) {
                    $get = $data->map(function ($row) {
                        // $getjml = $row->map(function ($jml) {
                        //     return $jml;
                        // });
                        return $row->jumlah;
                    });

                    // foreach ($coba as $row) {
                    //     foreach ($row as $val) {
                    //         $get[] = $val;
                    //     }
                    // }
                } else {
                    $get = NULL;
                }
                return $get;
            });

        $sum = $getsum->map(function ($item) {
            if ($item != null) {
                return $item[0];
            } else {
                return '-';
            }
        });

        // simpan by mysql
        // "SELECT SUM(input) as jumlah FROM data_statistik WHERE jenis_data_id = 2 AND attribute_detail_id = 4 AND input REGEXP '^-?[0-9]+$' GROUP BY kode_input AND attribute_detail_id"

        // dd($getsum);

        return view('admin.data-statistik.index', compact('jenis_data', 'result', 'sum'));
    }

    public function tambah($jenis_data_id)
    {
        $jenis_data = JenisData::with('data_attribute')->where('uuid', $jenis_data_id)->first();
        return view('admin.data-statistik.tambah', compact('jenis_data'));
    }

    public function simpan(Request $request, $jenis_data_id)
    {
        $kode_input = Str::random(10);

        foreach ($request->all()['attribute_id'] as $key1 => $att) {
            foreach ($request->all()['attribute_detail_id'] as $key2 => $att_detail) {
                foreach ($request->all()['input'] as $key3 => $input) {
                    if (($key1 == $key2) && ($key2 == $key3)) {
                        $d[] = [$jenis_data_id, $att, $att_detail, $input, $kode_input];
                    }
                }
            }
        }

        foreach ($d as $item) {
            $data                      = new DataStatistik;
            $data->jenis_data_id       = $item[0];
            $data->attribute_id        = $item[1];
            $data->attribute_detail_id = $item[2];
            $data->input               = $item[3];
            $data->kode_input          = $item[4];
            $data->save();
        }


        $jenis_data = JenisData::where('id', $jenis_data_id)->first();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.data_statistik', $jenis_data->uuid);
    }

    public function edit($uuid, $kode_input)
    {
        $jenis_data = JenisData::with('data_attribute')->where('uuid', $uuid)->first();
        $statistik  = DataStatistik::with('attribute')->with('attribute_detail')->where('kode_input', $kode_input)->get();

        $data = $statistik->map(function ($item) {
            // return collect([
            //     "id" => $item->id,
            //     "nama_field" => $item->attribute->nama_attribute,
            //     "detail_field" => $item->attribute_detail_id,
            //     "input" => $item->input,
            //     "kode_input" => $item->kode_input,
            //     "attribute_detail" => $item->attribute->attribute_detail
            // ]);
            return $item;
        });

        // dd($data);

        return view('admin.data-statistik.edit', compact('jenis_data', 'data', 'kode_input'));
    }

    public function update(Request $request, $uuid, $kode_input)
    {
        $input = $request->input;
        $data = DataStatistik::where('kode_input', $kode_input)->get();
        $get = $data->map(function ($item, $key) use ($input) {
            $item->input = $input[$key];
            $item->update();
        });

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.data_statistik', $uuid);
    }

    public function hapus($id)
    {
        DataStatistik::where('kode_input', $id)->delete();

        // if ($data->attribute_detail()->exists()) {
        // toastr()->error('Data attribute tidak bisa di hapus karena telah digunakan');
        // return back();
        // } else {
        // $data->delete();
        // }

        toastr()->success('Data berhasil dihapus');
        return back();
    }
}
