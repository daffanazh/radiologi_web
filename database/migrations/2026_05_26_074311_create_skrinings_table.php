<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('skrining', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasien')->onDelete('cascade');
            $table->boolean('riwayat_alergi_kontras')->default(false);
            $table->boolean('reaksi_alergi_berat')->default(false);
            $table->boolean('riwayat_asma')->default(false);
            $table->boolean('riwayat_penyakit_ginjal')->default(false);
            $table->string('status_tahap')->default('skrining');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skrinings');
    }
};
