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
        Schema::create('pembayaran_spp', function (Blueprint $table) {

            $table->string('id_pembayaran', 20)->primary();

            $table->unsignedBigInteger('id_siswa');

            $table->string('bulan', 20);

            $table->year('tahun');

            $table->date('tanggal_bayar');

            $table->integer('jumlah');

            $table->enum('status', [
                'Lunas',
                'Belum Lunas'
            ]);

            $table->text('keterangan')->nullable();

            $table->foreign('id_siswa')
                ->references('id_siswa')
                ->on('siswa')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_spp');
    }
};