<?php

namespace App\Exports;

use App\Models\DefinisiOperasional;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Events\AfterSheet;

class DefinisiOperasionalExport implements FromCollection, WithHeadings, ShouldAutoSize, WithEvents, WithTitle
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

    public function headings(): array
    {
        // Heading akan muncul di baris 2 karena baris 1 dipakai untuk judul
        return ['No', 'Definisi Operasional', 'Keterangan'];
    }

    public function collection()
    {
        $data = DefinisiOperasional::where('jenis_data_id', $this->id)->get();

        return $data->map(function ($item, $index) {
            return [
                $index + 1,
                $item->definisi_operasional,
                $item->keterangan ?? '-',
            ];
        });
    }

    public function registerEvents(): array
    {
        $jumlah_baris = DefinisiOperasional::where('jenis_data_id', $this->id)->count() + 2; // +2 karena header di baris 2

        return [
            AfterSheet::class => function(AfterSheet $event) use ($jumlah_baris) {
                $sheet = $event->sheet->getDelegate();

                // Merge judul di baris 1
                $sheet->mergeCells('A1:C1');
                $sheet->setCellValue('A1', 'Definisi Operasional');

                // Gaya judul (baris 1)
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

                // Gaya tabel (dari baris 2 sampai data terakhir)
                $cellRange = 'A2:C' . ($jumlah_baris + 1); // +1 karena mulai baris 2
                $sheet->getStyle($cellRange)->applyFromArray([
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
                        'wrapText' => true,
                    ],
                ]);
            },
        ];
    }
}
