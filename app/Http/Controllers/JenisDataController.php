<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{BidangUrusan, FormVerifikasi, JenisData, Notifikasi, Skpd, Verifikasi};

class JenisDataController extends Controller
{
    public function index()
    {
        $data = JenisData::orderBy('tahun', 'DESC')->orderBy('id', 'DESC')->paginate(10);
        $data = $data->appends(request()->except('page'));

        $count_all_data = JenisData::count();

        return view('admin.jenis-data.index', compact('data', 'count_all_data'));
    }

    public function index_cari(Request $request)
    {
        $keyword = $request->query('k');
        // $data    = JenisData::orderBy('tahun', 'DESC')->orderBy('id', 'DESC')->where("jenis_data", 'like', '%'.$keyword. '%')->get();
        $data = JenisData::where(function($query) use ($keyword) {
        $query->where('jenis_data', 'like', "%$keyword%");
        })
        ->orWhereHas('skpd', function($query) use ($keyword) {
            $query->where('nama_skpd', 'like', "%$keyword%");
        })
        ->orderBy('tahun', 'DESC')
        ->orderBy('id', 'DESC')
        ->get();


        return view('admin.jenis-data.index', compact('data'));
    }

    public function tambah()
    {
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();
        $bidang_urusan = BidangUrusan::orderBy('bidang_urusan', 'ASC')->get();
        return view('admin.jenis-data.tambah', compact('skpd', 'bidang_urusan'));
    }
    
    public function simpan(Request $request)
    {
        $cekduplikat = JenisData::where('jenis_data', $request->jenis_data)->where('skpd_id', $request->skpd_id)->where('tahun', $request->tahun)->first();
        if ($cekduplikat) {
            toastr()->error('Jenis data sudah ada');
            return back();
        }

        JenisData::create($request->all());

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.jenis_data');
    }

    public function edit($id)
    {
        $data = JenisData::whereUuid($id)->first();
        $skpd = Skpd::orderBy('nama_skpd', 'ASC')->get();
        $bidang_urusan = BidangUrusan::orderBy('bidang_urusan', 'ASC')->get();
        return view('admin.jenis-data.edit', compact('data', 'skpd', 'bidang_urusan'));
    }

    public function update(Request $request, $id)
    {
        $cekduplikat = JenisData::where('id', '!=', $id)->where('jenis_data', $request->jenis_data)->where('skpd_id', $request->skpd_id)->where('tahun', $request->tahun)->first();
        if ($cekduplikat) {
            toastr()->error('Jenis data sudah ada');
            return back();
        }

        $data = JenisData::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.jenis_data');
    }

    public function hapus($id)
    {
        $data = JenisData::whereUuid($id)->first();

        // HAPUS JAWABAN DI FORM VERIFIKASI
        $form_verif = FormVerifikasi::where('jenis_data_id', $data->id)->get();
        if ($form_verif->count() > 0) {
            foreach ($form_verif as $item) {
                $item->delete();
            }
        }

        // HAPUS VERIFIKASI
        $verif = Verifikasi::where('jenis_data_id', $data->id)->get();
        if ($verif->count() > 0) {
            foreach ($verif as $item) {
                $item->delete();
            }
        }

        // HAPUS NOTIFIKASI
        $notif = Notifikasi::where('uuid_jenis_data', $id)->get();
        if ($notif->count() > 0) {
            foreach ($notif as $item) {
                $item->delete();
            }
        }

        $data->delete();

        // if ($data->data_attribute()->exists()) {
        //     toastr()->error('Jenis data tidak bisa di hapus karena telah digunakan');
        //     return back();
        // } else {
        //     $data->delete();
        // }

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.jenis_data');
    }

    public function edit_catatan(Request $request)
    {
        $data = JenisData::select('catatan')->where('uuid', $request->input('id'))->first();

        return response()->json($data);
    }

    public function update_catatan(Request $request, $uuid)
    {
        $data = JenisData::where('uuid', $uuid)->first();
        $data->catatan = $request->catatan;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->back()->with('def_catatan', true);;
    }
}
