<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Absensi Siswa</title>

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

        .total-row {
            background: #f3f4f6;
            font-weight: bold;
        }

        .summary {
            margin-top: 20px;
            width: 300px;
            border-collapse: collapse;
        }

        .summary td {
            border: 1px solid #d1d5db;
            padding: 8px;
        }
    </style>

</head>

<body>

    <div class="header">

        <h1>LAPORAN ABSENSI SISWA</h1>

        <h2>1st Course</h2>

        <p>
            Tanggal Cetak :
            {{ now()->format('d-m-Y') }}
        </p>

        @if($tanggalAwal && $tanggalAkhir)

            <p>
                Periode :
                {{ \Carbon\Carbon::parse($tanggalAwal)->format('d-m-Y') }}
                s/d
                {{ \Carbon\Carbon::parse($tanggalAkhir)->format('d-m-Y') }}
            </p>

        @endif

    </div>

    <div class="section-title">
        Rekap Absensi Siswa
    </div>

    <table class="table">

        <thead>

            <tr>

                <th width="5%">No</th>

                <th width="30%">
                    Nama Siswa
                </th>

                <th width="15%">
                    Program
                </th>

                <th width="10%">
                    Kelas
                </th>

                <th width="10%">
                    Hadir
                </th>

                <th width="10%">
                    Izin
                </th>

                <th width="10%">
                    Sakit
                </th>

                <th width="10%">
                    Alpa
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($rekap as $item)

                <tr>

                    <td class="text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td>
                        {{ $item['nama_siswa'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['program_belajar'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['kelas'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['hadir'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['izin'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['sakit'] }}
                    </td>

                    <td class="text-center">
                        {{ $item['alpa'] }}
                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

    <h3>Ringkasan Absensi</h3>

    <table class="summary">

        <tr>
            <td>Total Hadir</td>
            <td>
                {{ collect($rekap)->sum(function($item){
                    return is_numeric($item['hadir']) ? $item['hadir'] : 0;
                }) }}
            </td>
        </tr>

        <tr>
            <td>Total Izin</td>
            <td>
                {{ collect($rekap)->sum(function($item){
                    return is_numeric($item['izin']) ? $item['izin'] : 0;
                }) }}
            </td>
        </tr>

        <tr>
            <td>Total Sakit</td>
            <td>
                {{ collect($rekap)->sum(function($item){
                    return is_numeric($item['sakit']) ? $item['sakit'] : 0;
                }) }}
            </td>
        </tr>

        <tr>
            <td>Total Alpa</td>
            <td>
                {{ collect($rekap)->sum(function($item){
                    return is_numeric($item['alpa']) ? $item['alpa'] : 0;
                }) }}
            </td>
        </tr>

    </table>

</body>

</html>