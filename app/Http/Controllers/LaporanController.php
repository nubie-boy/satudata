<?php

namespace App\Http\Controllers;

use App\Exports\DataStatistikExport;
use App\Models\{DataStatistik, JenisData, LogDownloadFile};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function pdf(Request $request ,$jenis_data_id)
    {
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();

        $globalRowSpan  = 0;

        $jenis_data->data_attribute->map(function ($item) use ($globalRowSpan, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
                $jenis_data['globalRowSpan'] = $globalRowSpan;
            }
            return $jenis_data;
            return $item;
        });

        // SHOW DATA
        // cek tipe data int di mysql REGEXP '^-?[0-9]+$'

        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))->where('jenis_data_id', $jenis_data->id)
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
        if ($jenis_data->globalRowSpan > 0) {
            $getsum = DataStatistik::select('attribute_detail_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_detail_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_detail_id = '$item->attribute_detail_id' AND input > 0.0 GROUP BY kode_input AND attribute_detail_id");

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
        } else {
            $getsum = DataStatistik::select('attribute_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_id = '$item->attribute_id' AND input > 0.0 GROUP BY kode_input AND attribute_id");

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
        }

        $log = new LogDownloadFile;
        $log->jenis_data = $jenis_data->jenis_data;
        $log->email = $request->email;
        $log->jenis_file = 'PDF';
        $log->save();

        // return view('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));

        $pdf = Pdf::loadView('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));
        $setpaper = $pdf->setPaper('F4', 'potrait');
        return $pdf->download($jenis_data->jenis_data .' .pdf');
        
    }

    public function excel(Request $request)
    {
        if ($request->input('cf-turnstile-response')) {
            $jenis_data = JenisData::where('uuid', $request->uuid)->first();

            $log = new LogDownloadFile;
            $log->jenis_data = $jenis_data->jenis_data;
            $log->email = $request->email;
            $log->jenis_file = 'Excel';
            $log->save();

            return Excel::download(new DataStatistikExport, $jenis_data->jenis_data . '.xlsx');
        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }

        // return Excel::download(new DataStatistikExport, $jenis_data->jenis_data . '.xlsx');
    }







    // KHUSUS BAGIAN ADMIN (TANPA ISI EMAIL DAN CAPCTHA)
    public function get_pdf($jenis_data_id)
    {
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();

        $globalRowSpan  = 0;

        $jenis_data->data_attribute->map(function ($item) use ($globalRowSpan, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
                $jenis_data['globalRowSpan'] = $globalRowSpan;
            }
            return $jenis_data;
            return $item;
        });

        // SHOW DATA
        // cek tipe data int di mysql REGEXP '^-?[0-9]+$'

        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))->where('jenis_data_id', $jenis_data->id)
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
        if ($jenis_data->globalRowSpan > 0) {
            $getsum = DataStatistik::select('attribute_detail_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_detail_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_detail_id = '$item->attribute_detail_id' AND input > 0.0 GROUP BY kode_input AND attribute_detail_id");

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
        } else {
            $getsum = DataStatistik::select('attribute_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_id = '$item->attribute_id' AND input > 0.0 GROUP BY kode_input AND attribute_id");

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
        }

        // return view('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));

        $pdf = Pdf::loadView('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));
        $setpaper = $pdf->setPaper('F4', 'potrait');
        // return $pdf->download($jenis_data->jenis_data .' .pdf');
        return $pdf->stream();
        
    }


    public function get_excel($jenis_data_id)
    {
        $jenis_data = JenisData::where('uuid', $jenis_data_id)->first();

        return Excel::download(new DataStatistikExport, $jenis_data->jenis_data . '.xlsx');
    }
}
