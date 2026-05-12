<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('reports', function (Blueprint $table) {
            $table->string('source_type')->nullable()->after('water_source_id');
            $table->decimal('pinned_lat', 10, 7)->nullable()->after('description');
            $table->decimal('pinned_lng', 10, 7)->nullable()->after('pinned_lat');
            $table->string('photo')->nullable()->after('pinned_lng');
        });
    }
    public function down(): void {
        Schema::table('reports', function (Blueprint $table) {
            $table->dropColumn(['source_type', 'pinned_lat', 'pinned_lng', 'photo']);
        });
    }
};