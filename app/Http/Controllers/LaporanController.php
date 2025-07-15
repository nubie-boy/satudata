<?php

namespace App\Http\Controllers;

use App\Exports\{DataStatistikExport, MultiSheetExport};
use App\Models\{DataStatistik, JenisData, LogDownloadFile};
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Validator;

class LaporanController extends Controller
{
    public function pdf(Request $request ,$jenis_data_id)
    {
        if ($request->input('cf-turnstile-response')) {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $error) {
                    toastr()->error($error);
                }
                return back()->withErrors($validator);
            }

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
            $tes_tampil = DB::table('data_statistik')
            ->leftJoin('attribute', 'data_statistik.attribute_id', '=', 'attribute.id')
            ->leftJoin('attribute_detail', 'data_statistik.attribute_detail_id', '=', 'attribute_detail.id')
            ->select(
                'data_statistik.urutan',
                'data_statistik.kode_input',
                'data_statistik.input',
                'data_statistik.attribute_id',
                'data_statistik.attribute_detail_id',
                DB::raw('COALESCE(attribute_detail.tipe_data, attribute.tipe_data) as tipe_data')
            )
            ->where('data_statistik.jenis_data_id', $jenis_data->id)
            ->orderByRaw('COALESCE(data_statistik.urutan, data_statistik.id)')
            ->orderBy('data_statistik.kode_input')
            ->orderBy('data_statistik.id')
            ->get();

                $result = $tes_tampil->groupBy('kode_input')->map(function ($items, $kodeInput) {
                    $inputString = $items->pluck('input')->implode('--');
                
                    $rawInputs = $items->map(function ($item) {
                        return [
                            'value' => $item->input,
                            'attribute_id' => $item->attribute_id,
                            'attribute_detail_id' => $item->attribute_detail_id,
                            'tipe_data' => $item->tipe_data,
                        ];
                    })->toArray();
                
                    return [
                        'kode_input' => $kodeInput,
                        'input' => $inputString,
                        'raw_inputs' => $rawInputs
                    ];
                })->values();

                // SUM DATA
                $sum = [];
                $tipeDataKolom = [];

                foreach ($tes_tampil->groupBy('kode_input') as $rows) {
                    foreach ($rows->values() as $index => $row) {
                        // Catat tipe_data per kolom
                        $tipeDataKolom[$index] = $row->tipe_data;

                        if (!isset($sum[$index])) {
                            $sum[$index] = 0;
                        }

                        if ($row->tipe_data === 'number' && is_numeric($row->input)) {
                            $sum[$index] += (float) $row->input;
                        }
                    }
                }



                $log = new LogDownloadFile;
                $log->jenis_data = $jenis_data->jenis_data;
                $log->email = $request->email;
                $log->jenis_file = 'PDF';
                $log->save();

                // return view('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));

                $pdf = Pdf::loadView('cetak.data-statistik', compact('jenis_data', 'result', 'sum', 'tipeDataKolom'));
                $setpaper = $pdf->setPaper('F4', 'potrait');
                return $pdf->download($jenis_data->jenis_data .' .pdf');

        } else {
            toastr()->error("Required Captcha");
            return back();
        }   
        
    }

    public function excel(Request $request)
    {
        if ($request->input('cf-turnstile-response')) {

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $error) {
                    toastr()->error($error);
                }
                return back()->withErrors($validator);
            }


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

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $error) {
                    toastr()->error($error);
                }
                return back()->withErrors($validator);
            }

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

            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email'    => 'Format email tidak valid.',
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $error) {
                    toastr()->error($error);
                }
                return back()->withErrors($validator);
            }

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
       $tes_tampil = DB::table('data_statistik')
       ->leftJoin('attribute', 'data_statistik.attribute_id', '=', 'attribute.id')
       ->leftJoin('attribute_detail', 'data_statistik.attribute_detail_id', '=', 'attribute_detail.id')
       ->select(
           'data_statistik.urutan',
           'data_statistik.kode_input',
           'data_statistik.input',
           'data_statistik.attribute_id',
           'data_statistik.attribute_detail_id',
           DB::raw('COALESCE(attribute_detail.tipe_data, attribute.tipe_data) as tipe_data')
       )
       ->where('data_statistik.jenis_data_id', $jenis_data->id)
       ->orderByRaw('ISNULL(data_statistik.urutan), data_statistik.urutan ASC')
       ->orderBy('data_statistik.kode_input')
       ->orderBy('data_statistik.id')
       ->get();

        $result = $tes_tampil->groupBy('kode_input')->map(function ($items, $kodeInput) {
            $inputString = $items->pluck('input')->implode('--');
        
            $rawInputs = $items->map(function ($item) {
                return [
                    'value' => $item->input,
                    'attribute_id' => $item->attribute_id,
                    'attribute_detail_id' => $item->attribute_detail_id,
                    'tipe_data' => $item->tipe_data,
                ];
            })->toArray();
        
            return [
                'kode_input' => $kodeInput,
                'input' => $inputString,
                'raw_inputs' => $rawInputs
            ];
        })->values();

        // SUM DATA
        $sum = [];
        $tipeDataKolom = [];

        foreach ($tes_tampil->groupBy('kode_input') as $rows) {
            foreach ($rows->values() as $index => $row) {
                // Catat tipe_data per kolom
                $tipeDataKolom[$index] = $row->tipe_data;

                if (!isset($sum[$index])) {
                    $sum[$index] = 0;
                }

                if ($row->tipe_data === 'number' && is_numeric($row->input)) {
                    $sum[$index] += (float) $row->input;
                }
            }
        }

        // return view('cetak.data-statistik', compact('jenis_data', 'result', 'sum'));

        $pdf = Pdf::loadView('cetak.data-statistik', compact('jenis_data', 'result', 'sum', 'tipeDataKolom'));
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
