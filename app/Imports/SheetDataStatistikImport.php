<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use App\Models\DataStatistik;
use Illuminate\Support\Facades\DB;

class SheetDataStatistikImport implements ToCollection
{
   protected $jenis_data_id;

    public function __construct($jenis_data_id)
    {
        $this->jenis_data_id = $jenis_data_id;
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {
            $headerIndex = 3;

            if (!isset($rows[$headerIndex])) {
                throw new \Exception("Header tidak ditemukan di baris ke-4");
            }

            $header = $rows[$headerIndex];
            $dataRows = $rows->slice($headerIndex + 1)->values();

            $noIndex = null;

            foreach ($header as $i => $col) {
                if (strtolower(trim($col)) === 'no') {
                    $noIndex = $i;
                    break;
                }
            }

            foreach ($dataRows as $rowIndex => $row) {

                // $namaKolom = strtolower(trim($row[1] ?? ''));
                $rowArray = $row->toArray();
                $rowText = strtolower(implode(' ', $rowArray));

                // Ambil nilai kolom NO
                $noValue = $noIndex !== null ? trim($rowArray[$noIndex] ?? '') : null;

                if (
                    empty(array_filter($row->toArray())) || // baris kosong
                    str_contains($rowText, 'catatan :') ||
                    str_contains($rowText, 'total') ||
                    $noValue === ''
                ) {
                    continue;
                }

                $kode_input = now()->format('YmdHis') . $rowIndex;
            
                foreach ($row as $colIndex => $value) {

                    $headerName = strtolower(trim($header[$colIndex] ?? ''));
                    if ($headerName === 'no') {
                        continue;
                    }

                    // Skip kolom kosong
                    if ($value === null || $value === '') {
                        continue;
                    }

                    $attribute_id = $this->getAttributeId($header[$colIndex]);

                    DataStatistik::create([
                        'jenis_data_id' => $this->jenis_data_id,
                        'attribute_id' => $attribute_id,
                        'attribute_detail_id' => null,
                        'input' => $value,
                        'kode_input' => $kode_input
                    ]);
                }
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            throw $e;
        }
    }

    private function getAttributeId($headerName)
    {
        return DB::table('attribute')
            ->where('nama_attribute', $headerName)
            ->value('id');
    }
}
