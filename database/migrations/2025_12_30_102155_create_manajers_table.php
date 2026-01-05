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
        if (! Schema::hasTable('manajer')) {
            Schema::create('manajer', function (Blueprint $table) {
                $table->integer('ID_MANAJER')->primary();
                $table->string('NAMA', 30)->nullable();
                $table->string('JABATAN', 20)->nullable();
                $table->string('EMAIL', 30)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('manajers');
    }
};
