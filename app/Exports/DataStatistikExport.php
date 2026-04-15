<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use App\Models\{DataAttribute, DataStatistik, JenisData};
use Illuminate\Support\Facades\DB;

class DataStatistikExport implements FromView, ShouldAutoSize, WithEvents, WithTitle, WithColumnFormatting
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
        $tes_tampil = DB::table('data_statistik')
            ->leftJoin('attribute', 'data_statistik.attribute_id', '=', 'attribute.id')
            ->leftJoin('attribute_detail', 'data_statistik.attribute_detail_id', '=', 'attribute_detail.id')
            ->select(
                'data_statistik.urutan',
                'data_statistik.kode_input',
                'data_statistik.input',
                'data_statistik.attribute_id',
                'data_statistik.attribute_detail_id',
                DB::raw('COALESCE(attribute_detail.tipe_data, attribute.tipe_data) as tipe_data')
            )
            ->where('data_statistik.jenis_data_id', $jenis_data->id)
            ->orderByRaw('COALESCE(data_statistik.urutan, data_statistik.id)')
            ->orderBy('data_statistik.kode_input')
            ->orderBy('data_statistik.id')
            ->get();

        $result = $tes_tampil->groupBy('kode_input')->map(function ($items, $kodeInput) {
            $inputString = $items->pluck('input')->implode('--');
        
            $rawInputs = $items->map(function ($item) {
                return [
                    'value' => $item->input,
                    'attribute_id' => $item->attribute_id,
                    'attribute_detail_id' => $item->attribute_detail_id,
                    'tipe_data' => $item->tipe_data,
                    'urutan' => $item->urutan,
                ];
            })->toArray();
        
            return [
                'kode_input' => $kodeInput,
                'input' => $inputString,
                'raw_inputs' => $rawInputs
            ];
        })->values();

        // SUM DATA
        $sum = [];
        $tipeDataKolom = [];

        foreach ($tes_tampil->groupBy('kode_input') as $rows) {
            foreach ($rows->values() as $index => $row) {
                // Catat tipe_data per kolom
                $tipeDataKolom[$index] = $row->tipe_data;

                if (!isset($sum[$index])) {
                    $sum[$index] = 0;
                }

                if ($row->tipe_data === 'number' && is_numeric($row->input)) {
                    $sum[$index] += (float) $row->input;
                }
            }
        }

        return view('cetak.data-excel', compact('jenis_data', 'result', 'sum', 'tipeDataKolom'));
    }

    public function registerEvents(): array
    {
        $jenis_data_id  = $this->uuid;
        $jenis_data     = JenisData::where('uuid', $jenis_data_id)->first();

        $cek_attribute_detail = DataAttribute::where('jenis_data_id', $jenis_data->id)
        ->get()
        ->filter(function ($item) {
            return $item->attribute_detail->isNotEmpty();
        });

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

        // if ($cek_attribute_detail->count() > 0) {
        //     $jumlah_kolom = $jenis_data->data_attribute->count() + 3;
        //     $heading = $this->angkaKeAbjad($jumlah_kolom);
        //     $jumlah_baris = $result->count() + 6;
        // } else {
        //     $jumlah_kolom = $jenis_data->data_attribute->count() + 1;
        //     $heading = $this->angkaKeAbjad($jumlah_kolom);
        //     $jumlah_baris = $result->count() + 5;
        // }

        // ================== HITUNG KOLOM DINAMIS ==================
        $jumlah_kolom = 0;
        $jumlah_kolom += 1; // No

        foreach ($jenis_data->data_attribute as $attr) {

            if ($attr->attribute_detail->isNotEmpty()) {
                $jumlah_kolom += $attr->attribute_detail->count();
            } else {
                $jumlah_kolom += 1;
            }
        }

        // kalau ada kolom tambahan (misal: Nama, Jumlah, dll)
        // $jumlah_kolom += 2; 

        $heading = $this->angkaKeAbjad($jumlah_kolom);

        $hasDetail = $jenis_data->data_attribute
            ->filter(fn($attr) => $attr->attribute_detail->isNotEmpty())
            ->count() > 0;

        $baseRow = $hasDetail ? 6 : 5;

        $jumlah_baris = $result->count() > 0
            ? $result->count() + $baseRow
            : $baseRow;

        return [
            AfterSheet::class => function(AfterSheet $event) use ($result, $heading, $jumlah_baris) {
                $cellRange = 'A4:'. $heading . $jumlah_baris; // Asumsikan kolom A-C

                $event->sheet->getDelegate()->getStyle($cellRange)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                    'font' => [
                        'size' => 12,
                    ],
                    'alignment' => [
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);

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
                
                // Mengatur wrap text dan tinggi baris untuk cell catatan
                // Mengambil isi cell dan menghitung jumlah karakter
                $sheet->getStyle($text_cell_catatan)->getAlignment()->setWrapText(true);
                $sheet->getStyle($text_cell_catatan)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);

                $catatan_value = $sheet->getCell('A' . ($jumlah_baris + 3))->getValue(); // Ambil dari kolom A (bisa diganti jika cell awalnya beda)
                $jumlah_karakter = strlen($catatan_value);

                if ($jumlah_karakter > 70) {
                    $sheet->getRowDimension($jumlah_baris + 3)->setRowHeight(80); // Bisa disesuaikan tinggi barisnya
                } else {
                    $sheet->getRowDimension($jumlah_baris + 3)->setRowHeight(30); // Bisa disesuaikan tinggi barisnya
                }

            },
        ];
    }

    public function columnFormats(): array
    {
        $jenis_data = JenisData::where('uuid', $this->uuid)->first();
        $kolom_formats = [];

        // Hitung kolom dimulai dari kolom ke-2 (kolom A biasanya nomor atau nama, jadi kita mulai dari B)
        $awalKolom = 2;
        $kolomIndex = 0;

        foreach ($jenis_data->data_attribute as $attr) {
            // Jika punya detail, iterasi ke detailnya
            if ($attr->attribute_detail->isNotEmpty()) {
                foreach ($attr->attribute_detail as $detail) {
                    if ($detail->tipe_data === 'number') {
                        $kolomExcel = $this->angkaKeAbjad($awalKolom + $kolomIndex);
                        $kolom_formats[$kolomExcel] = '#,##0';
                    }
                    $kolomIndex++; // tetap maju 1 kolom meskipun bukan number
                }
            } else {
                if ($attr->tipe_data === 'number') {
                    $kolomExcel = $this->angkaKeAbjad($awalKolom + $kolomIndex);
                    $kolom_formats[$kolomExcel] = '#,##0';
                }
                $kolomIndex++; // tetap maju 1 kolom meskipun bukan number
            }
        }

        return $kolom_formats;
    }

}
