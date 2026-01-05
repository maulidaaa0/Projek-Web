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
        if (! Schema::hasTable('jenis_cuti')) {
            Schema::create('jenis_cuti', function (Blueprint $table) {
                $table->integer('ID_JENIS_CUTI')->primary();
                $table->string('NAMA_JENIS', 50)->nullable();
                $table->integer('JUMLAH_HARI_MAKSIMAL')->nullable();
                $table->text('DESKRIPSI')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_cutis');
    }
};
