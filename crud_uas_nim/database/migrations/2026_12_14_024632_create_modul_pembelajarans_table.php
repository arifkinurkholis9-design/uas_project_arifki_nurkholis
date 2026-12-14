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
        Schema::create('modul_pembelajarans', function (Blueprint $table) {
            $table->id('id_modul');
            $table->string('gambar');
            $table->string('judul_modul');
            $table->string('mata_kuliah');
            $table->string('jenjang');
            $table->string('file');
            $table->year('tahun_terbit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modul_pembelajarans');
    }
};
