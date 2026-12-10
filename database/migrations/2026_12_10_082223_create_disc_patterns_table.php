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
        Schema::create('disc_patterns', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_version_id')->nullable()->constrained('disc_test_versions')->cascadeOnDelete();
            $table->string('code', 30);
            $table->string('name', 150);
            $table->string('pattern_type', 30)->default('SINGLE')->index();
            $table->string('primary_dimension', 10)->nullable();
            $table->string('secondary_dimension', 10)->nullable();
            $table->decimal('min_primary_score', 6, 2)->nullable();
            $table->decimal('min_secondary_score', 6, 2)->nullable();
            $table->decimal('max_gap', 6, 2)->nullable();
            $table->unsignedSmallInteger('priority')->default(10);
            $table->string('source_reference', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['disc_test_version_id', 'code'], 'disc_patterns_ver_code_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_patterns');
    }
};
