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
        Schema::table('customer', function (Blueprint $table) {
            //
            $table->foreignId('gedung_id')->nullable()->references('id_gedung')->on('gedung')->cascadeOnUpdate()->onDelete('set null');
            /*
            alter table customer add COLUMN gedung_id bigint unsigned null,
            add FOREIGN key (gedung_id) REFERENCES gedung (id_gedung)
            */
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer', function (Blueprint $table) {
            //
            $table->dropForeign(['gedung_id']);
            $table->dropColumn('gedung_id');
        });
    }
};
