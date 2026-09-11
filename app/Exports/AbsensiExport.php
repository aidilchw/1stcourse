<?php

namespace App\Exports;

use App\Models\Absensi;
use App\Models\Siswa;
use Carbon\Carbon;
use Illuminate\Support\Collection;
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

class AbsensiExport implements
    FromCollection,
    WithHeadings,
    ShouldAutoSize,
    WithStyles,
    WithEvents
{
    protected $tanggalAwal;

    protected $tanggalAkhir;

    public function __construct(
        $tanggalAwal = null,
        $tanggalAkhir = null
    ) {
        $this->tanggalAwal = $tanggalAwal;
        $this->tanggalAkhir = $tanggalAkhir;
    }

    public function collection()
    {
        $data = new Collection();

        $siswa = Siswa::orderBy('nama_siswa')->get();

        foreach ($siswa as $item) {

            $absensiSiswa = Absensi::where(
                'id_siswa',
                $item->id_siswa
            );

            if (
                $this->tanggalAwal &&
                $this->tanggalAkhir
            ) {

                $absensiSiswa->whereBetween(
                    'tanggal',
                    [
                        $this->tanggalAwal,
                        $this->tanggalAkhir
                    ]
                );
            }

            $hadir = (clone $absensiSiswa)
                ->where('status', 'Hadir')
                ->count();

            $izin = (clone $absensiSiswa)
                ->where('status', 'Izin')
                ->count();

            $sakit = (clone $absensiSiswa)
                ->where('status', 'Sakit')
                ->count();

            $alpa = (clone $absensiSiswa)
                ->where('status', 'Alpa')
                ->count();

$data->push([
    $item->nama_siswa,
    $item->program_belajar,
    $item->kelas,

    $hadir > 0 ? $hadir : '-',
    $izin > 0 ? $izin : '-',
    $sakit > 0 ? $sakit : '-',
    $alpa > 0 ? $alpa : '-',
]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'Nama Siswa',
            'Program',
            'Kelas',
            'Hadir',
            'Izin',
            'Sakit',
            'Alpa'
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
                $sheet->insertNewRowBefore(1, 4);

                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue(
                    'A1',
                    'LAPORAN ABSENSI SISWA'
                );

                $sheet->mergeCells('A2:G2');
                $sheet->setCellValue(
                    'A2',
                    '1st Course'
                );

                if (
                    $this->tanggalAwal &&
                    $this->tanggalAkhir
                ) {

                    $sheet->mergeCells('A3:G3');

                    $sheet->setCellValue(
                        'A3',
                        'Periode : ' .
                        Carbon::parse($this->tanggalAwal)
                            ->translatedFormat('d F Y')
                        . ' s/d ' .
                        Carbon::parse($this->tanggalAkhir)
                            ->translatedFormat('d F Y')
                    );

                } else {

                    $sheet->mergeCells('A3:G3');

                    $sheet->setCellValue(
                        'A3',
                        'Tanggal Export : ' .
                        Carbon::now()
                            ->translatedFormat('d F Y')
                    );
                }

                $sheet->getStyle('A1:G3')->applyFromArray([
                    'font' => [
                        'bold' => true,
                    ],
                    'alignment' => [
                        'horizontal' => Alignment::HORIZONTAL_CENTER,
                        'vertical'   => Alignment::VERTICAL_CENTER,
                    ],
                ]);

                $sheet->getStyle('A1')
                    ->getFont()
                    ->setSize(18);

                $sheet->getStyle('A2')
                    ->getFont()
                    ->setSize(14);

                $sheet->getStyle('A3')
                    ->getFont()
                    ->setSize(11);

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

                $lastRow = $sheet->getHighestDataRow();

                /*
                |--------------------------------------------------------------------------
                | Border
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle(
                    'A5:G' . $lastRow
                )
                ->getBorders()
                ->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN);

                /*
                |--------------------------------------------------------------------------
                | Tinggi Baris
                |--------------------------------------------------------------------------
                */
                for ($i = 5; $i <= $lastRow; $i++) {

                    $sheet->getRowDimension($i)
                        ->setRowHeight(22);
                }

                /*
                |--------------------------------------------------------------------------
                | Alignment
                |--------------------------------------------------------------------------
                */
                $sheet->getStyle(
                    'A5:G' . $lastRow
                )
                ->getAlignment()
                ->setVertical(
                    Alignment::VERTICAL_CENTER
                );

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
                $sheet->setAutoFilter(
                    'A5:G5'
                );

                /*
                |--------------------------------------------------------------------------
                | Print Setup
                |--------------------------------------------------------------------------
                */
                $sheet->getPageSetup()
                    ->setFitToWidth(1);

                $sheet->getPageSetup()
                    ->setFitToHeight(0);
            },
        ];
    }
}