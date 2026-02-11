<?php

namespace App\Http\Controllers;

use App\Models\ListSkpd;
use App\Models\Renduk;
use App\Models\RendukDetail;
use App\Models\Skpd;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RendukAdminController extends Controller
{
    public function index()
    {
        $data = Renduk::get();

        return view('admin.renduk.index', compact('data'));
    }

    public function tarikDataSkpd()
    {
        $data = Skpd::where('nama_skpd', 'NOT LIKE', '%Kelurahan%')->orderBy('nama_skpd')->get()
            ->map(function ($item) {
                Renduk::create([
                    'skpd_id' => $item->id,
                ]);
            });

        if ($data) {
            toastr()->success('Tarik data SKPD berhasil');
        } else {
            toastr()->error('Tarik data SKPD gagal');
        }

        return redirect()->back();
    }

    public function detail($id)
    {
        $renduk = Renduk::where('uuid',$id)->first();
        $data   = RendukDetail::where('renduk_id', $renduk->id)->get();

        return view('admin.renduk.detail', compact('renduk', 'data'));
    }

    public function simpan(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'nama_data.*'        => 'required',
            'produsen_data.*'    => 'required',
            'klasifikasi_data.*' => 'required',
            'satuan.*'           => 'required',
        ]);

        foreach($request->nama_data as $i => $nama){

        RendukDetail::create([
            'nama_data'        => $nama,
            'renduk_id'        => $request->renduk_id,
            'produsen_data'    => $request->produsen_data[$i],
            'klasifikasi_data' => $request->klasifikasi_data[$i],
            'satuan'           => $request->satuan[$i],
            'nilai_2025'       => $request->nilai_2025[$i],
            ]);
        }

        toastr()->success('Data berhasil disimpan');
        return redirect()->back();
    }

    public function update(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'nama_data_edit.*'        => 'required',
            'produsen_data_edit.*'    => 'required',
            'klasifikasi_data_edit.*' => 'required',
            'satuan_edit.*'           => 'required',
        ]);

        $renduk_id = $request->renduk_id;

        DB::transaction(function () use ($request, $renduk_id) {

            RendukDetail::where('renduk_id', $renduk_id)->delete();


            foreach ($request->nama_data_edit as $i => $nama) {

                RendukDetail::create([
                    'renduk_id'        => $renduk_id,
                    'nama_data'        => $nama,
                    'produsen_data'    => $request->produsen_data_edit[$i],
                    'klasifikasi_data' => $request->klasifikasi_data_edit[$i],
                    'satuan'           => $request->satuan_edit[$i],
                    'nilai_2025'       => $request->nilai_2025_edit[$i],
                ]);
            }
        });

        toastr()->success('Data berhasil diubah');
        return redirect()->back();
    }


    public function hapus($id)
    {
        RendukDetail::findOrFail($id)->delete();

        return response()->json(['success' => true]);
    }


    public function hapusSemua($id)
    {
        $hapus = DB::delete("DELETE FROM renduk_detail WHERE renduk_id = ?", [$id]);        

        if ($hapus) {
            toastr()->success('Data berhasil dihapus');
        } else {
            toastr()->error('Data gagal dihapus');
        }
        // return back()->with('autofocus', true);
        return back();
    }
}
