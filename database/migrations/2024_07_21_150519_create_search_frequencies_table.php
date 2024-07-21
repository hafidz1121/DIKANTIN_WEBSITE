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
        Schema::create('search_frequencies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('search_term', 255);
            $table->integer('frequency');
            $table->timestamp('last_searched');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('search_frequencies');
    }
};
