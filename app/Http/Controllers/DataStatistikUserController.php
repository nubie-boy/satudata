<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{
    AttributeDetail, DataAttribute, DataStatistik, DefinisiOperasional, 
    FormPertanyaan, FormVerifikasi, Grafik, JenisData, 
    Verifikasi, ListSkpd, Kecamatan, Kelurahan
};
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Http\Controllers\NotifikasiController;
use Illuminate\Support\Facades\Auth;

class DataStatistikUserController extends Controller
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

    public function index($jenis_data_id)
    {
        // UPDATE STATUS BACA NOTIF
        $notifikasi = new NotifikasiController;
        $notifikasi->update_status_baca($jenis_data_id, Auth::user()->id);

        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();
        $definisi_operasional = DefinisiOperasional::with('attribute')->where('jenis_data_id', $jenis_data->id)->get();
        // $definisi_operasional = DefinisiOperasional::where('definisi_operasional.jenis_data_id', $jenis_data->id)
        //     ->leftjoin('attribute', 'definisi_operasional.attribute_id', '=', 'attribute.id')
        //     ->orderByRaw('CASE WHEN attribute.urutan IS NULL OR attribute.urutan = 0 THEN 1 ELSE 0 END')
        //     ->orderBy('attribute.urutan', 'asc')
        //     ->orderBy('attribute.id', 'asc')
        //     ->select('definisi_operasional.*', 'attribute.urutan')
        //     ->get();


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

        // CEK VERIFIKASI PERLU PERBAIKAI (LATEST)
        $cek_sts_verif = Verifikasi::where('jenis_data_id', $jenis_data->id)->latest()->first();

        // FORM VERIFIKASI
        $formVerifikasi = FormVerifikasi::where('jenis_data_id', $jenis_data->id)->get();
        $formPertanyaan = FormPertanyaan::orderBy('nomor', 'ASC')->get();

        // dd($jenis_data->data_attribute);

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
                'data_statistik.id',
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
        })->sortBy('urutan')->values();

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

        // dd($morrislabel);


        return view('user.data-statistik.index', compact('definisi_operasional', 'jenis_data', 'datagrafik', 'result', 'sum', 'tipeDataKolom', 'grafik', 'label', 'datamorris', 'morrislabel', 'color_random', 'cek_sts_verif', 'formVerifikasi', 'formPertanyaan', 'count_data_stat', 'cek_tipe_data_attr', 'totalThCount'));
    }

    public function tambah($jenis_data_id)
    {
        $jenis_data = JenisData::with('data_attribute')->where('uuid', $jenis_data_id)->first();
        return view('user.data-statistik.tambah', compact('jenis_data'));
    }

    public function simpan(Request $request, $jenis_data_id)
    {
        $d = [];

        $attribute_ids = $request->attribute_id;
        $detail_ids    = $request->attribute_detail_id;
        $inputs        = $request->input;
        $form_groups   = $request->form_group;

        // Gabungkan semua input ke dalam satu array data
        $gabungan = [];
        foreach ($attribute_ids as $i => $attr_id) {
            $gabungan[] = [
                'attribute_id' => $attr_id,
                'attribute_detail_id' => $detail_ids[$i] ?? null,
                'input' => $inputs[$i] ?? null,
                'group' => $form_groups[$i] ?? 0
            ];
        }

        // Kelompokkan berdasarkan group
        $grouped = collect($gabungan)->groupBy('group');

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

        // dd($inputs, $d);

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
        return redirect()->route('user.data_statistik', $jenis_data->uuid)->with('autofocus', true);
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

        return view('user.data-statistik.edit', compact('jenis_data', 'data', 'kode_input'));
    }

    public function update(Request $request, $id)
    {
        $d = [];

        $attribute_ids = $request->attribute_id_edit;
        $detail_ids    = $request->attribute_detail_id_edit;
        $inputs        = $request->input_edit;
        $form_groups   = $request->form_group_edit;

        // Gabungkan semua input ke dalam satu array data
        $gabungan = [];
        foreach ($attribute_ids as $i => $attr_id) {
            $gabungan[] = [
                'attribute_id' => $attr_id,
                'attribute_detail_id' => $detail_ids[$i] ?? null,
                'input' => $inputs[$i] ?? null,
                'group' => $form_groups[$i] ?? 0
            ];
        }

        // Kelompokkan berdasarkan group
        $grouped = collect($gabungan)->groupBy('group');

        // Ambil semua kode_input lama, diurutkan berdasar waktu input (id)
        $kode_inputs_lama = DataStatistik::where('jenis_data_id', $id)
            ->select('kode_input')
            ->groupBy('kode_input')
            ->orderByRaw('min(id)') // jaga urutan aslinya
            ->pluck('kode_input')
            ->values();

        foreach ($grouped as $group => $items) {
            $kode_input = $kode_inputs_lama[$group] ?? date('Y-m-d H:i:s') . $group;

            foreach ($items as $item) {
                $d[] = [
                    $id,
                    $item['attribute_id'],
                    $item['attribute_detail_id'],
                    $item['input'],
                    $kode_input
                ];
            }
        }

        $cek_data = DataStatistik::where('jenis_data_id', $id)->get();

        if ($cek_data->count() > 0) {
            $cek_data->map(function ($item) {
                $item->delete();
            });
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

        $jenis_data = JenisData::where('id', $id)->first();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('user.data_statistik', $jenis_data->uuid)->with('autofocus', true);
    }

     public function urutkan(Request $request, $id)
    {
        foreach ($request->data as $item) {
            DataStatistik::where('kode_input', $item['kode_input'])
            ->where('jenis_data_id', $id)
            ->update(['urutan' => $item['urutan']]);
        }

        return response()->json(['status' => 'success']);
    }

    public function hapus($id)
    {
        $hapus = DataStatistik::where('kode_input', $id)->get();
        if ($hapus) {
            $hapus->map(function ($item) {
                $item->delete();
            });
            return response()->json(['success' => true]);
        } else {
            return response()->json(['success' => false], 404);
        }
    }

    public function hapusSemua($id)
    {
        $hapus = DataStatistik::where('jenis_data_id', $id)->delete();

        if ($hapus) {
            toastr()->success('Data berhasil dihapus');
        } else {
            toastr()->error('Data gagal dihapus');
        }
        return back()->with('autofocus', true);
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
        return back()->with('autofocusGrafik', true);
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
        return back()->with('autofocusGrafik', true);
    }

    public function cetak($jenis_data_id)
    {
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();
        $globalRowSpan  = 0;

        $jenis_data->data_attribute->map(function ($item) use ($globalRowSpan, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {

                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
                $jenis_data['globalRowSpan'] = $globalRowSpan;
            } else {
                $jenis_data['globalRowSpan'] = $globalRowSpan;
                $item['set_rowspan'] = $globalRowSpan;
            }
            return $jenis_data;
            return $item;
        });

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
        if ($jenis_data->globalRowSpan > 0) {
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
        } else {
            $getsum = DataStatistik::select('attribute_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_id = '$item->attribute_id' AND input REGEXP '^-?[0-9]+$' GROUP BY kode_input AND attribute_id");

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

        // dd($morrislabel);


        return view('user.data-statistik.cetak', compact('jenis_data', 'result', 'sum'));
    }
}
