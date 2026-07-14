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
        Schema::create('parameter_kriterias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nama_kriteria');
            $table->float('batas_bawah');
            $table->float('batas_atas');
            $table->string('label_nilai')->nullable();
            $table->string('label_kehadiran')->nullable();
            $table->string('label_keaktifan')->nullable();
            $table->string('label_sikap')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parameter_kriterias');
    }
};
