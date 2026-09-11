<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Kursus')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body{
            background-color:#f4f6f9;
        }

        .sidebar{
            width:250px;
            min-height:100vh;
            background:#0d6efd;
        }

        .sidebar a{
            color:white;
            text-decoration:none;
            display:block;
            padding:12px 20px;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,.2);
        }

        .content{
            flex:1;
            padding:20px;
        }

        .navbar-custom{
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,.05);
        }
    </style>
</head>
<body>

<div class="d-flex">

    <div class="sidebar">

        <div class="text-center py-4 text-white">
            <h5>Sistem Kursus</h5>
            <small>{{ session('role') }}</small>
        </div>

        <a href="{{ url('/admin/dashboard') }}">Dashboard</a>
        <a href="{{ route('siswa.index') }}">Data Siswa</a>
        <a href="{{ route('pembayaran.index') }}">Pembayaran SPP</a>
        <a href="{{ route('pemasukan.index') }}">Pemasukan</a>
        <a href="{{ route('pengeluaran.index') }}">Pengeluaran</a>
        <a href="{{ route('absensi.index') }}">Absensi</a>

        <hr class="text-white">

        <a href="{{ route('laporan.siswa') }}">Laporan Siswa</a>
        <a href="{{ route('laporan.pembayaran') }}">Laporan Pembayaran</a>
        <a href="{{ route('laporan.keuangan') }}">Laporan Keuangan</a>

        <hr class="text-white">

        <a href="{{ route('logout') }}">Logout</a>

    </div>

    <div class="content">

        <nav class="navbar navbar-expand-lg navbar-custom mb-4">
            <div class="container-fluid">

                <span class="navbar-brand mb-0 h1">
                    @yield('page-title')
                </span>

                <div>
                    <strong>{{ session('username') }}</strong>
                </div>

            </div>
        </nav>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</div>

@yield('scripts')
</body>
</html>