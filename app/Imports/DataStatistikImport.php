<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DataStatistikImport implements WithMultipleSheets
{
    protected $jenis_data_id;

    public function __construct($jenis_data_id)
    {
        $this->jenis_data_id = $jenis_data_id;
    }

    public function sheets(): array
    {
        return [
            'Data Statistik' => new SheetDataStatistikImport($this->jenis_data_id),
        ];
    }
}
