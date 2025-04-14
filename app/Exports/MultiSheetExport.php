<?php

namespace App\Exports;

use App\Models\JenisData;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class MultiSheetExport implements WithMultipleSheets
{
    protected $id; // jenis_data_id
    protected $uuid; // uuid_jenis_data

    public function __construct($id, $uuid)
    {
        $this->id = $id;
        $this->uuid = $uuid;
    }

    public function sheets(): array
    {
        $jenisData = JenisData::find($this->id);
        $sheetTitle1 = $jenisData ? $jenisData->jenis_data : 'Data Statistik';
        $sheetTitle2 = 'Ringkasan Metadata';
        $sheetTitle3 = 'Definisi Operasional';

        return [
            new DataStatistikExport($this->uuid, $sheetTitle1),
            new RingkasanMetadataExport($this->uuid, $sheetTitle2),
            new DefinisiOperasionalExport($this->id, $sheetTitle3),
        ];
    }
}
