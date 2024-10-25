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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string("id_transaksi", 50);
            $table->string("id_customer", 9);
            $table->string("id_partisipan");
            $table->enum("tipe_partisipan", ["kantin", "kurir"]);
            $table->timestamps();

            $table->foreign("id_transaksi")->references("kode_tr")->on("transaksi")->onUpdate("cascade")->onDelete("cascade");
            $table->foreign("id_customer")->references("id_customer")->on("customer")->onUpdate("cascade")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
