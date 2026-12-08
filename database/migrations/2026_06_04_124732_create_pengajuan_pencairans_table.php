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
        Schema::create('pengajuan_pencairans', function (Blueprint $table) {
            $table->id();
            $table->tinyInteger('periode_bulan');
            $table->smallInteger('periode_tahun');
            $table->integer('total_karyawan')->default(0);
            $table->bigInteger('total_cair')->default(0);
            $table->bigInteger('total_potongan')->default(0);
            $table->enum('status', ['draft', 'pending', 'approved', 'rejected', 'done'])
                  ->default('draft');
            $table->text('catatan_owner')->nullable();
            $table->foreignId('diajukan_oleh')->constrained('users');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users');
            $table->foreignId('diproses_oleh')->nullable()->constrained('users');
            $table->timestamp('tanggal_ajuan')->nullable();
            $table->timestamp('tanggal_approval')->nullable();
            $table->date('tanggal_cair_rencana')->nullable();
            $table->date('tanggal_cair_realisasi')->nullable();
            $table->timestamps();
            $table->unique(['periode_bulan', 'periode_tahun'], 'pengajuan_pencairans_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pencairans');
    }
};
