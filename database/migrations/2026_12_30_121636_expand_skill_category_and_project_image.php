<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `skills` MODIFY COLUMN `category` VARCHAR(50) NOT NULL DEFAULT 'frontend'");
            DB::statement("ALTER TABLE `projects` MODIFY COLUMN `image` VARCHAR(255) NULL DEFAULT ''");
        }
    }

    public function down(): void
    {
        // Keep widened columns to prevent data loss
    }
};
