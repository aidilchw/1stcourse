<?php

namespace App\Exports;

use App\Models\Pemasukan;
use App\Models\Pengeluaran;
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

class KeuanganExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    protected $tanggalAwal;
    protected $tanggalAkhir;
    protected $jenis;

    protected $totalPemasukan = 0;
    protected $totalPengeluaran = 0;

    public function __construct(
        $tanggalAwal = null,
        $tanggalAkhir = null,
        $jenis = null
    ) {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
        $this->jenis = $jenis;
    }

    public function collection()
    {
        $queryPemasukan = Pemasukan::query();
        $queryPengeluaran = Pengeluaran::query();

        if ($this->tanggalAwal && $this->tanggalAkhir) {

            $queryPemasukan->whereBetween(
                'tanggal',
                [
                    $this->tanggalAwal,
                    $this->tanggalAkhir
                ]
            );

            $queryPengeluaran->whereBetween(
                'tanggal',
                [
                    $this->tanggalAwal,
                    $this->tanggalAkhir
                ]
            );
        }

        $data = collect();

        // Pemasukan
        if (
            $this->jenis == null ||
            $this->jenis == 'pemasukan'
        ) {

            foreach ($queryPemasukan->get() as $item) {

                $this->totalPemasukan += $item->jumlah;

                $data->push([
                    'tanggal'    => $item->tanggal,
                    'jenis'      => 'Pemasukan',
                    'sumber'     => $item->sumber_pemasukan,
                    'keterangan' => $item->keterangan,
                    'jumlah'     => $item->jumlah,
                ]);
            }
        }

        // Pengeluaran
        if (
            $this->jenis == null ||
            $this->jenis == 'pengeluaran'
        ) {

            foreach ($queryPengeluaran->get() as $item) {

                $this->totalPengeluaran += $item->jumlah;

                $data->push([
                    'tanggal'    => $item->tanggal,
                    'jenis'      => 'Pengeluaran',
                    'sumber'     => $item->kategori,
                    'keterangan' => $item->keterangan,
                    'jumlah'     => $item->jumlah,
                ]);
            }
        }

        return $data
            ->sortByDesc('tanggal')
            ->values();
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Jenis',
            'Sumber',
            'Keterangan',
            'Jumlah'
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
            | Header Laporan
            |--------------------------------------------------------------------------
            */

            $judul = 'LAPORAN KEUANGAN';

            if ($this->jenis == 'pemasukan') {
                $judul = 'LAPORAN PEMASUKAN';
            }

            if ($this->jenis == 'pengeluaran') {
                $judul = 'LAPORAN PENGELUARAN';
            }

            $periode = 'Semua Data';

            if ($this->tanggalAwal && $this->tanggalAkhir) {
                $periode =
                    Carbon::parse($this->tanggalAwal)->translatedFormat('d F Y')
                    . ' s/d ' .
                    Carbon::parse($this->tanggalAkhir)->translatedFormat('d F Y');
            }

            $sheet->insertNewRowBefore(1, 5);

            $sheet->mergeCells('A1:E1');
            $sheet->setCellValue('A1', $judul);

            $sheet->mergeCells('A2:E2');
            $sheet->setCellValue('A2', '1st Course');

            $sheet->mergeCells('A3:E3');
            $sheet->setCellValue(
                'A3',
                'Periode : ' . $periode
            );

            $sheet->mergeCells('A4:E4');
            $sheet->setCellValue(
                'A4',
                'Tanggal Export : ' .
                Carbon::now()->translatedFormat('d F Y')
            );

            $sheet->getStyle('A1:E4')->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
            ]);

            $sheet->getStyle('A1')->getFont()->setSize(18);
            $sheet->getStyle('A2')->getFont()->setSize(14);
            $sheet->getStyle('A3')->getFont()->setSize(11);
            $sheet->getStyle('A4')->getFont()->setSize(11);

            /*
            |--------------------------------------------------------------------------
            | Header Tabel
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle('A6:E6')->applyFromArray([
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

            $lastRow = $sheet->getHighestDataRow();

            /*
            |--------------------------------------------------------------------------
            | Total Transaksi
            |--------------------------------------------------------------------------
            */
            $totalJumlah =
                $this->totalPemasukan +
                $this->totalPengeluaran;

            $totalRow = $lastRow + 1;

            $sheet->setCellValue(
                'D' . $totalRow,
                'TOTAL'
            );

            $sheet->setCellValue(
                'E' . $totalRow,
                $totalJumlah
            );

            /*
            |--------------------------------------------------------------------------
            | Border Data
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle('A6:E' . $lastRow)
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

                /*
                |--------------------------------------------------------------------------
                | Style Total
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('D' . $totalRow . ':E' . $totalRow)
                    ->applyFromArray([
                        'font' => [
                            'bold' => true,
                        ],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => [
                                'rgb' => 'D9EAD3',
                            ],
                        ],
                        'borders' => [
                            'allBorders' => [
                                'borderStyle' => Border::BORDER_THIN,
                            ],
                        ],
                    ]);

            /*
            |--------------------------------------------------------------------------
            | Format Rupiah
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle('E6:E' . $lastRow)
                ->getNumberFormat()
                ->setFormatCode('"Rp" #,##0');

                $sheet->getStyle('E' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('"Rp " #,##0');

            /*
            |--------------------------------------------------------------------------
            | Freeze Header
            |--------------------------------------------------------------------------
            */
            $sheet->freezePane('A7');

            /*
            |--------------------------------------------------------------------------
            | Auto Filter
            |--------------------------------------------------------------------------
            */
            $sheet->freezePane('A7');

            /*
            |--------------------------------------------------------------------------
            | Ringkasan Total
            |--------------------------------------------------------------------------
            */
            $summaryStart = $lastRow + 3;

            $sheet->setCellValue(
                'D' . $summaryStart,
                'Total Pemasukan'
            );

            $sheet->setCellValue(
                'E' . $summaryStart,
                $this->totalPemasukan
            );

            $sheet->setCellValue(
                'D' . ($summaryStart + 1),
                'Total Pengeluaran'
            );

            $sheet->setCellValue(
                'E' . ($summaryStart + 1),
                $this->totalPengeluaran
            );

            $sheet->setCellValue(
                'D' . ($summaryStart + 2),
                'Saldo'
            );

            $sheet->setCellValue(
                'E' . ($summaryStart + 2),
                $this->totalPemasukan - $this->totalPengeluaran
            );

            /*
            |--------------------------------------------------------------------------
            | Style Ringkasan
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle(
                'D' . $summaryStart .
                ':E' . ($summaryStart + 2)
            )->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                    ],
                ],
            ]);

            /*
            |--------------------------------------------------------------------------
            | Format Rupiah Ringkasan
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle(
                'E' . $summaryStart .
                ':E' . ($summaryStart + 2)
            )->getNumberFormat()
             ->setFormatCode('"Rp" #,##0');

            /*
            |--------------------------------------------------------------------------
            | Warna Saldo
            |--------------------------------------------------------------------------
            */
            $sheet->getStyle(
                'D' . ($summaryStart + 2) .
                ':E' . ($summaryStart + 2)
            )->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'rgb' => 'D1FAE5',
                    ],
                ],
            ]);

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