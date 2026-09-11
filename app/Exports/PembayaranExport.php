<?php

namespace App\Exports;

use App\Models\PembayaranSpp;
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

class PembayaranExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    protected $tanggalAwal;
    protected $tanggalAkhir;

    public function __construct($tanggalAwal = null, $tanggalAkhir = null)
    {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $query = PembayaranSpp::with('siswa');

        if ($this->tanggalAwal && $this->tanggalAkhir) {
            $query->whereBetween(
                'tanggal_bayar',
                [
                    $this->tanggalAwal,
                    $this->tanggalAkhir
                ]
            );
        }

        return $query->get()->map(function ($item) {
            return [
                'id_pembayaran' => $item->id_pembayaran,
                'nama_siswa'    => $item->siswa->nama_siswa ?? '-',
                'bulan'         => $item->bulan,
                'tanggal_bayar' => $item->tanggal_bayar,
                'jumlah'        => $item->jumlah,
                'status'        => $item->status,
                'keterangan'    => $item->keterangan,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID Pembayaran',
            'Nama Siswa',
            'Bulan',
            'Tanggal Bayar',
            'Jumlah',
            'Status',
            'Keterangan'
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
                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', 'LAPORAN PEMBAYARAN SPP');

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue('A2', '1st Course');

                $sheet->mergeCells('A3:G3');
                $sheet->setCellValue(
                    'A3',
                    'Tanggal Export : ' . Carbon::now()->translatedFormat('d F Y')
                );

                $sheet->getStyle('A1:G3')->applyFromArray([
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
                $sheet->getStyle('A5:G5')->applyFromArray([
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
                | Baris Terakhir
                |--------------------------------------------------------------------------
                */
                $lastRow = $sheet->getHighestDataRow();

                /*
                |--------------------------------------------------------------------------
                | Border
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('A5:G' . $lastRow)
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
                $sheet->getStyle('A5:G' . $lastRow)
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
                $sheet->setAutoFilter('A5:G5');

                /*
                |--------------------------------------------------------------------------
                | Format Rupiah
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle('E6:E' . $lastRow)
                    ->getNumberFormat()
                    ->setFormatCode('"Rp" #,##0');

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