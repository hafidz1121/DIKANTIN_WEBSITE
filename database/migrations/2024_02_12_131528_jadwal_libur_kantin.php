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
        Schema::create('jadwalLiburKantin', function (Blueprint $table) {
            $table->integer('id_jadwal')->autoIncrement();
            $table->string('keterangan', 100);
            $table->dateTime('tanggal_awal');
            $table->dateTime('tanggal_akhir');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
