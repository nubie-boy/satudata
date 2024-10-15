<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostUserRequest;
use App\Http\Requests\PutUserRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserBpsController extends Controller
{
    public function index()
    {
        $data = User::orderBy('id', 'DESC')->whereNotIn('role_id', [1,2,3])->get();
        return view('admin.data-user-bps.index', compact('data'));
    }

    public function store(PostUserRequest $request)
    {
        $cekduplikat = User::where('username', $request->username)->first();
        if ($cekduplikat) {
            toastr()->error('Username sudah di gunakan');
            return back();
        }

        $data            = new User;
        $data->username  = $request->username;
        $data->password  = Hash::make('banjarmasin');
        $data->role_id   = 4; // role_id user bps
        $data->save();

        toastr()->success('Data berhasil disimpan');
        return redirect()->route('admin.userBpsIndex');
    }

    public function edit(Request $request)
    {
        $get = User::where('uuid', $request->get('id'))->first();

        return response()->json($get);
    }

    public function update(PutUserRequest $request, $id)
    {
        $cekduplikat = User::where('uuid', '!=', $id)->get();
        foreach ($cekduplikat as $cek) {
            if ($cek->username == $request->username) {
                toastr()->error('Username sudah di gunakan');
                return back();
            }
        }

        $data            = User::where('uuid', $id)->first();
        $data->username = $request->username;
        $data->update();

        toastr()->success('Data berhasil diubah');
        return redirect()->route('admin.userBpsIndex');
    }

    public function destroy($id)
    {
        User::where('uuid', $id)->delete();

        toastr()->success('Data berhasil dihapus');
        return redirect()->route('admin.userBpsIndex');
    }

    public function reset($id)
    {
        $data = User::where('uuid', $id)->first();
        $data->password = Hash::make('banjarmasin');
        $data->update();

        toastr()->success('Reset Password berhasil');
        return redirect()->route('admin.userBpsIndex');
    }

}
