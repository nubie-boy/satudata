<?php

namespace App\Http\Controllers;

use App\Imports\DataKesehatanImport;
use App\Models\DataKesehatan;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class DataKesehatanController extends Controller
{
    public function index()
    {
        $data = DataKesehatan::orderBy('id', 'DESC')->get();

        return view('admin.data-kesehatan.index', compact('data'));
    }

    public function detail($id)
    {
        $data = DataKesehatan::where('uuid', $id)->first();

        foreach ($data->data as $key => $value)
        {
            $keys = array_keys($value);
        }

        // dd($d);

        return view('admin.data-kesehatan.detail', compact('data', 'keys'));
    }

    public function import(Request $request)
    {
        if ($request->hasFile('file')) {

            $this->validate($request, [
                'file' => 'required|mimes:csv,xls,xlsx'
            ], $messages = [
                'file.required' => ':attribute tidak boleh kosong',
                'file.mimes'    => 'format :attribute harus csv, xls, xlxs',
            ]);

            $file = $request->file('file');

            // membuat nama file unik
            $nama_file = $file->hashName();

            //temporary file
            $path = $file->storeAs('public/data-kesehatan/',$nama_file);

            // import data
            $import = Excel::import(new DataKesehatanImport, public_path('storage/data-kesehatan/'.$nama_file));

            // PAKAI PARAMETER
            // $import = Excel::import(new DataKesehatanImport($request->judul, $request->start_row), public_path('storage/data-kesehatan/'.$nama_file));

            //remove from server
            Storage::delete($path);

            if($import) {
                toastr()->success('Data berhasil di import');
            } else {
                toastr()->error('Data berhasil di import');
            }
            return redirect()->route('admin.dataKesehatanIndex');
        }
    }

    public function hapus($id)
    {
        $data = DataKesehatan::where('uuid', $id)->delete();

        toastr()->success('Data berhasil di hapus');
        return redirect()->back();
    }
}
