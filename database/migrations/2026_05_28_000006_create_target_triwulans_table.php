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
        Schema::create('target_triwulans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('negara_id')->constrained('negaras')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('tw1_wisman')->default(0);
            $table->unsignedInteger('tw1_non_wisman')->default(0);
            $table->unsignedInteger('tw2_wisman')->default(0);
            $table->unsignedInteger('tw2_non_wisman')->default(0);
            $table->unsignedInteger('tw3_wisman')->default(0);
            $table->unsignedInteger('tw3_non_wisman')->default(0);
            $table->unsignedInteger('tw4_wisman')->default(0);
            $table->unsignedInteger('tw4_non_wisman')->default(0);
            $table->timestamps();

            $table->unique(['negara_id', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('target_triwulans');
    }
};
