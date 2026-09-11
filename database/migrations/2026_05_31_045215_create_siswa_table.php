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
        Schema::create('siswa', function (Blueprint $table) {

            $table->id('id_siswa');

            $table->unsignedBigInteger('id_user');

            $table->string('nama_siswa', 100);
            $table->date('tanggal_lahir');
            $table->text('alamat');
            $table->string('no_hp', 15);
            $table->string('nama_ortu', 100);
            $table->string('pekerjaan_ortu', 100);
            $table->string('program_belajar', 10);
            $table->string('kelas');
            $table->date('tanggal_daftar');

            $table->enum('status', [
                'Aktif',
                'Nonaktif'
            ]);

            $table->foreign('id_user')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};