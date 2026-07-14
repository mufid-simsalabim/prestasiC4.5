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
        Schema::create('evaluasi_prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->constrained('siswas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rule_id')->nullable()->constrained('rule_c45_s')->nullOnDelete();
            $table->foreignId('parameter_id')->nullable()->constrained('parameter_kriterias')->nullOnDelete();
            $table->float('nilai_rata_ujian');
            $table->string('kategori_nilai');
            $table->string('kategori_kehadiran');
            $table->string('kategori_keaktifan');
            $table->string('kategori_sikap');
            $table->string('keputusan_akhir');
            $table->date('tanggal_evaluasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_prestasis');
    }
};
