@extends('layouts.app')

@section('title', 'Edit Siswa')

@section('page-title', 'Edit Siswa')

@section('content')

<div class="bg-slate-200 px-6 sm:px-8 py-6">

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-md overflow-hidden">
    <div class="p-6 border-b">
        <h2 class="text-2xl font-bold text-gray-800">
            Form Edit Siswa
        </h2>
    </div>

    <div class="p-6">
    <form action="{{ route('siswa.update', $siswa->id_siswa) }}"
      method="POST"
      onsubmit="return confirmUpdate(event)">
            @csrf
            @method('PUT')
            <div>
                <h3 class="text-lg font-semibold text-blue-600 mb-4">
                    Data Siswa
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Siswa
                        </label>
                        <input
                            type="text"
                            name="nama_siswa"
                            value="{{ old('nama_siswa', $siswa->nama_siswa) }}"
                            class="w-full border rounded-lg px-4 py-2 @error('nama_siswa') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required> 
                        @error('nama_siswa')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Lahir
                        </label>
                        <input
                            type="date"
                            name="tanggal_lahir"
                            value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                            class="w-full border rounded-lg px-4 py-2 @error('tanggal_lahir') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('tanggal_lahir')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            rows="3"
                            class="w-full border rounded-lg px-4 py-2 @error('alamat') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>{{ old('alamat', $siswa->alamat) }}</textarea>
                        @error('alamat')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            No HP
                        </label>
                        <input
                            type="text"
                            name="no_hp"
                            value="{{ old('no_hp', $siswa->no_hp) }}"
                            class="w-full border rounded-lg px-4 py-2 @error('no_hp') border-red-500 @else border-gray-300 @enderror focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        @error('no_hp')
                            <p class="text-red-500 text-sm mt-1">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Program Belajar
                        </label>
                        <select
                            name="program_belajar"
                            id="program_belajar"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            <option value="">-- Pilih Program --</option>
                            <option value="SD"
                                {{ old('program_belajar', $siswa->program_belajar) == 'SD' ? 'selected' : '' }}>
                                SD
                            </option>
                            <option value="SMP"
                                {{ old('program_belajar', $siswa->program_belajar) == 'SMP' ? 'selected' : '' }}>
                                SMP
                            </option>
                            <option value="SMA"
                                {{ old('program_belajar', $siswa->program_belajar) == 'SMA' ? 'selected' : '' }}>
                                SMA
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kelas
                        </label>
                        <select
                            name="kelas"
                            id="kelas"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Orang Tua
                        </label>
                        <input
                            type="text"
                            name="nama_ortu"
                            value="{{ old('nama_ortu', $siswa->nama_ortu) }}"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pekerjaan Orang Tua
                        </label>
                        <input
                            type="text"
                            name="pekerjaan_ortu"
                            value="{{ old('pekerjaan_ortu', $siswa->pekerjaan_ortu) }}"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Daftar
                        </label>
                        <input
                            type="date"
                            name="tanggal_daftar"
                            value="{{ old('tanggal_daftar', $siswa->tanggal_daftar) }}"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Status
                        </label>
                        <select
                            name="status"
                            class="w-full border rounded-lg px-4 py-2 border-gray-300 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                            required>
                            <option value="Aktif"
                                {{ old('status', $siswa->status) == 'Aktif' ? 'selected' : '' }}>
                                Aktif
                            </option>
                            <option value="Nonaktif"
                                {{ old('status', $siswa->status) == 'Nonaktif' ? 'selected' : '' }}>
                                Nonaktif
                            </option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-8 pt-4 border-t">
                    <a href="{{ route('siswa.index') }}"
                    class="px-5 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                        Kembali
                    </a>
                    <button
                        type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                        Update
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
</div>
</div>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const program = document.getElementById('program_belajar');
    const kelas = document.getElementById('kelas');

    const selectedKelas = "{{ old('kelas', $siswa->kelas) }}";

    function loadKelas() {

        kelas.innerHTML = '<option value="">-- Pilih Kelas --</option>';

        let daftarKelas = [];

        if (program.value === 'SD') {
            daftarKelas = [1,2,3,4,5,6];
        }

        if (program.value === 'SMP') {
            daftarKelas = [7,8,9];
        }

        if (program.value === 'SMA') {
            daftarKelas = [10,11,12];
        }

        daftarKelas.forEach(function(item){

            kelas.innerHTML += `
                <option value="${item}"
                    ${selectedKelas == item ? 'selected' : ''}>
                    ${item}
                </option>
            `;

        });
    }

    loadKelas();

    program.addEventListener('change', loadKelas);

});
</script>

@endpush