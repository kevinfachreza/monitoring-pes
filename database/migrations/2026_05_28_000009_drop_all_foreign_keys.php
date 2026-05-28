<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $database = DB::getDatabaseName();

        $foreignKeys = DB::select(
            <<<'SQL'
                SELECT TABLE_NAME, CONSTRAINT_NAME
                FROM information_schema.TABLE_CONSTRAINTS
                WHERE CONSTRAINT_SCHEMA = ?
                    AND CONSTRAINT_TYPE = 'FOREIGN KEY'
                ORDER BY TABLE_NAME, CONSTRAINT_NAME
            SQL,
            [$database]
        );

        foreach ($foreignKeys as $foreignKey) {
            $table = str_replace('`', '``', $foreignKey->TABLE_NAME);
            $constraint = str_replace('`', '``', $foreignKey->CONSTRAINT_NAME);

            DB::statement("ALTER TABLE `{$table}` DROP FOREIGN KEY `{$constraint}`");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Foreign key definitions are intentionally not restored automatically.
    }
};
