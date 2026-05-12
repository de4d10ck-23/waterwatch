<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('water_sources')) {
            DB::statement("ALTER TABLE `water_sources` MODIFY `status` ENUM('safe','under_revision','ecoli_positive','coliform_positive','both_positive','contaminated','risk') NOT NULL DEFAULT 'safe'");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('water_sources')) {
            DB::statement("ALTER TABLE `water_sources` MODIFY `status` ENUM('safe','risk','contaminated') NOT NULL DEFAULT 'safe'");
        }
    }
};
