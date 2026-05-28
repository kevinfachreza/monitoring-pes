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
        Schema::create('target_bulanans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('negara_id')->constrained('negaras')->cascadeOnDelete();
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('jan')->default(0);
            $table->unsignedInteger('feb')->default(0);
            $table->unsignedInteger('mar')->default(0);
            $table->unsignedInteger('apr')->default(0);
            $table->unsignedInteger('mei')->default(0);
            $table->unsignedInteger('jun')->default(0);
            $table->unsignedInteger('jul')->default(0);
            $table->unsignedInteger('agu')->default(0);
            $table->unsignedInteger('sep')->default(0);
            $table->unsignedInteger('okt')->default(0);
            $table->unsignedInteger('nov')->default(0);
            $table->unsignedInteger('des')->default(0);
            $table->timestamps();

            $table->unique(['negara_id', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('target_bulanans');
    }
};
