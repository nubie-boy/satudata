<?php

namespace App\Exports;

use App\Models\DefinisiOperasional;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;

class DefinisiOperasionalExport implements FromView, ShouldAutoSize, WithEvents, WithTitle, WithColumnWidths
{
    protected $id;
    protected $title;

    public function __construct($id, $title)
    {
        $this->id = $id;
        $this->title = $title;
    }

    public function title(): string
    {
        return substr(preg_replace('/[:\\?\\*\\/\\[\\]]/', '', $this->title), 0, 31);
    }

    public function view(): View
    {
        $data = DefinisiOperasional::where('jenis_data_id', $this->id)->get();

        return view('cetak.data-excel-def-operasional', compact('data'));
    }

    public function columnWidths(): array
    {
        return [
            'C' => 60,
            // Tambahkan kolom sesuai kebutuhan
        ];
    }

    public function registerEvents(): array
    {
        $data = DefinisiOperasional::where('jenis_data_id', $this->id)->get();

        return [
            AfterSheet::class => function(AfterSheet $event) use ($data) {
                $jumlah_baris = $data->count() + 3;
                $cellRange = 'A3:C'. $jumlah_baris; // Asumsikan kolom A-C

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
                ]);


                // ATUR JUDUL DAN NAMA SKPD
                $cell_judul = 'A1:C1';

                $sheet = $event->sheet->getDelegate();

                // 1. Merge cell A1 sampai C1
                $sheet->mergeCells($cell_judul);

                // 2. Center dan besarkan teks judul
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

                $startRow = 4; // Mulai setelah header
                $columns = ['A','B', 'C']; // Sesuaikan dengan kolom kamu

                foreach ($data as $i => $row) {
                    $excelRow = $i + $startRow;
                    foreach ($columns as $col) {
                        $cell = $col . $excelRow;
                        $value = $sheet->getCell($cell)->getValue();

                        if (is_string($value) && strlen($value) > 70) {
                            // Wrap text dan atur tinggi baris
                            $sheet->getStyle($cell)->getAlignment()->setWrapText(true);
                            $sheet->getRowDimension($excelRow)->setRowHeight(100); // Sesuaikan tinggi
                        }

                        $sheet->getStyle($cell)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP);
                    }
                }

                // Optional: atur tinggi header
                $sheet->getRowDimension(1)->setRowHeight(30);

                // // Atur tinggi baris 1 (header)
                // $sheet->getRowDimension(1)->setRowHeight(30);

                // // Atur tinggi baris isi dan wrap text untuk kolom A sampai D
                // $lastRow = $jumlah_baris; // +1 untuk header
                // for ($row = 4; $row <= $lastRow; $row++) {
                //     $sheet->getRowDimension($row)->setRowHeight(40); // atur tinggi baris
                // }

                // // Atur wrap text untuk kolom A sampai D
                // $sheet->getStyle('C4:C' . $lastRow)->getAlignment()->setWrapText(true);
            },
        ];
    }
}
