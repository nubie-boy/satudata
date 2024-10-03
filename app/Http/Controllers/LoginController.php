<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function ceklogin(Request $request)
    {
        // if ($request->input('cf-turnstile-response')) {
        //     Request()->validate(
        //         [
        //             'username' => 'required',
        //             'password' => 'required',
        //         ]
        //     );

            $kredensil = $request->only('username', 'password');

            if (Auth::attempt($kredensil)) {
                if (Auth::user()->role_id == 1) {
                    return redirect()->intended('admin');
                } elseif (Auth::user()->role_id == 2) {
                    return redirect()->intended('user');
                } elseif (Auth::user()->role_id == 3) {
                    return redirect()->intended('walidataPendukung');
                } elseif (Auth::user()->role_id == 4) {
                    return redirect()->intended('bps');
                } else {
                    toastr()->error('Username Atau Password Tidak Ditemukan!');
                    return redirect()->route('login'); 
                }
            } else {
                toastr()->error('Username Atau Password Tidak Ditemukan!');
                return redirect()->route('login');
            }
        // } else {
        //     toastr()->error("Required Captcha");
        //     return back();
        // }
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        Auth::logout();
        toastr()->info('Anda Telah Logout');
        // return redirect()->route('landing.index');
        return redirect()->route('login');
    }
}
