<?php

namespace App\Exports;

use App\Models\Pengeluaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PengeluaranExport implements FromCollection, WithHeadings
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
        $query = Pengeluaran::query();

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
                'kategori',
                'jumlah',
                'keterangan'
            ]);
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Kategori',
            'Jumlah',
            'Keterangan'
        ];
    }
}