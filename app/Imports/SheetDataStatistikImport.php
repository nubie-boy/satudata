<?php

namespace App\Imports;

use App\Models\AttributeDetail;
use App\Models\DataAttribute;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Collection;
use App\Models\DataStatistik;
use Illuminate\Support\Facades\DB;

class SheetDataStatistikImport implements ToCollection
{
    protected $jenis_data_id;

    private function getAttributeId($headerName)
    {
        return DB::table('attribute')
            ->where('jenis_data_id', $this->jenis_data_id) // 🔥 FILTER PENTING
            ->whereRaw('LOWER(TRIM(nama_attribute)) = ?', [
                strtolower(trim($headerName))
            ])
            ->value('id');
    }

    private function getAttributeDetail($headerName)
    {
        return DB::table('attribute_detail as ad')
            ->join('attribute as a', 'a.id', '=', 'ad.attribute_id')
            ->where('a.jenis_data_id', $this->jenis_data_id) // 🔥 WAJIB
            ->whereRaw('LOWER(TRIM(ad.detail_attribute)) = ?', [
                strtolower(trim($headerName))
            ])
            ->select('ad.*')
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

            // VALIDASI STRUKTUR TABEL
            $filtered = collect($headerUtama->toArray())
                ->map(function ($item) {
                    return strtolower(trim(preg_replace('/\s+/', ' ', $item)));
                })
                ->filter(function ($item) {
                    return $item !== '' && $item !== 'no';
                })
                ->values()
                ->toArray();

            $cekAttribute = DataAttribute::where('jenis_data_id', $this->jenis_data_id)->get()
                ->map(function($item) {
                    return strtolower($item->nama_attribute);
                })->toArray();


            $diffExcel = array_diff($filtered, $cekAttribute); // Excel → DB
            $diffDB    = array_diff($cekAttribute, $filtered); // DB → Excel

            if (!empty($diffExcel) && !empty($diffDB)) {
                throw new \Exception('Struktur tabel Excel tidak sesuai');
            }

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

            $hasDetail = AttributeDetail::whereIn(
                'attribute_id',
                DataAttribute::where('jenis_data_id', $this->jenis_data_id)->pluck('id')
            )->exists();

            $startRow = $hasDetail == false ? 4 : 5;
            $dataRows = $rows->slice($startRow)->values();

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
                // $rowArray = $row->toArray();
                $rowArray = array_values($row->toArray());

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

                    // $value = $row[$colIndex] ?? null;
                    $value = $rowArray[$colIndex] ?? null;

                    // Ambil parent (header utama)
                    // $parentName = strtolower(trim($headerUtama[$colIndex] ?? ''));
                    $parentName = strtolower(trim(preg_replace('/\s+/', ' ', $headerUtama[$colIndex] ?? '')));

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

                    // $debug = [];

                    // foreach ($header as $colIndex => $headerName) {

                    //     if ($headerName === 'no' || $headerName === '') {
                    //         continue;
                    //     }

                    //     $value = $rowArray[$colIndex] ?? null;

                    //     $parentName = strtolower(trim($headerUtama[$colIndex] ?? ''));

                    //     $detail = $this->getAttributeDetail($headerName);

                    //     if ($detail) {
                    //         $attribute_id = $detail->attribute_id;
                    //         $attribute_detail_id = $detail->id;
                    //     } else {
                    //         $attribute_id = $this->getAttributeId($parentName ?: $headerName);
                    //         $attribute_detail_id = null;
                    //     }

                    //     $attributeData = DB::table('attribute')->where('id', $attribute_id)->first();
                    //     $detailData = $attribute_detail_id
                    //         ? DB::table('attribute_detail')->where('id', $attribute_detail_id)->first()
                    //         : null;

                    //     $debug[] = [
                    //         'jenis_data_id' => $this->jenis_data_id,
                    //         'header_excel' => $headerName,
                    //         'value_excel' => $value,
                    //         'attribute_id' => $attribute_id,
                    //         'attribute_detail_id' => $attribute_detail_id,
                    //         'attribute_name_db' => $attributeData->nama_attribute ?? null,
                    //         'attribute_type_db' => $attributeData->tipe_data ?? null,
                    //         'detail_name_db' => $detailData->detail_attribute ?? null,
                    //     ];
                    // }

                    // dd($debug);

                    DataStatistik::create([
                        'jenis_data_id' => $this->jenis_data_id,
                        'attribute_id' => $attribute_id,
                        'attribute_detail_id' => $attribute_detail_id,
                        'input' => is_null($value) ? null : (string) $value, // 🔥 WAJIB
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
}