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
        if (! Schema::hasTable('departemen')) {
            Schema::create('departemen', function (Blueprint $table) {
                $table->integer('ID_DEPARTEMEN')->primary();
                $table->integer('ID_PEGAWAI')->nullable();
                $table->integer('ID_MANAJER')->nullable();
                $table->string('NAMA_DEPARTEMEN', 30)->nullable();
                $table->string('LOKASI', 50)->nullable();

                $table->foreign('ID_PEGAWAI')
                    ->references('ID_PEGAWAI')
                    ->on('pegawai')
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
        Schema::dropIfExists('departemens');
    }
};
