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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->onDelete('cascade');
            $table->tinyInteger('periode_bulan'); // 1-12
            $table->smallInteger('periode_tahun');
            $table->tinyInteger('hari_hadir')->default(26);
            $table->tinyInteger('tidak_hadir')->default(0);
            $table->tinyInteger('rapel_off')->default(0);   // hari libur masuk
            $table->tinyInteger('tidak_absen')->default(0); // tidak absen masuk/pulang
            $table->integer('total_potongan')->default(0);  // dalam rupiah
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('updated_by')->nullable()->constrained('users');
            $table->timestamps();
            $table->unique(['karyawan_id', 'periode_bulan', 'periode_tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
