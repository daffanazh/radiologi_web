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
        Schema::table('skrining', function (Blueprint $table) {
            if (!Schema::hasColumn('skrining', 'kreatinin')) {
                $table->decimal('kreatinin', 5, 2)->nullable()->after('riwayat_penyakit_ginjal');
            }

            if (!Schema::hasColumn('skrining', 'umur')) {
                $table->integer('umur')->nullable()->after('kreatinin');
            }

            if (!Schema::hasColumn('skrining', 'jenis_kelamin')) {
                $table->string('jenis_kelamin')->nullable()->after('umur');
            }

            if (!Schema::hasColumn('skrining', 'nilai_egfr')) {
                $table->integer('nilai_egfr')->nullable()->after('jenis_kelamin');
            }

            if (!Schema::hasColumn('skrining', 'kategori_kdigo')) {
                $table->string('kategori_kdigo')->nullable()->after('nilai_egfr');
            }

            if (!Schema::hasColumn('skrining', 'status_aman')) {
                $table->string('status_aman')->nullable()->after('kategori_kdigo');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('skrining', function (Blueprint $table) {
            $table->dropColumn([
                'kreatinin',
                'umur',
                'jenis_kelamin',
                'nilai_egfr',
                'kategori_kdigo',
                'status_aman',
            ]);
        });
    }
};
