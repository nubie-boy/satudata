<?php

namespace App\Http\Controllers;

use App\Exports\EwalidataExport;
use App\Models\AttributeDetail;
use App\Models\BidangUrusan;
use App\Models\DataAttribute;
use App\Models\DataKesehatan;
use App\Models\DataStatistik;
use App\Models\DefinisiOperasional;
use App\Models\EwaliData;
use App\Models\Grafik;
use App\Models\InfoGrafis;
use App\Models\JadwalRilisStatistik;
use Illuminate\Http\Request;
use App\Models\JenisData;
use App\Models\KritikSaran;
use App\Models\LogDownloadFile;
use App\Models\Publikasi;
use App\Models\Renduk;
use App\Models\RendukDetail;
use App\Models\SipdBidangUrusan;
use App\Models\Skpd;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class LandingController extends Controller
{
    public function index()
    {
        $jenis_data                     = JenisData::where('status_publish', 1)->orderBy("tahun", "DESC")->orderBy("updated_at", "DESC")->take(10)->get();
        $count_data_statistik           = JenisData::where('status_publish', 1)->where('klasifikasi_akses_data', 'Terbuka')->count();
        $skpd                           = Skpd::count();
        $data_skpd                      = Skpd::get()->take(6);
        $publikasi                      = Publikasi::orderBy('tanggal_rilis', 'DESC')->get()->take(3);
        $infografis                     = InfoGrafis::orderBy('created_at', 'DESC')->get()->take(3);
        $tema                           = BidangUrusan::orderBy('no_urut_tampil', 'ASC')->get();
        return view('index', compact('jenis_data', 'count_data_statistik', 'skpd', 'data_skpd', 'infografis', 'publikasi', 'tema'));
    }

    public function skpd($uuid)
    {
        $skpd       = Skpd::where('uuid', $uuid)->first();
        $jenis_data = JenisData::where('skpd_id', $skpd->id)->where('status_publish', 1)->where('klasifikasi_akses_data', 'Terbuka')->orderBy("tahun", "DESC")->orderBy("updated_at", "DESC")->get();
        // $jenis_data = JenisData::where('skpd_id', $skpd->id)->orderBy("tahun", "DESC")->orderBy("updated_at", "DESC")->get();
        return view('data-unit-kerja', compact('skpd', 'jenis_data'));
    }

    public function tabel_data_statistik()
    {
        $data = JenisData::where('status_publish', 1)
            ->where('klasifikasi_akses_data', 'Terbuka')
            ->orderBy("tahun", "DESC")
            ->orderBy("updated_at", "DESC")
            ->get();
        return view('tabel-data-statistik', compact('data'));
    }

    public function tabel_data_skpd()
    {
        $data = Skpd::orderBy("id", "DESC")->get();
        return view('tabel-data-unit-kerja', compact('data'));
    }

    public function tema_data($id)
    {
        $tema = BidangUrusan::where('uuid', $id)->first();
        $data = JenisData::where('bidang_urusan_id', $tema->id)
            ->where('status_publish', 1)
            ->where('klasifikasi_akses_data', 'Terbuka')
            ->orderBy("tahun", "DESC")
            ->get();
       
        return view('tema-data', compact('data', 'tema'));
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
        $jenis_data           = JenisData::where('uuid', $uuid)->first();
        $definisi_operasional = DefinisiOperasional::where('jenis_data_id', $jenis_data->id)->get();
        // $showdatagrafik = Grafik::where('jenis_data_id', $uuid)->first();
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

        // dd($jenis_data->data_attribute);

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



        // GRAFIK BAR CHART DINAMIS

        // label di grafik
        $datagrafik     = Grafik::where('jenis_data_id', $jenis_data->id)->first();

        if ($datagrafik) {
            $getgrafiklabel = DataStatistik::where('attribute_id', $datagrafik->nama_label)->get();
            $arrgrafiklabel = $getgrafiklabel->map(function ($item) {
                return $item->input;
            })->toArray();

            // dataset di grafik
            if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
                $getdataset = AttributeDetail::where('attribute_id', $datagrafik->dataset)->get();
                $arrdataset = $getdataset->map(function ($item2) {

                    // color     random
                    $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

                    $getstatistik = DataStatistik::where('attribute_detail_id', $item2->id)->get();
                    $stat = $getstatistik->map(function ($row) {
                        return $row->input;
                    })->toArray();
                    return [
                        "label" => $item2->detail_attribute,
                        "backgroundColor" => $color_rand,
                        "borderColor" => $color_rand,
                        "data" => $stat,
                    ];
                })->toArray();

                $label  = ["label" => $arrgrafiklabel];
                $grafik = $arrdataset;
            } else {
                $getdataset = DataAttribute::where('id', $datagrafik->dataset)->first();
                // $arrdataset = $getdataset->map(function ($item2) {

                // color     random
                $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

                $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();
                $arrdataset[] = [
                    "label" => $getdataset->nama_attribute,
                    "backgroundColor" => $color_rand,
                    "borderColor" => $color_rand,
                    "data" => $stat,
                ];
                // })->toArray();
                $label  = ["label" => $arrgrafiklabel];
                $grafik = $arrdataset;
            }
        } else {
            $label  = [];
            $grafik = [];
        }

        // dd($label, $grafik);

        $morrislabel = [];
        $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
        $datamorris = [];

        // GRAFIK EXTRA BAR CHART MORRIS
        if ($datagrafik) {
            if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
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
                // $getmorris = $getdataset->map(function ($item) {
                $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
                $stat = $getstatistik->map(function ($row) {
                    return $row->input;
                })->toArray();

                $datamorris = [$getdataset->nama_attribute => array_sum($stat), "y" => $jenis_data->tahun];
                // return $data;
                // })->toArray();

                // $datamorris = [];
                // foreach ($getmorris as $row) {
                //     $datamorris[] = $row;
                // }
                // $datamorris[] = ["y" => 2022];
                // $datamorris = array_merge([], ...$datamorris);

                $getmorris = DataStatistik::where('attribute_id', $getdataset->id)->first();

                $morrislabel[] = $getmorris->attribute->nama_attribute;
                $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            }
        } else {
            $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            $datamorris = [];
            $morrislabel = [];
        }

        // dd($jenis_data, $datagrafik, $result);

        return view('data-statistik', compact('definisi_operasional', 'jenis_data', 'datagrafik', 'result', 'sum', 'tipeDataKolom', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random'));
    }

    public function demografi()
    {
        return view('demografi');
    }

    public function pariwisata()
    {
        return view('pariwisata');
    }

    public function pendidikan()
    {
        return view('pendidikan');
    }

    public function ewalidata()
    {
        $uraibidang = '';
        $bidangurusan = SipdBidangUrusan::orderBy('kodebidang', 'ASC')->get();
        $ewalidata    = EwaliData::orderBy('kodeindikator', 'ASC')->get();

        return view('e-walidata', compact('bidangurusan', 'ewalidata', 'uraibidang'));
    }

    public function filterEwalidata(Request $request)
    {
        $kodebidang    = $request->kodebidang;
        $bidangurusan  = SipdBidangUrusan::orderBy('kodebidang', 'ASC')->get();

        if ($kodebidang == 'all') {
            $ewalidata    = EwaliData::orderBy('kodeindikator', 'ASC')->get();
            return redirect()->route('EwalidataIndex');
        } else {
            $geturaibidang = SipdBidangUrusan::where('kodebidang', $kodebidang)->first();
            $uraibidang    = $geturaibidang->uraibidang;

            $ewalidata    = EwaliData::where('kodebidang', $kodebidang)->orderBy('kodeindikator', 'ASC')->get();
            return view('e-walidata', compact('bidangurusan', 'ewalidata', 'uraibidang'));
        }
    }

    public function apiRumahSewa()
    {
        $response = Http::withOptions([
            'verify' => false,
        ])->get('https://sip-kawan.banjarmasinkota.go.id/api/data/rumahSewa')->json();

        foreach ($response as $data) {
            foreach ($data as $row) {
                $result[] = [
                    "jenis" => $row['jenis'],
                    "kode_kecamatan" => $row['kecamatan']['kode_kec'],
                    "kecamatan" => $row['kecamatan']['kecamatan'],
                    "kode_kelurahan" => $row['kelurahan']['kode_deskel'],
                    "kelurahan" => $row['kelurahan']['nama_deskel'],
                    "luas_hunian" => $row['luas_hunian'],
                    "jumlah_hunian" => $row['jumlah_hunian'],
                    "tarif_sewa" => $row['tarif_sewa'],
                    "alamat" => $row['alamat'],
                ];
            }
        }

         return view('api-rumah-sewa', compact('result'));
    }

    public function publikasi()
    {
        $data = Publikasi::OrderBy("tanggal_rilis", "DESC")->paginate(5);
        $data = $data->appends(request()->except('page'));
        return view("publikasi", compact('data'));
    }

    public function publikasi_cari(Request $request)
    {
        $keyword    = $request->query('k');

        if ($request->query('k')) {
            $data = Publikasi::where('judul', 'LIKE', '%'. $keyword. '%')->OrderBy("tanggal_rilis", "DESC")->paginate(5);
        } else {
            $data = Publikasi::OrderBy("tanggal_rilis", "DESC")->paginate(5);
        }
        $data = $data->appends(request()->except('page'));

        return view("publikasi", compact('data', 'keyword'));
    }

    public function publikasi_view(Request $request)
    {
        $data = Publikasi::where('uuid', $request->get('id'))->first();

        return response()->json($data);
    }

    public function download_publikasi(Request $request)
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
                return back()->withErrors($validator)->with('publikasi_focus', true);
            }

            $judul = $request->judul;
            $file  = $request->file;

            $path = public_path("storage/publikasi/" . $file);

            $log = new LogDownloadFile();
            $log->jenis_data = $judul;
            $log->email = $request->email;
            $log->jenis_file = 'PDF (Publikasi)';
            $log->save(); 
            

            $headers = [
                'Content-Type' => 'application/pdf',
            ];

            return response()->download($path, $judul.'.pdf', $headers);
        } else {
            toastr()->error("Required Captcha");
            return back();
        }        
    }

    public function infografis()
    {
        $data = infografis::OrderBy("created_at", "DESC")->paginate(12);
        $data = $data->appends(request()->except('page'));

        return view("infografis", compact('data'));
    }

    public function infografis_cari(Request $request)
    {
        $keyword    = $request->query('k');

        if ($request->query('k')) {
            $data = infografis::where('judul', 'LIKE', '%'. $keyword. '%')->OrderBy("created_at", "DESC")->paginate(12);
        } else {
            $data = infografis::OrderBy("created_at", "DESC")->paginate(12);
        }
        $data = $data->appends(request()->except('page'));

        return view("infografis", compact('data', 'keyword'));
    }

    public function infografis_download(Request $request)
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
                return back()->withErrors($validator)->with('infografis_focus', true);
            }

            $judul = $request->judul;
            $foto  = $request->foto;
            $path  = public_path("storage/infografis/" . $foto);

            $log = new LogDownloadFile();
            $log->jenis_data = $judul;
            $log->email = $request->email;
            $log->jenis_file = 'Foto (Infografis)';
            $log->save();           

            $headers = [
                'Content-Type' => 'image/jpg',
            ];

            return response()->download($path, $judul.'.jpg', $headers);
        } else {
            toastr()->error("Required Captcha");
            return back();
        }
    }

    public function infografis_view(Request $request)
    {
        $data = InfoGrafis::where('uuid', $request->get('id'))->first();

        return response()->json($data);
    }

    public function kritik_saran(Request $request)
    {
        if ($request->input('cf-turnstile-response')) {
            $simpan = new KritikSaran;
            $simpan->fill($request->all());

            if ($simpan->save()) {
                return redirect()->back()->with('kritiksaransukses', true);
            } else {
                return redirect()->back();
            }
        } else {
            return redirect()->back()->with('kritiksaran_req_captcha', true);
        }
    }

    public function data_kesehatan()
    {
        $data = DataKesehatan::orderBy('id', 'DESC')->get();
        return view('data-kesehatan', compact('data'));
    }

    public function data_kesehatan_detail($id)
    {
        $data = DataKesehatan::where('uuid', $id)->first();
        
        foreach ($data->data as $key => $value)
        {
            $keys = array_keys($value);
        }

        return view('data-kesehatan-detail', compact('data', 'keys'));
    }

    public function data_kesehatan_view(Request $request)
    {
        $data = DataKesehatan::where('uuid', $request->get('id'))->first();

        return response()->json($data);
    }

    public function apiUnduhExcel($jenis_data_id)
    {
        $data = JenisData::where('uuid', $jenis_data_id)->first();

        return view('unduh', compact('data'));
    }

    public function apiUnduhCsv($jenis_data_id)
    {
        $data = JenisData::where('uuid', $jenis_data_id)->first();

        return view('unduh-api-csv', compact('data'));
    }

    public function cari(Request $request)
    {
        // $keyword    = $request->keyword;
        $keyword    = $request->query('k');

        $jenis_data         = JenisData::where('jenis_data', 'LIKE', '%'. $keyword. '%')->where('status_publish', 1)->where('klasifikasi_akses_data', 'Terbuka')->orderBy('created_at', 'DESC')->paginate(5);
        $jenis_data         = $jenis_data->appends(request()->except('page'));
        $jenis_data_terbaru = JenisData::latest()->where('status_publish', 1)->get()->take(3);
        $infografis         = infografis::latest()->get()->take(3);

        $get_kat  = BidangUrusan::orderBy('bidang_urusan', 'ASC')->get();
        $kategori = $get_kat->map(function ($item) {
            $jenis_data = JenisData::where('bidang_urusan_id', $item->id)->count();

            return collect([
                "uuid"   => $item->uuid,
                "tema"   => $item->bidang_urusan,
                "jumlah" => $jenis_data
            ]);
        });

        // dd($jenis_data->links());

        return view('pencarian', compact('keyword', 'jenis_data', 'jenis_data_terbaru', 'kategori', 'infografis'));
    }

    public function jadwal_rilis_statistik()
    {
        $data = JadwalRilisStatistik::latest()->get();

        return view('jadwal-rilis-statistik', compact('data'));
    }


    // DOWNLOAD EWALIDATA
    public function unduhEwalidataExcel(Request $request)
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

            $log = new LogDownloadFile;
            $log->jenis_data = 'E-Walidata';
            $log->email = $request->email;
            $log->jenis_file = 'Excel';
            $log->save();

            return Excel::download(new EwalidataExport, 'E-Walidata.xlsx');
        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }

    public function unduhEwalidataCsv(Request $request)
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

            $log = new LogDownloadFile;
            $log->jenis_data = 'E-Walidata';
            $log->email = $request->email;
            $log->jenis_file = 'CSV';
            $log->save();

            return Excel::download(new EwalidataExport, 'E-Walidata.csv', \Maatwebsite\Excel\Excel::CSV);
        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }

    public function unduhEwalidataJson(Request $request)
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
        
            $data = EwaliData::orderBy('kodeindikator', 'ASC')->get()
                ->map(function ($item) {
                    return [
                        "kodeindikator"      => $item->kodeindikator,
                        "uraianindikator"    => $item->uraian_indikator,
                        "satuan"             => $item->satuan,
                        "kodebidangurusan"   => $item->kodebidang,
                        "uraianbidangurusan" => $item->uraibidang,
                        "data_2020"          => $item->data_2020 == null ? "0" : $item->data_2020,
                        "data_2021"          => $item->data_2021 == null ? "0" : $item->data_2021,
                        "data_2022"          => $item->data_2022 == null ? "0" : $item->data_2022,
                        "data_2023"          => $item->data_2023 == null ? "0" : $item->data_2023,
                        "data_2024"          => $item->data_2024 == null ? "0" : $item->data_2024,
                    ];
                });

            $result = [
                "Judul data" => 'E-Walidata',
                "Data" => $data,
            ];

            $jsonData = json_encode($result, JSON_PRETTY_PRINT);

            // dd($jsonData);

            $headers = [
                'Content-Type' => 'application/json',
                'Content-Disposition' => 'attachment; filename="E-Walidata.json"',
            ];


            $log = new LogDownloadFile;
            $log->jenis_data = 'E-Walidata';
            $log->email = $request->email;
            $log->jenis_file = 'JSON';
            $log->save();

            return response($jsonData, Response::HTTP_OK, $headers);

        } else {
            toastr()->error("Required Captcha");
            return redirect()->back();
        }
    }

    public function renduk_index()
    {
        $data = RendukDetail::where('klasifikasi_data', 'Terbuka')
                ->whereHas('renduk', function($query) {
                    $query->where('status_publish', 1);
                })
                ->orderBy('updated_at', 'DESC')
                ->paginate(10);
        $data = $data->appends(request()->except('page'));
        
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();

        return view('renduk', compact('data', 'skpd'));
    }

    public function filter_renduk(Request $request)
    {
        $keyword = $request->query('skpd');
        $skpd    = Skpd::orderBy('nama_skpd', 'ASC')->get();

        if ($keyword == 'all') {
            return redirect()->route('landing.renduk.index');
        } else {
            $renduk = Renduk::where('status_publish', 1)->WhereHas('skpd', function($query) use ($keyword) {
                    $query->where('nama_skpd', $keyword);
                })->first();
            if ($renduk) {
                $data   = RendukDetail::where('renduk_id', $renduk->id)->where('klasifikasi_data', 'Terbuka')->get();
            } else {
                $data = collect([]);
            }
        }
        
        return view('renduk', compact('data', 'skpd'));
    }
}
