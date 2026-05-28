<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const MONTHS = [
        'jan',
        'feb',
        'mar',
        'apr',
        'mei',
        'jun',
        'jul',
        'agu',
        'sep',
        'okt',
        'nov',
        'des',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('target_bulanans', function (Blueprint $table) {
            foreach (self::MONTHS as $month) {
                $table->unsignedInteger($month.'_wisman')->default(0)->after($month);
                $table->unsignedInteger($month.'_non_wisman')->default(0)->after($month.'_wisman');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('target_bulanans', function (Blueprint $table) {
            foreach (self::MONTHS as $month) {
                $table->dropColumn([
                    $month.'_wisman',
                    $month.'_non_wisman',
                ]);
            }
        });
    }
};
