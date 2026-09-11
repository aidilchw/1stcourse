<?php

namespace App\Exports;

use App\Models\Pemasukan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PemasukanExport implements FromCollection, WithHeadings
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
        $query = Pemasukan::query();

        if ($this->tanggalAwal && $this->tanggalAkhir) {

            $query->whereBetween(
                'tanggal',
                [
                    $this->tanggalAwal,
                    $this->tanggalAkhir
                ]
            );
        }

        return $query
            ->orderBy('tanggal', 'desc')
            ->get([
                'tanggal',
                'sumber_pemasukan',
                'jumlah',
                'keterangan'
            ]);
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Sumber Pemasukan',
            'Jumlah',
            'Keterangan'
        ];
    }
}