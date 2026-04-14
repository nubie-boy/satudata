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
            ->whereRaw('LOWER(TRIM(nama_attribute)) = ?', [
                strtolower(trim($headerName))
            ])
            ->value('id');
    }

    private function getAttributeDetail($headerName)
    {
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

            $max = max(count($headerUtama), count($headerDetail));

            for ($i = 0; $i < $max; $i++) {

                $parent = strtolower(trim($headerUtama[$i] ?? ''));
                $child  = strtolower(trim($headerDetail[$i] ?? ''));

                if ($child !== '') {
                    $header[$i] = $child;
                } elseif ($parent !== '') {
                    $header[$i] = $parent;
                } else {
                    $header[$i] = null;
                }
            }

            $header = collect($header)
            ->map(fn($h) => strtolower(trim($h)))
            ->filter(fn($h) => $h !== null && $h !== '')
            ->values()
            ->toArray();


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
                $rowArray = collect($row->toArray())
                    ->map(function ($item) {
                        return is_string($item)
                            ? trim(preg_replace('/\s+/', ' ', $item))
                            : $item;
                    })
                    ->values()
                    ->toArray();

                $rowText = strtolower(implode(' ', $rowArray));

                $noValue = $noIndex !== null ? trim($rowArray[$noIndex] ?? '') : null;

                if (
                    empty(array_filter($row->toArray())) ||
                    str_contains($rowText, 'catatan :') ||
                    str_contains($rowText, 'total')
                ) {
                    continue;
                }

                $kode_input = now()->format('YmdHis') . $rowIndex;

                foreach ($header as $colIndex => $headerName) {

                    $headerName = strtolower(trim($headerName));

                    if ($headerName === 'no' || $headerName === '') {
                        continue;
                    }

                    $rowArray = array_values($row->toArray());
                    $headerFix = array_values($header);
                    foreach ($headerFix as $colIndex => $headerName) {

                        if ($headerName === 'no' || $headerName === '') {
                            continue;
                        }

                        $value = $rowArray[$colIndex] ?? null;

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
                }
            }

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();
            throw $e;
        }
    }
}
