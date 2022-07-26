<?php

namespace App\Http\Controllers;

use App\Models\AttributeDetail;
use App\Models\DataStatistik;
use App\Models\Grafik;
use Illuminate\Http\Request;
use App\Models\JenisData;
use App\Models\Skpd;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        $jenis_data                     = JenisData::all();
        $count_data_statistik           = JenisData::count();
        $skpd                           = Skpd::count();
        $data_skpd                      = Skpd::get()->take(6);
        return view('index', compact('jenis_data', 'count_data_statistik', 'skpd', 'data_skpd'));
    }

    public function skpd($uuid)
    {
        $skpd       = Skpd::where('uuid', $uuid)->first();
        $jenis_data = JenisData::where('skpd_id', $skpd->id)->get();
        return view('data-skpd', compact('skpd', 'jenis_data'));
    }

    // public function fetch_data(Request $request)
    // {
    //     if ($request->ajax()) {
    //         $data_skpd = Skpd::paginate(1);

    //         return view('pagination', compact('data_skpd'))->render();
    //     }
    // }

    public function data_statistik($uuid)
    {
        $jenis_data     = JenisData::where('uuid', $uuid)->first();
        $showdatagrafik = Grafik::where('jenis_data_id', $jenis_data->id)->first();

        // SHOW DATA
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

        // SUM DATA
        $getsum = DataStatistik::select('attribute_detail_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_detail_id')
            ->get()
            ->map(function ($item, $key) {
                $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_detail_id = '$item->attribute_detail_id' AND input REGEXP '^-?[0-9]+$' GROUP BY kode_input AND attribute_detail_id");

                $data = DataStatistik::hydrate($coba);
                if (count($data) > 0) {
                    $get = $data->map(function ($row) {
                        return $row->jumlah;
                    });
                } else {
                    $get = NULL;
                }
                return $get;
            });

        $sum = $getsum->map(function ($item) {
            if ($item != null) {
                $d = $item->toArray();
                return array_sum($d);
            } else {
                return '-';
            }
        });


        // GRAFIK BAR CHART DINAMIS

        // label di grafik
        $datagrafik     = Grafik::where('jenis_data_id', $jenis_data->id)->first();
        if ($datagrafik) {
            $getgrafiklabel = DataStatistik::where('attribute_id', $datagrafik->nama_label)->get();
            $arrgrafiklabel = $getgrafiklabel->map(function ($item) {
                return $item->input;
            })->toArray();

            // dataset di grafik
            $getdataset = AttributeDetail::where('attribute_id', $datagrafik->dataset)->get();
            $arrdataset = $getdataset->map(function ($item) {

                // color     random
                $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

                $getstatistik = DataStatistik::where('attribute_detail_id', $item->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();
                return [
                    "label" => $item->detail_attribute,
                    "backgroundColor" => $color_rand,
                    "borderColor" => $color_rand,
                    "data" => $stat,
                ];
            })->toArray();

            $label  = ["label" => $arrgrafiklabel];
            $grafik = $arrdataset;
        } else {
            $label  = [];
            $grafik = [];
        }


        // GRAFIK EXTRA BAR CHART MORRIS
        if ($datagrafik) {
            $getmorris = $getdataset->map(function ($item) {
                $getstatistik = DataStatistik::where('attribute_detail_id', $item->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();

                $data = [$item->detail_attribute => array_sum($stat)];
                return $data;
            })->toArray();

            $datamorris = [];
            foreach ($getmorris as $row) {
                $datamorris[] = $row;
            }
            $datamorris[] = ["y" => 2022];
            $datamorris = array_merge([], ...$datamorris);

            foreach ($getmorris as $labelmorris) {
                foreach ($labelmorris as $keymorris => $rowmorris) {
                    $morrislabel[] = $keymorris;
                    $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
                }
            }
        } else {
            $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            $datamorris = [];
            $morrislabel = [];
        }

        return view('data-statistik', compact('jenis_data', 'showdatagrafik', 'result', 'sum', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random'));
    }
}
