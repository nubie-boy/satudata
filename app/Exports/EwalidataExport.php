<?php

namespace App\Exports;

use App\Models\EwaliData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromView;

class EwalidataExport implements FromView, ShouldAutoSize, WithEvents
{
    public function view(): View
    {
        $data = EwaliData::orderBy('kodeindikator', 'ASC')->get();

        return view('download-ewalidata.excel', compact('data'));
    }

    public function registerEvents(): array
    {
        $data = EwaliData::orderBy('kodeindikator', 'ASC')->get();

        return [
            AfterSheet::class => function(AfterSheet $event) use ($data) {
                $jumlah_baris = $data->count() + 4;
                $cellRange = 'A3:I'. $jumlah_baris; // Asumsikan kolom A-C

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
                $cell_judul = 'A1:B1';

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
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
            },
        ];
    }
}
