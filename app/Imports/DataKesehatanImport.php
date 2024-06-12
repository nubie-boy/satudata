<?php

namespace App\Imports;

use App\Models\DataKesehatan;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithUpsertColumns;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

use Maatwebsite\Excel\Concerns\WithMappedCells;

class DataKesehatanImport implements WithMappedCells, ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    protected $judul;
    protected $start_row;

    public function __construct($judul, $start_row)
    {
        $this->judul     = $judul;
        $this->start_row = $start_row;
    }

    public function mapping(): array
    {
        return [
            'jenis'  => 'B9',
            'jenis_penyakit' => 'C9',
            'total' => 'D9',
        ];
    }

    // public function collection(Collection $rows)
    // {
    //     foreach ($rows as $row) 
    //     {
    //         $data[] = $row;
    //     }

    //     dd($data);

    //     dd($data, $this->judul, $this->start_row);
    // }

    public function model(array $row)
    {
        return new DataKesehatan([
            'judul'    => $this->judul,
            'start_row'    => 1,
            'data'     => $row,
        ]);

    }
}
