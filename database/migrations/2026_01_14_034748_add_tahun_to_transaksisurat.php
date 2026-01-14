<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tbl_transaksisurat', function (Blueprint $table) {
            // Tambah kolom tahun (year) setelah id_transaksisurat
            $table->year('tahun')->after('id_transaksisurat');

            // Tambah kolom nomor_urut (urutan per tahun) setelah tahun
            $table->integer('nomor_urut')->after('tahun');

            // Index untuk query lebih cepat
            $table->index(['tahun', 'nomor_urut']);
        });

        // Update data existing dengan tahun dari tgl_masuksurat
        DB::statement('
            UPDATE tbl_transaksisurat 
            SET tahun = YEAR(tgl_masuksurat),
                nomor_urut = id_transaksisurat
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tbl_transaksisurat', function (Blueprint $table) {
            $table->dropIndex(['tahun', 'nomor_urut']);
            $table->dropColumn(['tahun', 'nomor_urut']);
        });
    }
};
