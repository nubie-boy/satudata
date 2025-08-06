<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{JenisData, Skpd, User, Verifikasi, DataAttribute, DefinisiOperasional, InfoGrafis, LogDownloadFile, Publikasi};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function index()
    {
        $count_data_statistik           = JenisData::count();
        $count_data_statistik_tahun_ini = JenisData::where('tahun', date('Y'))->count();
        $jenis_data                     = JenisData::orderBy('tahun', 'DESC')->orderBy('updated_at', 'DESC')->get()->take(10);
        $skpd                           = Skpd::count();
        

        // GRAFIK 1
        $grafik_jumlah_data_statistik = JenisData::selectRaw("tahun as period, COUNT(*) as total")
            ->where('status_publish', 1)
            ->groupBy('period')
            ->orderBy('period')
            ->get();

        $grafik_jumlah_data_statistik = $grafik_jumlah_data_statistik->map(function ($item) {
            return [
                'period' => $item->period,
                'total' => $item->total,
            ];
        });


        // GRAFIK 2
        $grafik_data_menurut_tema = JenisData::with('bidang_urusan')
            ->get()
            ->groupBy(function($item) {
                return $item->bidang_urusan->bidang_urusan ?? '';
            })
            ->map(function($group) {
                return [
                    'tema' => $group->first()->bidang_urusan->bidang_urusan ?? '',
                    'total' => $group->count()
                ];
            })
            ->sortByDesc('total')->values();



        // GRAFIK 3
        $grafik_data_menurut_unit_kerja = JenisData::with('skpd')
            ->get()
            ->filter(function ($item) {
                return $item->skpd && !Str::contains(Str::lower($item->skpd->nama_skpd), 'kelurahan');
            })
            ->groupBy(function ($item) {
                return $item->skpd->nama_skpd;
            })
            ->map(function ($group, $nama_skpd) {
                return [
                    'unit_kerja' => $nama_skpd,
                    'total' => $group->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();



        // GRAFIK 4
        $publikasi = Publikasi::selectRaw('YEAR(tanggal_rilis) as tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'tahun');

        $infografis = InfoGrafis::selectRaw('YEAR(created_at) as tahun, COUNT(*) as total')
            ->groupBy('tahun')
            ->pluck('total', 'tahun');

        $allYears = collect($publikasi->keys())
            ->merge($infografis->keys())
            ->unique()
            ->sort()
            ->values();

        $grafik_publikasi_infografis = $allYears->map(function ($tahun) use ($publikasi, $infografis) {
            return [
                'tahun' => (string) $tahun,
                'publikasi' => $publikasi[$tahun] ?? 0,
                'infografis' => $infografis[$tahun] ?? 0,
            ];
        });



        // GRAFIK 5
        // $rawData = LogDownloadFile::selectRaw("YEAR(created_at) as tahun, MONTH(created_at) as bulan, COUNT(*) as total")
        // ->whereYear('created_at', '>=', 2020)
        // ->groupBy(DB::raw("YEAR(created_at)"), DB::raw("MONTH(created_at)"))
        // ->get();

        $rawData = LogDownloadFile::selectRaw("YEAR(created_at) as tahun, MONTH(created_at) as bulan, COUNT(*) as total")
        ->whereYear('created_at', 2025)
        ->groupBy(DB::raw("YEAR(created_at)"), DB::raw("MONTH(created_at)"))
        ->get();

        $bulanLabels = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        
        $grafik_log_download = [];

        foreach ($bulanLabels as $bulan => $namaBulan) {
            $record = $rawData->filter(function ($item) use ($bulan) {
                return (int)$item->bulan === $bulan;
            })->first();

            $grafik_log_download[] = [
                'bulan' => $namaBulan,
                'total' => $record ? (int)$record->total : 0,
            ];
        }

        // dd($grafik_log_download);
        
        // $tahunSekarang = now()->year;
        // $tahunList = range(2020, $tahunSekarang);
        // foreach ($bulanLabels as $bulan => $namaBulan) {
        //     $baris = ['bulan' => $namaBulan];

        //     foreach ($tahunList as $index => $tahun) {
        //         $record = $rawData->filter(function ($item) use ($bulan, $tahun) {
        //             return (int)$item->bulan === $bulan && (int)$item->tahun === $tahun;
        //         })->first();

        //         $key = chr(97 + $index);
        //         $baris[$key] = $record ? (int)$record->total : 0;
        //     }

        //     $grafik_log_download[] = $baris;
        // }

        return view('admin.index', compact('count_data_statistik', 'jenis_data', 'count_data_statistik_tahun_ini', 'skpd', 'grafik_jumlah_data_statistik', 'grafik_data_menurut_tema', 'grafik_publikasi_infografis', 'grafik_data_menurut_unit_kerja', 'grafik_log_download'));
    }

    public function grafikDownloadData($tahun)
    {
        $rawData = LogDownloadFile::selectRaw("MONTH(created_at) as bulan, COUNT(*) as total")
            ->whereYear('created_at', $tahun)
            ->groupBy(DB::raw("MONTH(created_at)"))
            ->get();

        $bulanLabels = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $grafik = [];

        foreach ($bulanLabels as $bulan => $nama) {
            $record = $rawData->firstWhere('bulan', $bulan);
            $grafik[] = [
                'bulan' => $nama,
                'total' => $record ? $record->total : 0
            ];
        }

        return response()->json($grafik);
    }

    public function insertVerif()
    {
        $jenis_data = JenisData::orderBy('id', 'DESC')->get();
        foreach ($jenis_data as $item) {

            $verif = new Verifikasi;
            $verif->jenis_data_id     = $item->id;
            $verif->verifikator       = 'walidata pendukung';
            $verif->status_verifikasi = 'Sudah Verifikasi';
            $verif->keterangan        = '';
            $verif->save();

            $verif1 = new Verifikasi;
            $verif1->jenis_data_id     = $item->id;
            $verif1->verifikator       = 'walidata';
            $verif1->status_verifikasi = 'Sudah Verifikasi';
            $verif1->keterangan        = '';
            $verif1->save();

            $verif2 = new Verifikasi;
            $verif2->jenis_data_id     = $item->id;
            $verif2->verifikator       = 'bps';
            $verif2->status_verifikasi = 'Sudah Verifikasi';
            $verif2->keterangan        = '';
            $verif2->save();
        }

        toastr()->info("Berhasil");
        return back();
    }

    public function profil()
    {
        $data = User::where('id', Auth::user()->id)->first();
        return view('admin.profil.index', compact('data'));
    }

    public function edit_username(Request $request, $id)
    {
        $data = User::where('uuid', $id)->first();

        if ($request->username) {
            $messages = [
                'unique'     => 'Username sudah digunakan',
                'alpha_dash' => 'Username tidak boleh menggunakan karakter spasi',
                'required'   => ':attribute tidak boleh kosong',
            ];

            $validasi = Validator::make($request->all(), [
                'username'  => 'required|alpha_dash|unique:user,username,' . $id,
                'password'  => 'required'
            ], $messages);

            if ($validasi->fails()) {
                return back()
                    ->withErrors($validasi)
                    ->withInput();
            }
        }

        if (Hash::check($request->password, $data->password)) {
            $data->username = $request->username;
            $data->update();

            toastr()->success('Username Diubah');
            return back();
        } else {
            toastr()->info("Konfirmasi password salah!");
            return back();
        }
    }

    public function edit_password(Request $request, $id)
    {
        $messages = [
            'required'                 =>  ':attribute tidak boleh kosong',
            'min'                      =>  ':attribute minimal 3 karakter'
        ];

        $validasi = Validator::make($request->all(), [
            'password_lama'            => 'required',
            'password_baru'            => 'required|min:3',
            'konfirmasi_password_baru' => 'required|min:3'
        ], $messages);

        if ($validasi->fails()) {
            return back()
                ->withErrors($validasi);
        }


        $user = User::where('uuid', $id)->first();
        $cek  = Hash::check($request->password_lama, $user->password);
        if ($cek) {
            if ($request->password_baru == $request->konfirmasi_password_baru) {
                $user->password = Hash::make($request->password_baru);
                $user->update();
                toastr()->success("Password Diubah");
                return back();
            } else {
                toastr()->info("Password baru dan konfirmasi password tidak sama!");
                return back();
            }
        } else {
            toastr()->info("Password lama salah!");
            return back();
        }
    }

    public function reset_all_password()
    {
        $get = User::where('role_id', '!=', 1)->get();
        $data = $get->map(function ($item) {
            $item->password = Hash::make('banjarmasin');
            $item->update();

            return true;
        });

        toastr()->success("Password di reset = banjarmasin");
        return back();
    }

    public function copyDefOp()
    {
        $attr = DataAttribute::get()->map(function ($item) {
            $cek = DefinisiOperasional::where('jenis_data_id', $item->jenis_data_id)->where('variabel', $item->nama_attribute)->first();
            if (empty($cek)) {
                $defop                = new DefinisiOperasional;
                $defop->jenis_data_id = $item->jenis_data_id;
                $defop->variabel      = $item->nama_attribute;
                $defop->save();
            }
        });

        toastr()->success("Copy DefOp Berhasil");
        return back();
    }
}
