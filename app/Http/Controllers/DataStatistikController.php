<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{AttributeDetail, DataAttribute, DataStatistik, DefinisiOperasional, FormPertanyaan, FormVerifikasi, Grafik, JenisData, Kecamatan, Kelurahan, ListSkpd, Notifikasi, User, Verifikasi};
use GuzzleHttp\Promise\Create;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Nette\Utils\Json;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\FormVerifikasiController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Imports\DataStatistikImport;
use Maatwebsite\Excel\Facades\Excel;

class DataStatistikController extends Controller
{
    private function muat_data_tipe($uuid)
    {
        $jenis_data = JenisData::where('uuid', $uuid)->first();
        $attribute  = DataAttribute::with('attribute_detail')->where('jenis_data_id', $jenis_data->id)->get();

        $cari_tipe_skpd      = $attribute->where('tipe_data', 'skpd')->first();
        $cari_tipe_kecamatan = $attribute->where('tipe_data', 'kecamatan')->first();
        $cari_tipe_kelurahan = $attribute->where('tipe_data', 'kelurahan')->first();

        $data_stat = DataStatistik::where('jenis_data_id', $jenis_data->id)->get()->count();

        if ($data_stat == 0) { 

            $arr = [];

            // SKPD
            if ($cari_tipe_skpd) {
                $skpd = ListSkpd::select('nama_skpd')->orderBy('nama_skpd', 'ASC')->get();

                foreach ($skpd as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'skpd') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->nama_skpd,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }

                
            // KECAMATAN
            } elseif ($cari_tipe_kecamatan) {
                $kecamatan  = Kecamatan::get();

                foreach ($kecamatan as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kecamatan,
                                $timestamp
                            ];
        
                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }

            // KELURAHAN
            } elseif ($cari_tipe_kelurahan) {
                $kelurahan  = Kelurahan::get();

                foreach ($kelurahan as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'kelurahan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kelurahan,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->nama_attribute == 'Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kelurahan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kelurahan,
                                $timestamp
                            ];

                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }
            }
            // dd($arr);
      
            foreach ($arr as $item) {
                $data                      = new DataStatistik;
                $data->jenis_data_id       = $item[0];
                $data->attribute_id        = $item[1];
                $data->attribute_detail_id = $item[2];
                $data->input               = $item[3];
                $data->kode_input          = $item[4];
                $data->save();
            }
        }

        // toastr()->success('Data Berhasil Disimpan');
        // return redirect()->route('admin.data_statistik', $jenis_data->uuid)->with('autofocus', true);

    }

    // TOMBOL TRIGGER UNTUK MELOAD ULANG JIKA ADA PENAMBAHAN/PENGURANGAN ATTRIBUTE
    public function muat_data_tipe_update($uuid)
    {
        $jenis_data = JenisData::where('uuid', $uuid)->first();
        $attribute  = DataAttribute::with('attribute_detail')->where('jenis_data_id', $jenis_data->id)->get();

        $cari_tipe_skpd      = $attribute->where('tipe_data', 'skpd')->first();
        $cari_tipe_kecamatan = $attribute->where('tipe_data', 'kecamatan')->first();
        $cari_tipe_kelurahan = $attribute->where('tipe_data', 'kelurahan')->first();

        $data_stat = DataStatistik::where('jenis_data_id', $jenis_data->id)->get()->count();

        if ($data_stat > 0) { 
            
            $hapus_data_stat = DataStatistik::where('jenis_data_id', $jenis_data->id)->get()
            ->map(function ($item) {
                return $item->delete();
            });

            $arr = [];

            // SKPD
            if ($cari_tipe_skpd) {
                $skpd = ListSkpd::select('nama_skpd')->orderBy('nama_skpd', 'ASC')->get();

                foreach ($skpd as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'skpd') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->nama_skpd,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }

                
            // KECAMATAN
            } elseif ($cari_tipe_kecamatan) {
                $kecamatan  = Kecamatan::get();

                foreach ($kecamatan as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kecamatan,
                                $timestamp
                            ];
        
                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }

            // KELURAHAN
            } elseif ($cari_tipe_kelurahan) {
                $kelurahan  = Kelurahan::get();

                foreach ($kelurahan as $input) {
                    $timestamp = date('Y-m-d H:i:s');
                
                    foreach ($attribute as $attr) {
                        if ($attr->tipe_data == 'kelurahan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kelurahan,
                                $timestamp
                            ];
                        } elseif ($attr->attribute_detail->count()) {
                            foreach ($attr->attribute_detail as $detail) {
                                $arr[] = [
                                    $jenis_data->id,
                                    $attr->id,
                                    $detail->id,
                                    ' ',
                                    $timestamp
                                ];
                            }
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->nama_attribute == 'Kecamatan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kecamatan,
                                $timestamp
                            ];
                        } elseif ($attr->nama_attribute == 'Kode Wilayah Kelurahan') {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                $input->kode_kelurahan,
                                $timestamp
                            ];

                        } else {
                            $arr[] = [
                                $jenis_data->id,
                                $attr->id,
                                null,
                                ' ',
                                $timestamp
                            ];
                        }
                    }
                
                    sleep(1);
                }
            }
            // dd($arr);
      
            foreach ($arr as $item) {
                $data                      = new DataStatistik;
                $data->jenis_data_id       = $item[0];
                $data->attribute_id        = $item[1];
                $data->attribute_detail_id = $item[2];
                $data->input               = $item[3];
                $data->kode_input          = $item[4];
                $data->save();
            }
        }

        toastr()->success('Data Berhasil Di Update');
        return redirect()->back()->with('autofocus', true);

    }

    public function index($jenis_data_id)
    {
        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($jenis_data_id, Auth::user()->id);

        $jenis_data           = JenisData::where('uuid', $jenis_data_id)->first();
        $definisi_operasional = DefinisiOperasional::with('attribute')->where('jenis_data_id', $jenis_data->id)->get();
        // $definisi_operasional = DefinisiOperasional::where('definisi_operasional.jenis_data_id', $jenis_data->id)
        //     ->leftjoin('attribute', 'definisi_operasional.attribute_id', '=', 'attribute.id')
        //     ->orderByRaw('CASE WHEN attribute.urutan IS NULL OR attribute.urutan = 0 THEN 1 ELSE 0 END')
        //     ->orderBy('attribute.urutan', 'asc')
        //     ->orderBy('attribute.id', 'asc')
        //     ->select('definisi_operasional.*', 'attribute.urutan')
        //     ->get();

        // CEK VERIFIKASI DARI BPS (JIKA ADA TIDAK PERLU TAMPILKAN TOMBOL VERIFIKASI LAGI)
        $cek_verif_bps = Verifikasi::where('jenis_data_id', $jenis_data->id)->where('verifikator', 'bps')->where('status_verifikasi', 'Sudah Verifikasi')->count();

        $globalRowSpan = 0;
        $totalThCount = 0;

        $jenis_data->data_attribute->map(function ($item) use (&$globalRowSpan, &$totalThCount, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
            } else {
                $item['set_colspan'] = 0;
            }
            return $item;
        });

        // Hitung jumlah kolom th pada baris pertama
        $baseTh = 3; // kolom default: '#', 'No', 'Aksi'
        $colspanCount = $jenis_data->data_attribute->reduce(function ($carry, $item) {
            return $carry + ($item->set_colspan > 0 ? $item->set_colspan : 1);
        }, 0);

        $totalThCount = $baseTh + $colspanCount;
        $jenis_data['globalRowSpan'] = $globalRowSpan;
        $jenis_data['totalThCount'] = $totalThCount;


        // FORM PERTANYAAN
        $pertanyaan = FormPertanyaan::orderBy('nomor', 'ASC')->get();
        $formPertanyaan = $pertanyaan->map(function ($item) {
            // CARI LINK DI PERTANYAAN
            $pattern = '/(https?:\/\/[^\s]+)/i';

            if (preg_match($pattern, $item->pertanyaan, $matches)) {
                $url = $matches[0];

                $stringWithoutLinks = preg_replace($pattern, '', $item->pertanyaan); //HAPUS DULU TEKS LINK DI DATABASE
                $link = "<a href='".$url."'>".$url."</a>"; // BUAT LINK BARU
                $item->url = $url;
                $item->tanya = $stringWithoutLinks;
            } else {
                $item->url = "";
                $item->tanya = $item->pertanyaan;
            }

            return $item;
        });

        // FORM VERIFIKASI
        $formVerifikasi = FormVerifikasi::where('jenis_data_id', $jenis_data->id)->get();

        // HITUNG DATA STATISTIK UNTUK FUNGSI TOMBOL MUAT DATA
        $count_data_stat = DataStatistik::where('jenis_data_id', $jenis_data->id)->count();

        // CEK TIPE DATA ATTRIBUTE UNTUK TAMPIL TOMBOL MUAT DATA
        $cek_tipe_data_attr = DataAttribute::with('attribute_detail')
        ->where('jenis_data_id', $jenis_data->id)
        ->get()
        ->keyBy('tipe_data');

        // MUAT DATA UNTUK TIPE TEKS - SKPD/KECAMATAN/KELURAHAN
        $data_stat = DataStatistik::where('jenis_data_id', $jenis_data->id)->get()->count();

        if ($data_stat == 0) { 
            $this->muat_data_tipe($jenis_data_id);
        }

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
                    'urutan' => $item->urutan,
                ];
            })->toArray();
        
            return [
                'kode_input' => $kodeInput,
                'input' => $inputString,
                'raw_inputs' => $rawInputs
            ];
        });
        // ->sortBy('urutan')->values();

        // dd($result);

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

        // dd($sum, $tipeDataKolom);
   
        

        // GRAFIK BAR CHART DINAMIS
            // label di grafik
            // $datagrafik     = Grafik::where('jenis_data_id', $jenis_data->id)->first();

            // if ($datagrafik) {
            //     $getgrafiklabel = DataStatistik::where('attribute_id', $datagrafik->nama_label)->get();
            //     $arrgrafiklabel = $getgrafiklabel->map(function ($item) {
            //         return $item->input;
            //     })->toArray();

            //     // dataset di grafik
            //     if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
            //         $getdataset = AttributeDetail::where('attribute_id', $datagrafik->dataset)->get();
            //         $arrdataset = $getdataset->map(function ($item2) {

            //             // color     random
            //             $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

            //             $getstatistik = DataStatistik::where('attribute_detail_id', $item2->id)->get();
            //             $stat = $getstatistik->map(function ($row) {
            //                 return $row->input;
            //             })->toArray();
            //             return [
            //                 "label" => $item2->detail_attribute,
            //                 "backgroundColor" => $color_rand,
            //                 "borderColor" => $color_rand,
            //                 "data" => $stat,
            //             ];
            //         })->toArray();

            //         $label  = ["label" => $arrgrafiklabel];
            //         $grafik = $arrdataset;
            //     } else {
            //         $getdataset = DataAttribute::where('id', $datagrafik->dataset)->first();
            //         // $arrdataset = $getdataset->map(function ($item2) {

            //         // color     random
            //         $color_rand   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);

            //         $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
            //         $stat = $getstatistik->map(function ($row) {
            //             return $row->input;
            //         })->toArray();
            //         $arrdataset[] = [
            //             "label" => $getdataset->nama_attribute,
            //             "backgroundColor" => $color_rand,
            //             "borderColor" => $color_rand,
            //             "data" => $stat,
            //         ];
            //         // })->toArray();
            //         $label  = ["label" => $arrgrafiklabel];
            //         $grafik = $arrdataset;
            //     }
            // } else {
            //     $label  = [];
            //     $grafik = [];
            // }


            // $morrislabel = [];
            // $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            // $datamorris = [];

            // // GRAFIK EXTRA BAR CHART MORRIS
            // if ($datagrafik) {
            //     if ($jenis_data->globalRowSpan > 0) { // cek yg punya attribute detail
            //         $getmorris = $getdataset->map(function ($item) {
            //             $getstatistik = DataStatistik::where('attribute_detail_id', $item->id)->get();
            //             $stat = $getstatistik->map(function ($row) {
            //                 return $row->input;
            //             })->toArray();

            //             $data = [$item->detail_attribute => array_sum($stat)];
            //             return $data;
            //         })->toArray();

            //         $datamorris = [];
            //         foreach ($getmorris as $row) {
            //             $datamorris[] = $row;
            //         }
            //         $datamorris[] = ["y" => 2022];
            //         $datamorris = array_merge([], ...$datamorris);

            //         foreach ($getmorris as $labelmorris) {
            //             foreach ($labelmorris as $keymorris => $rowmorris) {
            //                 $morrislabel[] = $keymorris;
            //                 $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            //             }
            //         }
            //     } else {
            //         // $getmorris = $getdataset->map(function ($item) {
            //         $getstatistik = DataStatistik::where('attribute_id', $getdataset->id)->get();
            //         $stat = $getstatistik->map(function ($row) {
            //             return $row->input;
            //         })->toArray();

            //         $datamorris = [$getdataset->nama_attribute => array_sum($stat), "y" => $jenis_data->tahun];
            //         // return $data;
            //         // })->toArray();

            //         // $datamorris = [];
            //         // foreach ($getmorris as $row) {
            //         //     $datamorris[] = $row;
            //         // }
            //         // $datamorris[] = ["y" => 2022];
            //         // $datamorris = array_merge([], ...$datamorris);

            //         $getmorris = DataStatistik::where('attribute_id', $getdataset->id)->first();

            //         $morrislabel[] = $getmorris->attribute->nama_attribute;
            //         $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            //     }
            // } else {
            //     $color_random[]   = '#' . substr(str_shuffle('ABCDEF0123456789'), 0, 6);
            //     $datamorris = [];
            //     $morrislabel = [];
            // }
        // GRAFIK BAR CHART DINAMIS

        // compact('jenis_data', 'datagrafik', 'result', 'sum', 'tipeDataKolom', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random', 'definisi_operasional', 'cek_verif_bps', 'formVerifikasi', 'formPertanyaan', 'count_data_stat', 'cek_tipe_data_attr', 'totalThCount')

        return view('admin.data-statistik.index', compact('jenis_data', 'result', 'sum', 'tipeDataKolom', 'definisi_operasional', 'cek_verif_bps', 'formVerifikasi', 'formPertanyaan', 'count_data_stat', 'cek_tipe_data_attr', 'totalThCount'));
    }

    public function tambah($jenis_data_id)
    {
        $jenis_data = JenisData::with('data_attribute')->where('uuid', $jenis_data_id)->first();
        $list_skpd = ListSkpd::orderBy('nama_skpd', 'ASC')->get();
        $get_kecamatan = Kecamatan::get();
        $kelurahan = $get_kecamatan->map(function ($item) {
            $data     = Kelurahan::where('kode_kecamatan', $item->kode_kecamatan)->get();
            $kel_data = $data->map(function ($kel) {
                return $kel->nama_deskel;
            });
            return collect([
                "kecamatan" => $item->kecamatan,
                "kelurahan" => $kel_data
            ]);
        });

        // dd($kelurahan);

        return view('admin.data-statistik.tambah', compact('jenis_data', 'list_skpd', 'kelurahan'));
    }

    public function simpan(Request $request, $jenis_data_id)
    {
        $attribute_ids = $request->attribute_id ?? [];
        $detail_ids    = $request->attribute_detail_id ?? [];
        $inputs        = $request->input ?? [];
        $form_groups   = $request->form_group ?? [];

        // if (count($attribute_ids) === 0 || count($inputs) === 0) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'Data tidak boleh kosong'
        //     ], 422);
        // }

        $gabungan = [];
        foreach ($attribute_ids as $i => $attr_id) {
            $gabungan[] = [
                'attribute_id' => $attr_id,
                'attribute_detail_id' => $detail_ids[$i] ?? null,
                'input' => $inputs[$i] ?? null,
                'group' => $form_groups[$i] ?? 0
            ];
        }

        $grouped = collect($gabungan)->groupBy('group');
        $d = [];

        foreach ($grouped as $group => $items) {
            $kode_input = date('Y-m-d H:i:s') . $group;

            foreach ($items as $item) {
                $d[] = [
                    $jenis_data_id,
                    $item['attribute_id'],
                    $item['attribute_detail_id'],
                    $item['input'],
                    $kode_input
                ];
            }
        }

        try {
            DB::beginTransaction();

            foreach ($d as $item) {
                $data                      = new DataStatistik;
                $data->jenis_data_id       = $item[0];
                $data->attribute_id        = $item[1];
                $data->attribute_detail_id = $item[2];
                $data->input               = $item[3];
                $data->kode_input          = $item[4];
                $data->save();
            }

            DB::commit();

            $jenis_data = JenisData::find($jenis_data_id);

            return response()->json([
                'status'   => 'success',
                'message'  => 'Data berhasil disimpan',
                'redirect' => route('admin.data_statistik', $jenis_data->uuid),
                'autofocus' => true,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menyimpan data: ' . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data',
            ], 500);
        }
    }

    public function edit($uuid, $kode_input)
    {
        $jenis_data = JenisData::with('data_attribute')->where('uuid', $uuid)->first();
        $statistik  = DataStatistik::with('attribute')->with('attribute_detail')->where('kode_input', $kode_input)->get();
        $list_skpd = ListSkpd::orderBy('nama_skpd', 'ASC')->get();
        $get_kecamatan = Kecamatan::get();
        $kelurahan = $get_kecamatan->map(function ($item) {
            $data     = Kelurahan::where('kode_kecamatan', $item->kode_kecamatan)->get();
            $kel_data = $data->map(function ($kel) {
                return $kel->nama_deskel;
            });
            return collect([
                "kecamatan" => $item->kecamatan,
                "kelurahan" => $kel_data
            ]);
        });

        $data = $statistik->map(function ($item) {
            return $item;
        });

        return view('admin.data-statistik.edit', compact('jenis_data', 'data', 'kode_input', 'list_skpd', 'kelurahan'));
    }

    public function update(Request $request, $id)
    {
        $jenis_data = JenisData::where('id', $id)->first();
        $data = $request->input('data');

        try {
            DB::beginTransaction();

            $cek_data = DataStatistik::where('jenis_data_id', $id)->get();

            if ($cek_data->count() > 0) {
                $cek_data->map(function ($row) {
                    $row->delete();
                });
            }

            foreach ($data as $item) {
                $statistik                      = new DataStatistik;
                $statistik->jenis_data_id       = $id;
                $statistik->attribute_id        = $item['attribute_id'];
                $statistik->attribute_detail_id = $item['attribute_detail_id'];
                $statistik->input               = $item['input'];
                $statistik->kode_input          = $item['kode_input'];
                $statistik->save();
            }

            DB::commit();

            return response()->json([
                'status'    => 'success',
                'message'   => 'Data berhasil diubah',
                'redirect'  => route('admin.data_statistik', $jenis_data->uuid),
                'autofocus' => true,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Gagal menyimpan data: ' . $e->getMessage());

            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data',
            ], 500);
        }
    }

    public function urutkan(Request $request, $id)
    {
        foreach ($request->data as $item) {
            DataStatistik::where('kode_input', $item['kode_input'])
            ->where('jenis_data_id', $id)
            ->update(['urutan' => $item['urutan']]);
        }

        return response()->json(['status' => 'success']);
        // return response()->json($request->data);
    }

    public function hapus($id)
    {
        // VIA AJAX
        $hapus = DataStatistik::where('kode_input', $id)->get();
        if ($hapus) {
            $hapus->map(function ($item) {
                $item->delete();
            });
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false], 404);
        }

        // DataStatistik::where('kode_input', $id)->delete();

        // toastr()->success('Data berhasil dihapus');
        // return back()->with('autofocus', true);
    }

    public function hapusSemua($id)
    {
        $hapus = DB::delete("DELETE FROM data_statistik WHERE jenis_data_id = ?", [$id]);        

        if ($hapus) {
            toastr()->success('Data berhasil dihapus');
        } else {
            toastr()->error('Data gagal dihapus');
        }
        return back()->with('stat_focus', true);
    }

    public function simpan_grafik(Request $request, $jenis_data_id)
    {
        $jenis_data     = JenisData::findOrFail($jenis_data_id);
        $tahun          = $jenis_data->tahun;
        $ket_nama_label = DataAttribute::findOrFail($request->nama_label);
        $ket_dataset    = DataAttribute::findOrFail($request->dataset);

        $data                 = new Grafik;
        $data->fill($request->all());
        $data->jenis_data_id  = $jenis_data_id;
        $data->tahun          = $tahun;
        $data->ket_nama_label = $ket_nama_label->nama_attribute;
        $data->ket_dataset    = $ket_dataset->nama_attribute;
        $data->save();

        toastr()->success('Data berhasil disimpan');
        return back();
    }

    public function edit_grafik(Request $request)
    {
        $json = Grafik::where('uuid', $request->get('id'))->first();

        return response()->json($json);
    }

    public function update_grafik(Request $request, $uuid)
    {
        $data = Grafik::where('uuid', $uuid)->first();
        $data->nama_label = $request->nama_label;
        $data->dataset = $request->dataset;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return back();
    }

    // VERIFIKASI
    public function verifikasi(Request $request)
    {
        $id                = $request->id;
        $status_verifikasi = $request->status_verifikasi;
        $jawaban_1         = $request->jawaban_1;
        $jawaban_2         = $request->jawaban_2;
        $jawaban_3         = $request->jawaban_3;

        if ($status_verifikasi == "Sudah Verifikasi") {
            $data_status_verifikasi = "bps";
            $keterangan             = "";

        } else
        if ($status_verifikasi == "Perlu Perbaikan") {
            $data_status_verifikasi = "produsen data";
            $keterangan             = $request->keterangan;
        }
        
        $data                    = JenisData::whereId($id)->first();
        $data->status_verifikasi = $data_status_verifikasi;

        if ($data->update()) {
            // SIMPAN KE RIWAYAT VERIFIKASI
            $verifikasi                    = new Verifikasi;
            $verifikasi->jenis_data_id     = $id;
            $verifikasi->verifikator       = "walidata";
            $verifikasi->status_verifikasi = $status_verifikasi;
            $verifikasi->keterangan        = $keterangan;
            $verifikasi->save();

            // NOTIFIKASI
            $notifikasi = new NotifikasiController;

            // PENERIMA NOTIF
            if ($data_status_verifikasi == "produsen data") {
                $user_penerima    = $data->skpd->user_id;
                $keterangan_notif = $status_verifikasi.' : '.$keterangan;

                // ke SKPD jika Perlu Perbaikan
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $user_penerima, $keterangan_notif]);
            } else {
                $user_bps         = User::where('role_id', 4)->first();
                $user_penerima1   = $user_bps->id;
                
                $user_penerima2   = $data->skpd->walidata_pendukung->user_id;
                $keterangan_notif = $status_verifikasi;

                // ke BPS
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $user_penerima1, $keterangan_notif]);

                // ke Walidata Pendukung
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $user_penerima2, $keterangan_notif]);
                
                // ke SKPD
                $notifikasi->notif([$data->uuid, $data->jenis_data, 'Walidata', $data->skpd->user_id, $keterangan_notif]);
            }

            // FORM VERIFIKASI
            $form_verifikasi = new FormVerifikasiController;
            $form_verifikasi->simpan([$data->id, 'Walidata',
                $jawaban_1, $jawaban_2, $jawaban_3
            ]);
        }

        toastr()->success('Verifikasi Data Berhasil');
        return redirect()->route('admin.data_statistik', $data->uuid);
    }

    public function batal_verifikasi(Request $request)
    {
        $id              = $request->id;
        $uuid_jenis_data = $request->uuid_jenis_data;

        $data = JenisData::whereId($id)->first();
        $data->status_verifikasi = 'walidata';
        
        if ($data->update()) {
            $verifikasi = Verifikasi::where('jenis_data_id', $id)->where('verifikator', 'walidata')->latest()->first();
            if ($verifikasi) {
                $verifikasi->delete();
            }
            
            $form_verifikasi = FormVerifikasi::where('jenis_data_id', $id)->where('verifikator', 'Walidata')->latest()->first();
            if ($form_verifikasi) {
                $form_verifikasi->delete();
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_jenis_data)->where('dari', 'Walidata')->latest()->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Verifikasi Data Berhasil Dibatalkan');
            return redirect()->back();
        }
    }


    public function reset_verifikasi(Request $request)
    {
        $id              = $request->id;
        $uuid_jenis_data = $request->uuid;

        $data = JenisData::whereId($id)->first();
        $data->status_verifikasi = 'produsen data';
        
        if ($data->update()) {
            $verifikasi = Verifikasi::where('jenis_data_id', $id)->get();
            if ($verifikasi->count() > 0) {
                foreach ($verifikasi as $item) {
                    $item->delete();
                }
            }
            
            $form_verifikasi = FormVerifikasi::where('jenis_data_id', $id)->get();
            if ($form_verifikasi->count() > 0) {
                foreach ($form_verifikasi as $item) {
                    $item->delete();
                }
            }

            $notif = Notifikasi::where('uuid_jenis_data', $uuid_jenis_data)->get();
            if ($notif->count() > 0) {
                foreach ($notif as $item) {
                    $item->delete();
                }
            }

            toastr()->success('Reset Verifikasi Berhasil');
            return redirect()->route('admin.walidataIndex');
        }
    }

    public function import(Request $request)
    {
        if (!$request->file('file')) {
            toastr()->error('File belum dipilih');
            return redirect()->back()->with('stat_focus', true);
        }

        $file = $request->file('file');

        $allowedExtensions = ['xls', 'xlsx'];
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, $allowedExtensions)) {
            toastr()->error('Format file harus Excel (.xls atau .xlsx)');
            return redirect()->back()->with('stat_focus', true);
        }

        try {
            Excel::import(
                new DataStatistikImport($request->jenis_data_id),
                $file
            );

            toastr()->success('Import data berhasil');
        } catch (\Exception $e) {
            toastr()->error('Gagal import: ' . $e->getMessage());
        }

        return redirect()->back()->with('stat_focus', true);
    }
}
