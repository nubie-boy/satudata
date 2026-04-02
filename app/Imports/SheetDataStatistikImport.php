<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use App\Models\DataStatistik;
use Illuminate\Support\Facades\DB;

class SheetDataStatistikImport implements ToCollection
{
   protected $jenis_data_id;

    private function getAttributeId($headerName)
    {
        // return DB::table('attribute')
        //     ->where('nama_attribute', $headerName)
        //     ->value('id');

        return DB::table('attribute')
        ->whereRaw('LOWER(nama_attribute) LIKE ?', ['%' . strtolower(trim($headerName)) . '%'])
        ->value('id');
    }

    private function getAttributeDetail($headerName)
    {
        // return DB::table('attribute_detail')
        //     ->where('detail_attribute', $headerName)
        //     ->first();

        return DB::table('attribute_detail')
        ->whereRaw('LOWER(TRIM(detail_attribute)) = ?', [strtolower(trim($headerName))])
        ->first();
    }

    public function __construct($jenis_data_id)
    {
        $this->jenis_data_id = $jenis_data_id;
    }

    public function collection(Collection $rows)
    {
        DB::beginTransaction();

        try {

            $noIndex = null;

            $headerUtama  = $rows[3]; // baris 4
            $headerDetail = $rows[4]; // baris 5

            $header = [];

            foreach ($headerDetail as $i => $col) {

                $parent = trim($headerUtama[$i] ?? '');
                $child  = trim($col ?? '');

                if ($child !== '') {
                    $header[] = $child;
                } else {
                    $header[] = $parent;
                }
            }

            $header = collect($header)->map(function ($h) {
                    return strtolower(trim($h));
                })->toArray();

            foreach ($header as $i => $col) {
                if (strtolower(trim($col)) === 'no') {
                    $noIndex = $i;
                    break;
                }
            }

            $dataRows = $rows->slice(5)->values(); // mulai dari baris ke-6

            // HAPUS DULU
            if (DB::table('data_statistik')
                ->where('jenis_data_id', $this->jenis_data_id)
                ->exists()
            ) {
                DB::table('data_statistik')
                    ->where('jenis_data_id', $this->jenis_data_id)
                    ->delete();
            }

            foreach ($dataRows as $rowIndex => $row) {
                $rowArray = $row->toArray();
                $rowText = strtolower(implode(' ', $rowArray));

                $noValue = $noIndex !== null ? trim($rowArray[$noIndex] ?? '') : null;

                if (
                    empty(array_filter($row->toArray())) ||
                    str_contains($rowText, 'catatan :') ||
                    str_contains($rowText, 'total') ||
                    $noValue === ''
                ) {
                    continue;
                }

                $kode_input = now()->format('YmdHis') . $rowIndex;

                foreach ($header as $colIndex => $headerName) {
                    $headerName = strtolower(trim($headerName));

                    if ($headerName === 'no' || $headerName === '') {
                        continue;
                    }

                    $value = $row[$colIndex] ?? null;

                    // Ambil parent (header utama)
                    $parentName = strtolower(trim($headerUtama[$colIndex] ?? ''));

                    // Coba detail dulu
                    $detail = $this->getAttributeDetail($headerName);

                    if ($detail) {
                        $attribute_id = $detail->attribute_id;
                        $attribute_detail_id = $detail->id;
                    } else {
                        // fallback ke parent (INI KUNCI)
                        $attribute_id = $this->getAttributeId($parentName ?: $headerName);
                        $attribute_detail_id = null;
                    }

                    if (empty($attribute_id)) {
                        continue;
                    }

                    DataStatistik::create([
                        'jenis_data_id' => $this->jenis_data_id,
                        'attribute_id' => $attribute_id,
                        'attribute_detail_id' => $attribute_detail_id,
                        'input' => $value,
                        'kode_input' => $kode_input
                    ]);
                }

                // foreach ($header as $colIndex => $headerName) {
                //     $headerName = trim($headerName);

                //     if (strtolower($headerName) === 'no') {
                //         continue;
                //     }

                //     $value = $row[$colIndex] ?? null;

                //     $detail = $this->getAttributeDetail($headerName);

                //     if ($detail) {
                //         $attribute_id = $detail->attribute_id;
                //         $attribute_detail_id = $detail->id;
                //     } else {
                //         $attribute_id = $this->getAttributeId($headerName);
                //         $attribute_detail_id = null;
                //     }

                //     if (!$attribute_id) {
                //         continue;
                //     }

                //     DataStatistik::create([
                //         'jenis_data_id' => $this->jenis_data_id,
                //         'attribute_id' => $attribute_id,
                //         'attribute_detail_id' => $attribute_detail_id,
                //         'input' => $value,
                //         'kode_input' => $kode_input
                //     ]);
                // }
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            throw $e;
        }
    }
}
