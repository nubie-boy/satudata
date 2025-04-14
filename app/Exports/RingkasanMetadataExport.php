<?php

namespace App\Exports;

use App\Models\JenisData;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithTitle;

class RingkasanMetadataExport implements FromView, ShouldAutoSize, WithEvents, WithTitle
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

    public function view(): View
    {
        $data = JenisData::where('uuid', $this->uuid)->first();

        return view('cetak.data-excel-ringkasan-metadata', compact('data'));
    }

    public function registerEvents(): array
    {
        $data = JenisData::where('uuid', $this->uuid)->first();

        return [
            AfterSheet::class => function(AfterSheet $event) use ($data) {
                $jumlah_baris = 16;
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
                        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                        'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                    ],
                ]);
            },
        ];
    }
}
