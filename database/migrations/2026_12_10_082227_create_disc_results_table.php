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
        Schema::create('disc_results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_attempt_id')->unique()->constrained('disc_attempts')->cascadeOnDelete();
            $table->foreignId('disc_test_version_id')->constrained('disc_test_versions')->cascadeOnDelete();
            $table->foreignId('disc_pattern_id')->nullable()->constrained('disc_patterns')->nullOnDelete();
            $table->string('instrument_version', 30);
            $table->string('algorithm_version', 50);
            $table->boolean('has_official_norms')->default(false);
            $table->json('raw_most_scores');
            $table->json('raw_least_scores');
            $table->json('raw_change_scores');
            $table->json('converted_scores')->nullable();
            $table->string('dominant_profile', 30)->nullable()->index();
            $table->string('primary_dimension', 10)->nullable();
            $table->string('secondary_dimension', 10)->nullable();
            $table->json('interpretation_snapshot')->nullable();
            $table->json('scoring_breakdown')->nullable();
            $table->timestamp('computed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_results');
    }
};
