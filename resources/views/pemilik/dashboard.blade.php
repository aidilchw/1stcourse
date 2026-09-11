@extends('layouts.app')

@section('title', 'Dashboard Pemilik')

@section('content')

<!-- Background -->
<div class="fixed inset-0 -z-10 bg-center bg-cover brightness-50 blur-sm" style="background-image: url('{{ asset('images/gambar.jpg') }}');"></div>

<div class="py-6 px-4 container mx-auto lg:px-8">

```
<div class="bg-white/80 backdrop-blur-md rounded-xl shadow-md p-6 max-w-screen-lg mx-auto">

    {{-- Header --}}
    <div class="mb-6">

        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">
            📊 Dashboard Pemilik
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Monitoring perkembangan dan operasional 1st Course.
        </p>

    </div>

{{-- Statistik --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">

        {{-- Baris 1 --}}
    <div class="bg-blue-50 border border-blue-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Jumlah Siswa</p>
        <h3 class="text-2xl font-bold text-blue-600 mt-1">
            {{ $jumlahSiswa }}
        </h3>
    </div>

    <div class="bg-purple-50 border border-purple-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Total Absensi</p>
        <h3 class="text-2xl font-bold text-purple-600 mt-1">
            {{ $jumlahAbsensi }}
        </h3>
    </div>

    <div class="bg-green-50 border border-green-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Total Pembayaran</p>
        <h3 class="text-2xl font-bold text-green-600 mt-1">
            {{ $jumlahPembayaran }}
        </h3>
    </div>

    {{-- Baris 2 --}}
    <div class="bg-indigo-50 border border-indigo-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Saldo Kas</p>
        <h3 class="text-xl font-bold text-indigo-600 mt-1">
            Rp {{ number_format($saldo,0,',','.') }}
        </h3>
    </div>

    <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Total Pemasukan</p>
        <h3 class="text-xl font-bold text-emerald-600 mt-1">
            Rp {{ number_format($totalPemasukan,0,',','.') }}
        </h3>
    </div>

    <div class="bg-red-50 border border-red-100 rounded-xl p-4">
        <p class="text-sm text-gray-500">Total Pengeluaran</p>
        <h3 class="text-xl font-bold text-red-600 mt-1">
            Rp {{ number_format($totalPengeluaran,0,',','.') }}
        </h3>
    </div>

</div>

{{-- Grafik Pertumbuhan Siswa --}}
<div class="mb-10">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-4">

        <div>

            <h2 class="text-xl font-semibold text-gray-700">

                📈 Pertumbuhan Siswa

                @if($bulan)
                    -
                    {{ \Carbon\Carbon::create()->month((int) $bulan)->translatedFormat('F') }}
                @endif

                {{ $tahun }}

            </h2>

            <p class="text-sm text-gray-500">
                Jumlah siswa yang mendaftar berdasarkan periode yang dipilih.
            </p>

        </div>

        <form method="GET" class="flex gap-2">

            <select
                name="bulan"
                class="border rounded-lg px-3 py-2 text-sm"
            >
                <option value="">
                    Semua Bulan
                </option>

                @for($i = 1; $i <= 12; $i++)

                    <option
                        value="{{ $i }}"
                        {{ $bulan == $i ? 'selected' : '' }}
                    >
                        {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                    </option>

                @endfor

            </select>

            <select
                name="tahun"
                class="border rounded-lg px-3 py-2 text-sm"
            >

                @for($t = date('Y'); $t >= date('Y') - 5; $t--)

                    <option
                        value="{{ $t }}"
                        {{ $tahun == $t ? 'selected' : '' }}
                    >
                        {{ $t }}
                    </option>

                @endfor

            </select>

            <button
                type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm"
            >
                Filter
            </button>

        </form>

    </div>

    <div class="w-full h-[300px]">
        <canvas id="chartSiswa"></canvas>
    </div>

</div>

    {{-- Pembayaran & Pengeluaran --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">

        <div class="bg-white border rounded-xl shadow-sm">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">
                    💳 Pembayaran Terbaru
                </h3>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>
                            <th class="px-4 py-3 text-left">Siswa</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pembayaranTerbaru as $item)

                        <tr class="border-t">

                            <td class="px-4 py-3">
                                {{ $item->siswa->nama_siswa ?? '-' }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal_bayar }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->jumlah,0,',','.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                Belum ada data
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="bg-white border rounded-xl shadow-sm">

            <div class="p-4 border-b">
                <h3 class="font-semibold text-gray-800">
                    💸 Pengeluaran Terbaru
                </h3>
            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full text-sm">

                    <thead class="bg-gray-50">

                        <tr>
                            <th class="px-4 py-3 text-left">Kategori</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-right">Jumlah</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($pengeluaranTerbaru as $item)

                        <tr class="border-t">

                            <td class="px-4 py-3">
                                {{ $item->kategori }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->tanggal }}
                            </td>

                            <td class="px-4 py-3 text-right">
                                Rp {{ number_format($item->jumlah,0,',','.') }}
                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="3" class="px-4 py-4 text-center text-gray-500">
                                Belum ada data
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Shortcut --}}
    <div class="mb-8">

        <h2 class="text-lg font-semibold text-gray-800 mb-4">
            🚀 Akses Cepat
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

            <a href="{{ route('laporan.siswa') }}"
               class="bg-white border rounded-xl p-4 hover:shadow-md transition">
                📚 Laporan Siswa
            </a>

            <a href="{{ route('laporan.pembayaran') }}"
               class="bg-white border rounded-xl p-4 hover:shadow-md transition">
                💳 Pembayaran
            </a>

            <a href="{{ route('laporan.absensi') }}"
               class="bg-white border rounded-xl p-4 hover:shadow-md transition">
                📋 Absensi
            </a>

            <a href="{{ route('laporan.keuangan') }}"
               class="bg-white border rounded-xl p-4 hover:shadow-md transition">
                💰 Keuangan
            </a>

        </div>

    </div>

    {{-- Footer --}}
    <div class="text-center text-xs text-gray-500">

        📅 Data terakhir diperbarui:
        {{ now()->format('d M Y H:i') }} WIB

    </div>

</div>
```

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(document.getElementById('chartSiswa'), {

    type: 'line',

    data: {

    labels: {!! json_encode(
        $grafikSiswa->pluck('bulan')->map(function($b) {
            return \Carbon\Carbon::create()->month($b)->translatedFormat('F');
        })
    ) !!},

        datasets: [{

            label: 'Jumlah Siswa',

            data: {!! json_encode($grafikSiswa->pluck('total')) !!},

            borderColor: '#2563eb',

            backgroundColor: 'rgba(37,99,235,0.15)',

            fill: true,

            tension: 0.3

        }]
    },

    options: {

        responsive: true,

        maintainAspectRatio: false,

        scales: {
            y: {
                beginAtZero: true
            }
        }

    }

});

</script>

@endsection
