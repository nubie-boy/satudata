<?php

namespace App\Http\Controllers;

use App\Exports\{DataStatistikExport, MultiSheetExport};
use App\Models\{DataStatistik, JenisData, LogDownloadFile};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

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
                    return number_format(array_sum($d), 0, ',', '.');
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
                    return format_rupiah(array_sum($d));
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

            return Excel::download(new MultiSheetExport($jenis_data->id, $jenis_data->uuid, $jenis_data->uuid), $jenis_data->jenis_data . '.xlsx');
        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }

    public function csv(Request $request)
    {
        if ($request->input('cf-turnstile-response')) {
            $jenis_data = JenisData::where('uuid', $request->uuid)->first();

            $log = new LogDownloadFile;
            $log->jenis_data = $jenis_data->jenis_data;
            $log->email = $request->email;
            $log->jenis_file = 'CSV';
            $log->save();

            return Excel::download(new MultiSheetExport($jenis_data->id, $jenis_data->uuid, $jenis_data->uuid), $jenis_data->jenis_data . '.csv', \Maatwebsite\Excel\Excel::CSV);
        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }


    public function json(Request $request)
    {
        if ($request->input('cf-turnstile-response')) {

            $jenis_data = JenisData::where('uuid', $request->uuid)->first();

            $log = new LogDownloadFile;
            $log->jenis_data = $jenis_data->jenis_data;
            $log->email = $request->email;
            $log->jenis_file = 'JSON';
            $log->save();

            $stat = DataStatistik::where('jenis_data_id', $jenis_data->id)
                    ->get()->groupBy('kode_input');

            $d = $stat->map(function ($item) {
                foreach ($item as $key => $value) {
                    
                    if ($value->attribute_detail) {
                        $tes[] = [
                            $value->attribute->nama_attribute => [
                                $value->attribute_detail->detail_attribute => $value->input,
                            ],
                        ];
                    } 
                    else {
                        $tes[] = [
                            $value->attribute->nama_attribute => $value->input,
                        ];
                    }
                }
                return $tes;
            });


            // CEK DUPLIKAY KEY
            $result = [];

            foreach ($d as $date => $entries) {
                // Initialize an empty array to hold the merged data
                $mergedData = [];

                // Process each entry
                foreach ($entries as $entry) {
                    // Merge the current entry into the mergedData array
                    foreach ($entry as $key => $value) {
                        // If key already exists, merge values (if it's an array, merge; else add to the existing value)
                        if (isset($mergedData[$key]) && is_array($mergedData[$key]) && is_array($value)) {
                            // Merge arrays if the value is an array
                            $mergedData[$key] = array_merge($mergedData[$key], $value);
                        } elseif (isset($mergedData[$key])) {
                            // If the value is not an array, append the value
                            $mergedData[$key] .= ' ' . $value;
                        } else {
                            // If key does not exist, just add it
                            $mergedData[$key] = $value;
                        }
                    }
                }

                $result[$date] = [$mergedData];
            }
            
            foreach ($result as $key => $value) {
                $combined[] = $value;
            }

            // dd($combined);

            $result = [
                "Judul data" => $jenis_data->jenis_data,
                "Produsen data" => $jenis_data->skpd->nama_skpd,
                "Tahun" => $jenis_data->tahun,
                "Data" => $combined,
            ];

            $jsonData = json_encode($result, JSON_PRETTY_PRINT);

            // dd($jsonData);

            $headers = [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="'.$jenis_data->jenis_data.'.json"',
            ];

            return response($jsonData, Response::HTTP_OK, $headers);

        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }













    //-------------------------------------- KHUSUS BAGIAN ADMIN (TANPA ISI EMAIL DAN CAPCTHA) ----------------------------------------- //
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
            $getsum = DataStatistik::select('attribute_detail_id')
                ->where('jenis_data_id', $jenis_data->id)
                ->groupBy('attribute_detail_id')
                ->get()
                ->map(function ($item) {
                    $rows = DB::select("
                        SELECT kode_input, SUM(CASE WHEN a.tipe_data = 'number' THEN d.input ELSE 0 END) as jumlah
                        FROM data_statistik d
                        INNER JOIN attribute_detail a ON d.attribute_detail_id = a.id
                        WHERE d.attribute_detail_id = ?
                        GROUP BY kode_input, d.attribute_detail_id
                    ", [$item->attribute_detail_id]);
        
                    $jumlahTotal = array_sum(array_column($rows, 'jumlah'));
                    return $jumlahTotal > 0 ? $jumlahTotal : null;
                });

            // Akumulasi total termasuk kolom "Jumlah"
            $totalJumlah = $getsum->filter()->sum();
            
            $sum = $getsum->map(function ($item) {
                return $item !== null ? format_rupiah($item) : '-';
            });
            
            // Tambahkan kolom "Jumlah" di akhir
            $sum->push(format_rupiah($totalJumlah));

        } else {
            $getsum = DataStatistik::select('attribute_id')
                ->where('jenis_data_id', $jenis_data->id)
                ->groupBy('attribute_id')
                ->get()
                ->map(function ($item) {
                    $rows = DB::select("
                        SELECT kode_input, SUM(CASE WHEN a.tipe_data = 'number' THEN d.input ELSE 0 END) as jumlah
                        FROM data_statistik d
                        INNER JOIN attribute a ON d.attribute_id = a.id
                        WHERE d.attribute_id = ?
                        GROUP BY kode_input, d.attribute_id
                    ", [$item->attribute_id]);
        
                    $jumlahTotal = array_sum(array_column($rows, 'jumlah'));
                    return $jumlahTotal > 0 ? $jumlahTotal : null;
                });

            // Akumulasi total termasuk kolom "Jumlah"
            $totalJumlah = $getsum->filter()->sum();
            
            $sum = $getsum->map(function ($item) {
                return $item !== null ? format_rupiah($item) : '-';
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

        // return Excel::download(new DataStatistikExport($jenis_data_id), $jenis_data->jenis_data . '.xlsx');
        return Excel::download(new MultiSheetExport($jenis_data->id, $jenis_data->uuid, $jenis_data->uuid), $jenis_data->jenis_data . '.xlsx');
    }


    public function get_csv($jenis_data_id)
    {
        $jenis_data = JenisData::where('uuid', $jenis_data_id)->first();

        return Excel::download(new MultiSheetExport($jenis_data->id, $jenis_data->uuid, $jenis_data->uuid), $jenis_data->jenis_data . '.csv', \Maatwebsite\Excel\Excel::CSV);
    }



    public function get_json($jenis_data_id)
    {
        $jenis_data = JenisData::where('uuid', $jenis_data_id)->first();

        $stat = DataStatistik::where('jenis_data_id', $jenis_data->id)
                ->get()->groupBy('kode_input');

        $d = $stat->map(function ($item) {
            foreach ($item as $key => $value) {
                
                if ($value->attribute_detail) {
                    $tes[] = [
                        $value->attribute->nama_attribute => [
                            $value->attribute_detail->detail_attribute => $value->input,
                        ],
                    ];
                } 
                else {
                    $tes[] = [
                        $value->attribute->nama_attribute => $value->input,
                    ];
                }
            }
            return $tes;
        });


        // CEK DUPLIKAY KEY
        $result = [];

        foreach ($d as $date => $entries) {
            // Initialize an empty array to hold the merged data
            $mergedData = [];

            // Process each entry
            foreach ($entries as $entry) {
                // Merge the current entry into the mergedData array
                foreach ($entry as $key => $value) {
                    // If key already exists, merge values (if it's an array, merge; else add to the existing value)
                    if (isset($mergedData[$key]) && is_array($mergedData[$key]) && is_array($value)) {
                        // Merge arrays if the value is an array
                        $mergedData[$key] = array_merge($mergedData[$key], $value);
                    } elseif (isset($mergedData[$key])) {
                        // If the value is not an array, append the value
                        $mergedData[$key] .= ' ' . $value;
                    } else {
                        // If key does not exist, just add it
                        $mergedData[$key] = $value;
                    }
                }
            }

            $result[$date] = [$mergedData];
        }
        
        foreach ($result as $key => $value) {
            $combined[] = $value;
        }

        // dd($combined);

        $result = [
            "Judul data" => $jenis_data->jenis_data,
            "Produsen data" => $jenis_data->skpd->nama_skpd,
            "Tahun" => $jenis_data->tahun,
            "Data" => $combined,
        ];

        $jsonData = json_encode($result, JSON_PRETTY_PRINT);

        // dd($jsonData);

        $headers = [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="'.$jenis_data->jenis_data.'.json"',
        ];

        return response($jsonData, Response::HTTP_OK, $headers);
    }
}
