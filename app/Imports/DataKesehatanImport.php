<?php

namespace App\Imports;

use App\Models\DataKesehatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class DataKesehatanImport implements ToCollection
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    // public function model(array $row)
    // {
    //     return new DataKesehatan([
    //         'judul'    => $row[0],
    //         'start_row'    => 1,
    //         'data'     => $row[6],
    //     ]);
    // }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) 
        {
            $data[] = $row[1];
        }
        dd($data);
    }
}
