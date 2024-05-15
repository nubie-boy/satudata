<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RumahSewaController extends Controller
{
    public function index()
    {
        $response = Http::withOptions([
            'verify' => false,
        ])->get('https://sip-kawan.banjarmasinkota.go.id/api/data/rumahSewa')->json();

        foreach ($response as $data) {
            foreach ($data as $row) {
                $result[] = [
                    "jenis" => $row['jenis'],
                    "kecamatan" => $row['kecamatan']['kecamatan'],
                    "kelurahan" => $row['kelurahan']['nama_deskel'],
                    "luas_hunian" => $row['luas_hunian'],
                    "jumlah_hunian" => $row['jumlah_hunian'],
                    "tarif_sewa" => $row['tarif_sewa'],
                ];
            }
        }

        return view('admin.rumah-sewa.index', compact('result'));
    }
}
