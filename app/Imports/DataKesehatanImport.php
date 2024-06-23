<?php

namespace App\Imports;

use App\Models\DataKesehatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithUpsertColumns;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

use Maatwebsite\Excel\Concerns\WithMappedCells;

class DataKesehatanImport implements ToCollection
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    // protected $judul;
    // protected $start_row;

    // public function __construct($judul, $start_row)
    // {
    //     $this->judul     = $judul;
    //     $this->start_row = $start_row;
    // }

    // public function mapping(): array
    // {
    //     return [
    //         'jenis'  => 'B9',
    //         'jenis_penyakit' => 'C9',
    //         'total' => 'D9',
    //     ];
    // }

    public function collection(Collection $rows)
    {
        $i = 9;
        foreach ($rows as $key => $val) 
        {
            // AMBIL JUDUL
            if ($key+1 == 2) {
                $judul[] = $val;
            }

            // AMBIL TABEL HEAD
            if ($key+1 == 7) {
                $data[] = $val;
            }

            // AMBIL RECORD
            if ($key+1 >= 9 AND $key < 18) {
                $data2[] = $val;
            }
            
        }

        // AMBIL JUDUL
        foreach ($judul as $item) {
            $filter_judul = $item->filter(function ($value, $key) {
                return $value != null;
            })->toArray();
        }

        foreach ($filter_judul as $judul) {
            $judul_file = $judul;
        }

        // AMBIL TABEL HEAD
        foreach ($data as $item) {
            $filtered = $item->filter(function ($value, $key) {
                return $value != null;
            })->toArray();
        }

        // AMBIL RECORD
        foreach ($data2 as $item) {
            $filtered1[] = $item->filter(function ($value, $key) {
                return $value != null;
            })->toArray();
        }

        // GABUNG JUDUL DAN RECORD
        foreach ($filtered1 as $row) {
            $d[] = array_combine($filtered, $row);
        }

        $data_json = $d;

        // dd($judul_file, $filtered, $filtered1, json_encode($d));
        $save = new DataKesehatan;
        $save->judul = $judul_file;
        $save->start_row = 9;
        $save->data = $data_json;
        $save->save();
    }

    // public function model(array $row)
    // {
    //     return new DataKesehatan([
    //         'judul'    => $this->judul,
    //         'start_row'    => 1,
    //         'data'     => [$row],
    //     ]);
    // }
}
