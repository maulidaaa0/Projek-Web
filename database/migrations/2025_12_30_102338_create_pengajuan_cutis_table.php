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
        if (! Schema::hasTable('pengajuan_cuti')) {
            Schema::create('pengajuan_cuti', function (Blueprint $table) {
                $table->integer('ID_PENGAJUAN')->primary();
                $table->integer('ID_PEGAWAI')->nullable();
                $table->integer('ID_JENIS_CUTI')->nullable();
                $table->integer('ID_MANAJER')->nullable();
                $table->date('TANGGAL_PENGAJUAN')->nullable();
                $table->date('TANGGAL_MULAI')->nullable();
                $table->date('TANGGAL_SELESAI')->nullable();
                $table->string('STATUS', 15)->nullable();

                $table->foreign('ID_PEGAWAI')
                    ->references('ID_PEGAWAI')
                    ->on('pegawai')
                    ->restrictOnDelete()
                    ->restrictOnUpdate();

                $table->foreign('ID_JENIS_CUTI')
                    ->references('ID_JENIS_CUTI')
                    ->on('jenis_cuti')
                    ->restrictOnDelete()
                    ->restrictOnUpdate();

                $table->foreign('ID_MANAJER')
                    ->references('ID_MANAJER')
                    ->on('manajer')
                    ->restrictOnDelete()
                    ->restrictOnUpdate();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_cutis');
    }
};
