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
        Schema::create('kalkulasi_insentifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('periode_bulan');
            $table->smallInteger('periode_tahun');
            $table->integer('insentif_penuh')->default(400000);
            $table->integer('potongan_tidak_hadir')->default(0);
            $table->integer('potongan_rapel_off')->default(0);
            $table->integer('potongan_tidak_absen')->default(0);
            $table->integer('total_potongan')->default(0);
            $table->integer('insentif_bersih')->default(0);
            $table->timestamps();
            $table->unique(['karyawan_id', 'periode_bulan', 'periode_tahun'], 'kalkulasi_insentifs_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kalkulasi_insentifs');
    }
};
