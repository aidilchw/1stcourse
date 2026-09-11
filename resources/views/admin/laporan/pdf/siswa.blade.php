```blade
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <title>Laporan Data Siswa</title>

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

        .status-aktif {
            background: #dcfce7;
            font-weight: bold;
            text-align: center;
        }

        .status-nonaktif {
            background: #fee2e2;
            font-weight: bold;
            text-align: center;
        }
    </style>

</head>

<body>

    <div class="header">

        <h1>LAPORAN DATA SISWA</h1>

        <h2>1st Course</h2>

        <p>
            Tanggal Cetak :
            {{ now()->format('d-m-Y') }}
        </p>

    </div>

    <div class="section-title">
        Data Siswa
    </div>

    <table class="table">

        <thead>

            <tr>

                <th width="4%">No</th>

                <th width="15%">
                    Nama Siswa
                </th>

                <th width="10%">
                    Tanggal Lahir
                </th>

                <th width="12%">
                    Alamat
                </th>

                <th width="10%">
                    No HP
                </th>

                <th width="12%">
                    Nama Orang Tua
                </th>

                <th width="12%">
                    Pekerjaan Orang Tua
                </th>

                <th width="10%">
                    Program Belajar
                </th>

                <th width="5%">
                    Kelas
                </th>

                <th width="10%">
                    Tanggal Daftar
                </th>

                <th width="8%">
                    Status
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($siswa as $item)

                    <tr>

                        <td class="text-center">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $item->nama_siswa }}
                        </td>

                        <td class="text-center">
                            {{ $item->tanggal_lahir }}
                        </td>

                        <td>
                            {{ $item->alamat }}
                        </td>

                        <td>
                            {{ $item->no_hp }}
                        </td>

                        <td>
                            {{ $item->nama_ortu }}
                        </td>

                        <td>
                            {{ $item->pekerjaan_ortu }}
                        </td>

                        <td>
                            {{ $item->program_belajar }}
                        </td>

                        <td class="text-center">
                            {{ $item->kelas }}
                        </td>

                        <td class="text-center">
                            {{ $item->tanggal_daftar }}
                        </td>

                        <td class="
                        {{ $item->status == 'Aktif'
                ? 'status-aktif'
                : 'status-nonaktif'
                        }}
                        ">
                            {{ $item->status }}
                        </td>

                    </tr>

            @endforeach

            <tr class="total-row">

                <td colspan="10" class="text-right">
                    TOTAL SISWA
                </td>

                <td class="text-center">
                    {{ $siswa->count() }}
                </td>

            </tr>

        </tbody>
    </table>

    <h3>Ringkasan Data Siswa</h3>

    <table class="summary">

        <tr>
            <td>Siswa Aktif</td>
            <td>{{ $siswa->where('status', 'Aktif')->count() }}</td>
        </tr>

        <tr>
            <td>Siswa Nonaktif</td>
            <td>{{ $siswa->where('status', 'Nonaktif')->count() }}</td>
        </tr>

        <tr>
            <td><strong>Total Siswa</strong></td>
            <td><strong>{{ $siswa->count() }}</strong></td>
        </tr>

    </table>

</body>

</html>
```