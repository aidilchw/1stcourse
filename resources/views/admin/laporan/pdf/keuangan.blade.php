<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Keuangan</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1f2937;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
            color: #000;
        }

        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #000;
        }

        .header p {
            margin: 2px 0;
            color: #000;
        }

        .summary {
            width: 60%;
            margin: 0 auto 25px auto;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }

        .summary .label {
            font-weight: bold;
            background: #f3f4f6;
        }

        .summary .saldo {
            background: #dcfce7;
            font-weight: bold;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin: 20px 0 10px;
            color: #000;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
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

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .total-row {
            background: #f3f4f6;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
        }

        .footer p {
            margin: 3px 0;
        }
    </style>

</head>

<body>

    <div class="header">

        <h1>LAPORAN KEUANGAN</h1>

        <h2>1st Course</h2>

        <p>Tanggal Cetak : {{ now()->format('d-m-Y') }}</p>

    </div>

    {{-- PEMASUKAN --}}
    <div class="section-title">
        Data Pemasukan
    </div>

    <table class="table">

        <thead>
            <tr>
                <th width="7%">No</th>
                <th width="20%">Tanggal</th>
                <th>Sumber</th>
                <th width="20%">Jumlah</th>
            </tr>
        </thead>

        <tbody>

            @foreach($pemasukan as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $item->tanggal }}
                </td>

                <td>
                    {{ $item->sumber_pemasukan }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->jumlah,0,',','.') }}
                </td>

            </tr>

            @endforeach

            <tr class="total-row">

                <td colspan="3" class="text-right">
                    TOTAL PEMASUKAN
                </td>

                <td class="text-right">
                    Rp {{ number_format($totalPemasukan,0,',','.') }}
                </td>

            </tr>

        </tbody>

    </table>

    {{-- PENGELUARAN --}}
    <div class="section-title">
        Data Pengeluaran
    </div>

    <table class="table">

        <thead>
            <tr>
                <th width="7%">No</th>
                <th width="20%">Tanggal</th>
                <th>Kategori</th>
                <th width="20%">Jumlah</th>
            </tr>
        </thead>

        <tbody>

            @foreach($pengeluaran as $item)

            <tr>

                <td class="text-center">
                    {{ $loop->iteration }}
                </td>

                <td>
                    {{ $item->tanggal }}
                </td>

                <td>
                    {{ $item->kategori }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($item->jumlah,0,',','.') }}
                </td>

            </tr>

            @endforeach

            <tr class="total-row">

                <td colspan="3" class="text-right">
                    TOTAL PENGELUARAN
                </td>

                <td class="text-right">
                    Rp {{ number_format($totalPengeluaran,0,',','.') }}
                </td>

            </tr>

        </tbody>

    </table>

    <h3>Ringkasan Keuangan</h3>

<table class="summary">

    <tr>
        <td class="label">Total Pemasukan</td>
        <td class="text-right">
            Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
        </td>
    </tr>

    <tr>
        <td class="label">Total Pengeluaran</td>
        <td class="text-right">
            Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
        </td>
    </tr>

    <tr class="saldo">
        <td>Saldo</td>
        <td class="text-right">
            Rp {{ number_format($saldo, 0, ',', '.') }}
        </td>
    </tr>

</table>

</body>

</html>
