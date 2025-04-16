<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Models\{DataStatistik, JenisData};
use Illuminate\Support\Facades\DB;

class DataStatistikExport implements FromView, ShouldAutoSize, WithEvents, WithTitle
{
    protected $uuid;
    protected $title;

    public function __construct($uuid, $title)
    {
        $this->uuid = $uuid;
        $this->title = $title;

        // $jenis_data       = JenisData::where('uuid', $uuid)->first();
        // $this->sheetTitle = $jenis_data ? $jenis_data->jenis_data : 'Data Statistik';
    }

    public function title(): string
    {
        return substr(preg_replace('/[:\\?\\*\\/\\[\\]]/', '', $this->title), 0, 31);
    }

    public function angkaKeAbjad($angka)
    {
        $hasil = '';
        while ($angka > 0) {
            $angka--; // Karena abjad dimulai dari 0 = A
            $hasil = chr(65 + ($angka % 26)) . $hasil;
            $angka = intval($angka / 26);
        }
        return $hasil;
    }

    public function view(): View
    {
        $jenis_data_id  = $this->uuid;
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();
        $globalRowSpan = 0;

        $jenis_data->data_attribute->map(function ($item) use ($globalRowSpan, $jenis_data) {
            $countAttributeDetail = $item->attribute_detail->count();
            if ($countAttributeDetail > 0) {
                $item['set_colspan'] = $countAttributeDetail;
                $globalRowSpan = 2;
                $jenis_data['globalRowSpan'] = $globalRowSpan;
            }
            return $jenis_data;
            return $item;
        });

        // SHOW DATA
        // cek tipe data int di mysql REGEXP '^-?[0-9]+$'

        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))->where('jenis_data_id', $jenis_data->id)
            ->groupBy('kode_input')
            ->get()
            ->map(function ($row) {
                $result = explode(',', $row->input);
                foreach ($result as $item) {
                    [$key, $value] = $item;
                    $row->{$key} = $value;
                }
                return collect($row);
            });

        // SUM DATA
        if ($jenis_data->globalRowSpan > 0) {
            $getsum = DataStatistik::select('attribute_detail_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_detail_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_detail_id = '$item->attribute_detail_id' AND input > 0.0 GROUP BY kode_input AND attribute_detail_id");

                    $data = DataStatistik::hydrate($coba);
                    if (count($data) > 0) {
                        $get = $data->map(function ($row) {
                            return $row->jumlah;
                        });
                    } else {
                        $get = NULL;
                    }
                    return $get;
                });

            $sum = $getsum->map(function ($item) {
                if ($item != null) {
                    $d = $item->toArray();
                    return array_sum($d);
                } else {
                    return '-';
                }
            });
        } else {
            $getsum = DataStatistik::select('attribute_id')->where('jenis_data_id', $jenis_data->id)->groupBy('attribute_id')
                ->get()
                ->map(function ($item, $key) {
                    $coba = DB::select("SELECT SUM(input) as jumlah FROM data_statistik WHERE attribute_id = '$item->attribute_id' AND input > 0.0 GROUP BY kode_input AND attribute_id");

                    $data = DataStatistik::hydrate($coba);
                    if (count($data) > 0) {
                        $get = $data->map(function ($row) {
                            return $row->jumlah;
                        });
                    } else {
                        $get = NULL;
                    }
                    return $get;
                });

            $sum = $getsum->map(function ($item) {
                if ($item != null) {
                    $d = $item->toArray();
                    return number_format(array_sum($d), 0, ',', ',');
                } else {
                    return ' ';
                }
            });
        }

        return view('cetak.data-excel', compact('jenis_data', 'result', 'sum'));
    }

    public function registerEvents(): array
    {
        $jenis_data_id  = $this->uuid;
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();

        $result = DB::table('data_statistik')->select('kode_input', DB::raw("GROUP_CONCAT(input ORDER BY id SEPARATOR '--') as input"))->where('jenis_data_id', $jenis_data->id)
            ->groupBy('kode_input')
            ->get()
            ->map(function ($row) {
                $result = explode(',', $row->input);
                foreach ($result as $item) {
                    [$key, $value] = $item;
                    $row->{$key} = $value;
                }
                return collect($row);
            });

        $jumlah_kolom = $jenis_data->data_attribute->count() + 1;
        $heading = $this->angkaKeAbjad($jumlah_kolom);

        return [
            AfterSheet::class => function(AfterSheet $event) use ($result, $heading) {
                $jumlah_baris = $result->count() + 5;
                $cellRange = 'A4:'. $heading . $jumlah_baris; // Asumsikan kolom A-C

                // $event->sheet->getDelegate()->getStyle($cellRange)->applyFromArray([
                //     'borders' => [
                //         'allBorders' => [
                //             'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                //             'color' => ['argb' => '000000'],
                //         ],
                //     ],
                //     'font' => [
                //         'size' => 12,
                //     ],
                // ]);

                // ATUR JUDUL DAN NAMA SKPD
                // $cell_judul = 'A1:'.$heading.'1';
                // $cell_skpd  = 'A2:'.$heading.'2';
                $cell_judul = 'A1:J1';
                $cell_skpd  = 'A2:J2';
                $cell_catatan = 'A'.($jumlah_baris + 2).':J'.($jumlah_baris + 2);
                $text_cell_catatan = 'A'.($jumlah_baris + 3).':J'.($jumlah_baris + 3);

                $sheet = $event->sheet->getDelegate();

                // 1. Merge cell A1 sampai C1
                $sheet->mergeCells($cell_judul);
                $sheet->mergeCells($cell_skpd);
                $sheet->mergeCells($cell_catatan);
                $sheet->mergeCells($text_cell_catatan);

                // JUDUL DATA
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 16,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // PRODUSEN DATA (SKPD)
                $sheet->getStyle('A2')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // CATATAN
                $sheet->getStyle($cell_catatan)->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'size' => 14,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

                // TEKS CATATAN
                $sheet->getStyle($text_cell_catatan)->applyFromArray([
                    'font' => [
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);                
            },
        ];
    }
}
