<?php

namespace App\Exports;

use App\Models\Siswa;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class SiswaExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    public function collection()
    {
        return Siswa::select(
            'nama_siswa',
            'tanggal_lahir',
            'alamat',
            'no_hp',
            'nama_ortu',
            'pekerjaan_ortu',
            'program_belajar',
            'kelas',
            'tanggal_daftar',
            'status'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Tanggal Lahir',
            'Alamat',
            'No HP',
            'Nama Orang Tua',
            'Pekerjaan Orang Tua',
            'Program Belajar',
            'Kelas',
            'Tanggal Daftar',
            'Status'
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {

                $sheet = $event->sheet->getDelegate();

                /*
                |--------------------------------------------------------------------------
                | Tambah Ruang Header
                |--------------------------------------------------------------------------
                */
                $sheet->insertNewRowBefore(1, 4);

                /*
                |--------------------------------------------------------------------------
                | Judul Laporan
                |--------------------------------------------------------------------------
                */
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue('A1', 'LAPORAN DATA SISWA');

                $sheet->mergeCells('A2:J2');
                $sheet->setCellValue('A2', '1st Course');

                $sheet->mergeCells('A3:J3');
                $sheet->setCellValue(
                    'A3',
                    'Tanggal Export : ' . Carbon::now()->translatedFormat('d F Y')
                );

                $sheet->getStyle('A1:J3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A1')->getFont()->setSize(18);
                $sheet->getStyle('A2')->getFont()->setSize(14);
                $sheet->getStyle('A3')->getFont()->setSize(11);

                /*
                |--------------------------------------------------------------------------
                | Header Tabel
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('A5:J5')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => [
                            'rgb' => 'FFFFFF',
                        ],
                    ],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => [
                            'rgb' => '2563EB',
                        ],
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical' => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                /*
                |--------------------------------------------------------------------------
                | Hitung Ulang Setelah Insert Row
                |--------------------------------------------------------------------------
                */
                $lastRow = $sheet->getHighestDataRow();

                /*
                |--------------------------------------------------------------------------
                | Border Seluruh Tabel
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('A5:J' . $lastRow)
                    ->getBorders()
                    ->getAllBorders()
                    ->setBorderStyle(Border::BORDER_THIN);

                /*
                |--------------------------------------------------------------------------
                | Tinggi Baris
                |--------------------------------------------------------------------------
                */
                for ($i = 5; $i <= $lastRow; $i++) {
                    $sheet->getRowDimension($i)->setRowHeight(22);
                }

                /*
                |--------------------------------------------------------------------------
                | Alignment
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('A5:J' . $lastRow)
                    ->getAlignment()
                    ->setVertical(Alignment::VERTICAL_CENTER);

                /*
                |--------------------------------------------------------------------------
                | Freeze Header
                |--------------------------------------------------------------------------
                */
                $sheet->freezePane('A6');

                /*
                |--------------------------------------------------------------------------
                | Auto Filter
                |--------------------------------------------------------------------------
                */
                $sheet->setAutoFilter('A5:J5');

                /*
                |--------------------------------------------------------------------------
                | Print Setup
                |--------------------------------------------------------------------------
                */
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
            },
        ];
    }
}