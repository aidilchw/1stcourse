<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Struk Pembayaran SPP</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            width: 350px;
            margin: 20px auto;
            padding: 10px;
            font-size: 14px;
            color: #000;
        }

        .text-center {
            text-align: center;
        }

        .title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .subtitle {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td {
            padding: 3px 0;
            vertical-align: top;
        }

        .label {
            width: 120px;
        }

        .amount {
            font-size: 22px;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
        }

        .status {
            font-weight: bold;
            color: green;
        }

        @media print {

            body {
                margin: 0;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

    <div class="text-center">
        <div class="title">1ST COURSE</div>

        <div class="subtitle">
            STRUK PEMBAYARAN SPP
        </div>
    </div>

    <div class="line"></div>

    <table>
        <tr>
            <td class="label">No Struk</td>
            <td>: {{ $pembayaran->id_pembayaran }}</td>
        </tr>

        <tr>
            <td class="label">Tanggal Bayar</td>
            <td>: {{ date('d-m-Y', strtotime($pembayaran->tanggal_bayar)) }}</td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="label">Nama Siswa</td>
            <td>: {{ $pembayaran->siswa->nama_siswa }}</td>
        </tr>

        <tr>
            <td class="label">Program</td>
            <td>: {{ $pembayaran->siswa->program_belajar }}</td>
        </tr>

        <tr>
            <td class="label">Kelas</td>
            <td>: {{ $pembayaran->siswa->kelas }}</td>
        </tr>

        <tr>
            <td class="label">Periode</td>
            <td>: {{ $pembayaran->bulan }} {{ $pembayaran->tahun }}</td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td>
                : <span class="status">{{ $pembayaran->status }}</span>
            </td>
        </tr>

        @if($pembayaran->keterangan)
        <tr>
            <td class="label">Keterangan</td>
            <td>: {{ $pembayaran->keterangan }}</td>
        </tr>
        @endif
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="label">Jumlah Bayar</td>
            <td class="amount">
                Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
            </td>
        </tr>
    </table>

    <div class="line"></div>

    <table>
        <tr>
            <td class="label">Petugas</td>
            <td>: {{ $petugas }}</td>
        </tr>

        <tr>
            <td class="label">Dicetak</td>
            <td>: {{ now()->format('d-m-Y H:i') }}</td>
        </tr>
    </table>

    <div class="footer">
        <p>Terima Kasih</p>
        <strong>1st Course</strong>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>

</body>

</html>