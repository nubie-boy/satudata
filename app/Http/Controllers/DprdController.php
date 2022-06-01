<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{
    Dprd_Jml_Anggota_Pp_Jk,
    Dprd_Jml_Anggota_Umur_Jk,
    Dprd_Jml_Anggota_Fraksi,
    Dprd_Jml_Anggota_Pendidikan,
    Dprd_Jml_Anggota_Komisi,
    Dprd_Jml_Rapat_Paripurna,
    Dprd_Jml_Keputusan_Inisiatif,
    Dprd_Jml_Kegiatan,
    Dprd_Jml_Keputusan,
    Dprd_Jml_Produk_Hukum
};

class DprdController extends Controller
{
    //---------------------- JUMLAH ANGGOTA BERDASARKAN PARTAI POLITIK DAN JENIS KELAMIN -------------------------//
    public function jml_anggota_pp_jk(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
            $data  = Dprd_Jml_Anggota_Pp_Jk::where('tahun', $tahun)->get();
        } else {
            $tahun = date('Y');
            $data  = Dprd_Jml_Anggota_Pp_Jk::where('tahun', $tahun)->get();
        }

        $total_laki_laki = $data->sum('jk_laki_laki');
        $total_perempuan = $data->sum('jk_perempuan');
        $total           = $data->sum('jumlah');

        return view('admin.dprd.jml_anggota_pp_jk.index', compact('data', 'tahun', 'total_laki_laki', 'total_perempuan', 'total'));
    }

    public function jml_anggota_pp_jk_tambah()
    {
        return view('admin.dprd.jml_anggota_pp_jk.tambah');
    }

    public function jml_anggota_pp_jk_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Anggota_Pp_Jk::where('partai_politik', $request->partai_politik)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Anggota_Pp_Jk;
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_anggota_pp_jk');
    }

    public function jml_anggota_pp_jk_edit($id)
    {
        $data = Dprd_Jml_Anggota_Pp_Jk::find($id);
        return view('admin.dprd.jml_anggota_pp_jk.edit', compact('data'));
    }

    public function jml_anggota_pp_jk_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Anggota_Pp_Jk::where('id', '!=', $id)->where('partai_politik', $request->partai_politik)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Anggota_Pp_Jk::find($id);
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_anggota_pp_jk');
    }

    public function jml_anggota_pp_jk_hapus($id)
    {
        Dprd_Jml_Anggota_Pp_Jk::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_anggota_pp_jk');
    }




    //---------------------- JUMLAH ANGGOTA BERDASARKAN UMUR DAN JENIS KELAMIN -------------------------//
    public function jml_anggota_umur_jk(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
            $data  = Dprd_Jml_Anggota_Umur_Jk::where('tahun', $tahun)->get();
        } else {
            $tahun = date('Y');
            $data  = Dprd_Jml_Anggota_Umur_Jk::where('tahun', $tahun)->get();
        }

        $total_laki_laki = $data->sum('jk_laki_laki');
        $total_perempuan = $data->sum('jk_perempuan');
        $total           = $data->sum('jumlah');

        return view('admin.dprd.jml_anggota_umur_jk.index', compact(
            'data',
            'tahun',
            'total_laki_laki',
            'total_perempuan',
            'total'
        ));
    }

    public function jml_anggota_umur_jk_tambah()
    {
        return view('admin.dprd.jml_anggota_umur_jk.tambah');
    }

    public function jml_anggota_umur_jk_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Anggota_Umur_Jk::where('umur', $request->umur)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Anggota_Umur_Jk;
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_anggota_umur_jk');
    }

    public function jml_anggota_umur_jk_edit($id)
    {
        $data = Dprd_Jml_Anggota_Umur_Jk::find($id);
        return view('admin.dprd.jml_anggota_umur_jk.edit', compact('data'));
    }

    public function jml_anggota_umur_jk_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Anggota_Umur_Jk::where('id', '!=', $id)->where('umur', $request->umur)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Anggota_Umur_Jk::find($id);
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_anggota_umur_jk');
    }

    public function jml_anggota_umur_jk_hapus($id)
    {
        Dprd_Jml_Anggota_Umur_Jk::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_anggota_umur_jk');
    }





    //---------------------- JUMLAH ANGGOTA BERDASARKAN FRAKSI -------------------------//
    public function jml_anggota_fraksi(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Anggota_Fraksi::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_anggota_fraksi.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_anggota_fraksi_tambah()
    {
        return view('admin.dprd.jml_anggota_fraksi.tambah');
    }

    public function jml_anggota_fraksi_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Anggota_Fraksi::where('nama_fraksi', $request->nama_fraksi)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Anggota_Fraksi;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_anggota_fraksi');
    }

    public function jml_anggota_fraksi_edit($id)
    {
        $data = Dprd_Jml_Anggota_Fraksi::find($id);
        return view('admin.dprd.jml_anggota_fraksi.edit', compact('data'));
    }

    public function jml_anggota_fraksi_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Anggota_Fraksi::where('id', '!=', $id)->where('nama_fraksi', $request->nama_fraksi)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Anggota_Fraksi::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_anggota_fraksi');
    }

    public function jml_anggota_fraksi_hapus($id)
    {
        Dprd_Jml_Anggota_Fraksi::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_anggota_fraksi');
    }





    //---------------------- JUMLAH ANGGOTA BERDASARKAN PENDIDIKAN DAN JENIS KELAMIN -------------------------//
    public function jml_anggota_pendidikan(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }
        $data  = Dprd_Jml_Anggota_Pendidikan::where('tahun', $tahun)->get();

        $total_laki_laki = $data->sum('jk_laki_laki');
        $total_perempuan = $data->sum('jk_perempuan');
        $total           = $data->sum('jumlah');

        return view('admin.dprd.jml_anggota_pendidikan_jk.index', compact(
            'data',
            'tahun',
            'total_laki_laki',
            'total_perempuan',
            'total'
        ));
    }

    public function jml_anggota_pendidikan_tambah()
    {
        return view('admin.dprd.jml_anggota_pendidikan_jk.tambah');
    }

    public function jml_anggota_pendidikan_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Anggota_Pendidikan::where('pendidikan', $request->pendidikan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Anggota_Pendidikan;
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_anggota_pendidikan');
    }

    public function jml_anggota_pendidikan_edit($id)
    {
        $data = Dprd_Jml_Anggota_Pendidikan::find($id);
        return view('admin.dprd.jml_anggota_pendidikan_jk.edit', compact('data'));
    }

    public function jml_anggota_pendidikan_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Anggota_Pendidikan::where('id', '!=', $id)->where('pendidikan', $request->pendidikan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Anggota_Pendidikan::find($id);
        $data->fill($request->all());
        $data->jumlah = $request->jk_laki_laki + $request->jk_perempuan;
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_anggota_pendidikan');
    }

    public function jml_anggota_pendidikan_hapus($id)
    {
        Dprd_Jml_Anggota_Pendidikan::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_anggota_pendidikan');
    }





    //---------------------- JUMLAH ANGGOTA BERDASARKAN KOMISI -------------------------//
    public function jml_anggota_komisi(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Anggota_Komisi::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_anggota_komisi.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_anggota_komisi_tambah()
    {
        return view('admin.dprd.jml_anggota_komisi.tambah');
    }

    public function jml_anggota_komisi_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Anggota_Komisi::where('nama_komisi', $request->nama_komisi)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Anggota_Komisi;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_anggota_komisi');
    }

    public function jml_anggota_komisi_edit($id)
    {
        $data = Dprd_Jml_Anggota_Komisi::find($id);
        return view('admin.dprd.jml_anggota_komisi.edit', compact('data'));
    }

    public function jml_anggota_komisi_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Anggota_Komisi::where('id', '!=', $id)->where('nama_komisi', $request->nama_komisi)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Anggota_Komisi::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_anggota_komisi');
    }

    public function jml_anggota_komisi_hapus($id)
    {
        Dprd_Jml_Anggota_Komisi::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_anggota_komisi');
    }






    //---------------------- JUMLAH RAPAT PARIPURNA -------------------------//
    public function jml_rapat_paripurna(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Rapat_Paripurna::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_rapat_paripurna.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_rapat_paripurna_tambah()
    {
        return view('admin.dprd.jml_rapat_paripurna.tambah');
    }

    public function jml_rapat_paripurna_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Rapat_Paripurna::where('jenis_rapat', $request->jenis_rapat)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Rapat_Paripurna;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_rapat_paripurna');
    }

    public function jml_rapat_paripurna_edit($id)
    {
        $data = Dprd_Jml_Rapat_Paripurna::find($id);
        return view('admin.dprd.jml_rapat_paripurna.edit', compact('data'));
    }

    public function jml_rapat_paripurna_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Rapat_Paripurna::where('id', '!=', $id)->where('jenis_rapat', $request->jenis_rapat)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Rapat_Paripurna::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_rapat_paripurna');
    }

    public function jml_rapat_paripurna_hapus($id)
    {
        Dprd_Jml_Rapat_Paripurna::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_rapat_paripurna');
    }




    //---------------------- JUMLAH KEPUTUSAN INISIATIF -------------------------//
    public function jml_keputusan_inisiatif(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Keputusan_Inisiatif::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_keputusan_inisiatif.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_keputusan_inisiatif_tambah()
    {
        return view('admin.dprd.jml_keputusan_inisiatif.tambah');
    }

    public function jml_keputusan_inisiatif_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Keputusan_Inisiatif::where('uraian', $request->uraian)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Keputusan_Inisiatif;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_keputusan_inisiatif');
    }

    public function jml_keputusan_inisiatif_edit($id)
    {
        $data = Dprd_Jml_Keputusan_Inisiatif::find($id);
        return view('admin.dprd.jml_keputusan_inisiatif.edit', compact('data'));
    }

    public function jml_keputusan_inisiatif_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Keputusan_Inisiatif::where('id', '!=', $id)->where('uraian', $request->uraian)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Keputusan_Inisiatif::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_keputusan_inisiatif');
    }

    public function jml_keputusan_inisiatif_hapus($id)
    {
        Dprd_Jml_Keputusan_Inisiatif::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_keputusan_inisiatif');
    }




    //---------------------- JUMLAH KEGIATAN MENURUT JENISNYA -------------------------//
    public function jml_kegiatan(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Kegiatan::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_kegiatan.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_kegiatan_tambah()
    {
        return view('admin.dprd.jml_kegiatan.tambah');
    }

    public function jml_kegiatan_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Kegiatan::where('jenis_kegiatan', $request->jenis_kegiatan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Kegiatan;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_kegiatan');
    }

    public function jml_kegiatan_edit($id)
    {
        $data = Dprd_Jml_Kegiatan::find($id);
        return view('admin.dprd.jml_kegiatan.edit', compact('data'));
    }

    public function jml_kegiatan_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Kegiatan::where('id', '!=', $id)->where('jenis_kegiatan', $request->jenis_kegiatan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Kegiatan::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_kegiatan');
    }

    public function jml_kegiatan_hapus($id)
    {
        Dprd_Jml_Kegiatan::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_kegiatan');
    }





    //---------------------- JUMLAH KEPUTUSAN MENURUT JENISNYA -------------------------//
    public function jml_keputusan(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Keputusan::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_keputusan.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_keputusan_tambah()
    {
        return view('admin.dprd.jml_keputusan.tambah');
    }

    public function jml_keputusan_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Keputusan::where('jenis_kegiatan', $request->jenis_kegiatan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Keputusan;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_keputusan');
    }

    public function jml_keputusan_edit($id)
    {
        $data = Dprd_Jml_Keputusan::find($id);
        return view('admin.dprd.jml_keputusan.edit', compact('data'));
    }

    public function jml_keputusan_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Keputusan::where(
            'id',
            '!=',
            $id
        )->where('jenis_kegiatan', $request->jenis_kegiatan)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Keputusan::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_keputusan');
    }

    public function jml_keputusan_hapus($id)
    {
        Dprd_Jml_Keputusan::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_keputusan');
    }





    //---------------------- JUMLAH PRODUK HUKUM -------------------------//
    public function jml_produk_hukum(Request $request)
    {
        if ($request->tahun) {
            $tahun = $request->tahun;
        } else {
            $tahun = date('Y');
        }

        $data      = Dprd_Jml_Produk_Hukum::where('tahun', $tahun)->get();

        $total     = $data->sum('jumlah');

        return view('admin.dprd.jml_produk_hukum.index', compact(
            'data',
            'tahun',
            'total'
        ));
    }

    public function jml_produk_hukum_tambah()
    {
        return view('admin.dprd.jml_produk_hukum.tambah');
    }

    public function jml_produk_hukum_simpan(Request $request)
    {
        $cek  = Dprd_Jml_Produk_Hukum::where('nama_produk_hukum', $request->nama_produk_hukum)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back()->withInput();
        }

        $data = new Dprd_Jml_Produk_Hukum;
        $data->fill($request->all());
        $data->save();

        toastr()->success('Data Berhasil Disimpan');
        return redirect()->route('admin.dprd.jml_produk_hukum');
    }

    public function jml_produk_hukum_edit($id)
    {
        $data = Dprd_Jml_Produk_Hukum::find($id);
        return view('admin.dprd.jml_produk_hukum.edit', compact('data'));
    }

    public function jml_produk_hukum_update(Request $request, $id)
    {
        $cek = Dprd_Jml_Produk_Hukum::where('id', '!=', $id)->where('nama_produk_hukum', $request->nama_produk_hukum)->where('tahun', $request->tahun)->first();
        if ($cek) {
            toastr()->error('Data sudah ada');
            return back();
        }

        $data = Dprd_Jml_Produk_Hukum::find($id);
        $data->fill($request->all());
        $data->update();

        toastr()->success('Data Berhasil Diubah');
        return redirect()->route('admin.dprd.jml_produk_hukum');
    }

    public function jml_produk_hukum_hapus($id)
    {
        Dprd_Jml_Produk_Hukum::find($id)->delete();

        toastr()->success('Data Berhasil Dihapus');
        return redirect()->route('admin.dprd.jml_produk_hukum');
    }
}
