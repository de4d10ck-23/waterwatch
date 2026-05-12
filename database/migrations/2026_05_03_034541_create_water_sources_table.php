<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('water_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type'); // Spring, Well, River, Reservoir, Deep Well
            $table->enum('status', ['safe', 'risk', 'contaminated'])->default('safe');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('barangay')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('water_sources'); }
};