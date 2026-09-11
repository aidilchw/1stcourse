<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Pembayaran SPP</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
        }

        .header p {
            margin: 2px 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #24282f;
            color: white;
            border: 1px solid #d1d5db;
            padding: 8px;
            text-align: center;
        }

        .table td {
            border: 1px solid #d1d5db;
            padding: 7px;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

.total-row {
    background: #f3f4f6;
    font-weight: bold;
}

.total-row td {
    border-top: 2px solid #000;
}
    </style>

</head>

<body>

    <div class="header">

        <h1>LAPORAN PEMBAYARAN SPP</h1>

        <h2>1st Course</h2>

        @if($tanggalAwal && $tanggalAkhir)

            <p>
                Periode :
                {{ \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y') }}
                s/d
                {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') }}
            </p>

        @else

            <p>
                Periode : Semua Data
            </p>

        @endif

        <p>
            Tanggal Cetak :
            {{ now()->format('d-m-Y') }}
        </p>

    </div>

    <div class="section-title">
        Data Pembayaran SPP
    </div>

    <table class="table">

        <thead>

            <tr>

                <th width="5%">No</th>

                <th width="12%">
                    ID Pembayaran
                </th>

                <th>
                    Nama Siswa
                </th>

                <th width="12%">
                    Periode
                </th>

                <th width="15%">
                    Tanggal Bayar
                </th>

                <th width="15%">
                    Jumlah
                </th>

                <th width="10%">
                    Status
                </th>

                <th width="18%">
                    Keterangan
                </th>

            </tr>

        </thead>

        <tbody>

            @php
                $totalPembayaran = 0;
            @endphp

            @foreach($pembayaran as $item)

                @php
                    $totalPembayaran += $item->jumlah;
                @endphp

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="text-center">
                        {{ $item->id_pembayaran }}
                    </td>

                    <td>
                        {{ $item->siswa->nama_siswa ?? '-' }}
                    </td>

                    <td>
                        {{ $item->bulan }}
                        {{ $item->tahun }}
                    </td>
                    <td>
                        {{ $item->tanggal_bayar }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                    </td>

                    <td class="text-center">
                        {{ $item->status }}
                    </td>

                    <td>
                        {{ $item->keterangan ?? '-' }}
                    </td>

                </tr>

            @endforeach

<tr class="total-row">

    <td colspan="5" class="text-right">
        TOTAL PEMBAYARAN
    </td>

    <td class="text-right">
        Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
    </td>

    <td colspan="2"></td>

</tr>

        </tbody>

    </table>

</body>

</html>