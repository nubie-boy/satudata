<?php

namespace App\Exports;

use App\Models\JenisData;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

class DataStatistikExport implements FromArray, ShouldAutoSize, WithEvents, WithTitle
{
    protected $uuid;
    protected $title;

    public function __construct($uuid, $title)
    {
        $this->uuid = $uuid;
        $this->title = $title;
    }

    public function title(): string
    {
        return substr(preg_replace('/[:\\?\\*\\/\\[\\]]/', '', $this->title), 0, 31);
    }

    public function array(): array
    {
        $jenis_data = JenisData::with('data_attribute.attribute_detail')->where('uuid', $this->uuid)->first();

        // HEADER DINAMIS
        $headers = [];
        $subHeaders = [];

        // Baris pertama: "No"
        $headers[] = 'No';

        foreach ($jenis_data->data_attribute as $attr) {
            $countDetail = $attr->attribute_detail->count();

            if ($countDetail > 0) {
                // Merge cell, jadi taruh kolom kosong sementara, nanti akan digabung
                for ($i = 0; $i < $countDetail; $i++) {
                    $subHeaders[] = $attr->attribute_detail[$i]->detail_attribute;
                }
                $headers[] = $attr->nama_attribute;
                for ($i = 1; $i < $countDetail; $i++) {
                    $headers[] = ''; // Kosongkan untuk merge cell efek
                }
            } else {
                $headers[] = $attr->nama_attribute;
                $subHeaders[] = ''; // Tetap kosong supaya tetap sejajar
            }
        }

        $data = [];
        $data[] = $headers;

        if ($this->hasSubHeader($subHeaders)) {
            $data[] = $subHeaders;
        }

        // DATA ISI
        $rows = DB::table('data_statistik')
            ->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))
            ->where('jenis_data_id', $jenis_data->id)
            ->groupBy('kode_input')
            ->get();

        $no = 1;
        foreach ($rows as $row) {
            $inputs = explode('--', $row->input);
            array_unshift($inputs, $no++);
            $data[] = $inputs;
        }

        return $data;
    }

    private function hasSubHeader($subHeaders)
    {
        foreach ($subHeaders as $header) {
            if (!empty(trim($header))) return true;
        }
        return false;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Get baris 1 dan 2 (header utama dan subheader)
                $highestColumn = $sheet->getHighestColumn();
                $headerRow1 = 1;
                $headerRow2 = 2;

                $mergeStart = null;
                $currentTitle = null;

                // Looping kolom dari A ke kolom terakhir
                for ($col = 'A'; $col !== ++$highestColumn; $col++) {
                    $cellValue = $sheet->getCell("{$col}{$headerRow1}")->getValue();

                    if (!empty($cellValue)) {
                        // Akhiri merge sebelumnya jika ada
                        if ($mergeStart !== null && $mergeStart !== $col) {
                            $sheet->mergeCells("{$mergeStart}{$headerRow1}:" . chr(ord($col) - 1) . "{$headerRow1}");
                        }

                        $mergeStart = $col;
                        $currentTitle = $cellValue;
                    } else {
                        // Masih dalam rangkaian merge
                        continue;
                    }
                }

                // Merge terakhir jika belum diakhiri
                if ($mergeStart !== null && $mergeStart !== $col) {
                    $lastCol = chr(ord($col) - 1);
                    $sheet->mergeCells("{$mergeStart}{$headerRow1}:{$lastCol}{$headerRow1}");
                }

                // Tambahkan styling seluruh table
                $lastDataRow = $sheet->getHighestRow();
                $lastDataCol = $sheet->getHighestColumn();
                $range = "A1:{$lastDataCol}{$lastDataRow}";

                $sheet->getStyle($range)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                        'wrapText' => true,
                    ],
                    'font' => [
                        'size' => 12,
                    ],
                ]);
            },
        ];
    }


    private function angkaKeAbjad($angka)
    {
        $hasil = '';
        while ($angka > 0) {
            $angka--;
            $hasil = chr(65 + ($angka % 26)) . $hasil;
            $angka = intval($angka / 26);
        }
        return $hasil;
    }
}
