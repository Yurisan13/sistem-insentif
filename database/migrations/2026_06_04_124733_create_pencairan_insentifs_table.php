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
        Schema::create('pencairan_insentifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('karyawan_id')->constrained()->onDelete('cascade');
            $table->foreignId('pengajuan_id')->constrained('pengajuan_pencairans');
            $table->tinyInteger('periode_bulan');
            $table->smallInteger('periode_tahun');
            $table->integer('jumlah_cair');
            $table->integer('total_potongan')->default(0);
            $table->enum('status', ['pending', 'approved', 'done'])->default('pending');
            $table->date('tanggal_cair')->nullable();
            $table->boolean('email_terkirim')->default(false);
            $table->timestamp('email_terkirim_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencairan_insentifs');
    }
};
