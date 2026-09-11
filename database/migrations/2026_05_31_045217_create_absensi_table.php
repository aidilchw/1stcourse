<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {

            $table->id('id_absensi');

            $table->unsignedBigInteger('id_siswa');

            $table->date('tanggal');

            $table->enum('status', [
                'Hadir',
                'Izin',
                'Sakit',
                'Alpa'
            ]);

            $table->text('keterangan')->nullable();

            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('siswa')
                ->onDelete('cascade');

            $table->unique(['id_siswa', 'tanggal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};
