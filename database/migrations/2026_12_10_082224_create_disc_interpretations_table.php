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
        Schema::create('disc_interpretations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_version_id')->nullable()->constrained('disc_test_versions')->cascadeOnDelete();
            $table->foreignId('disc_dimension_id')->nullable()->constrained('disc_dimensions')->cascadeOnDelete();
            $table->foreignId('disc_pattern_id')->nullable()->constrained('disc_patterns')->cascadeOnDelete();
            $table->string('interpretation_type', 30)->default('DIMENSION')->index();
            $table->string('score_band', 30)->nullable();
            $table->decimal('min_score', 6, 2)->nullable();
            $table->decimal('max_score', 6, 2)->nullable();
            $table->string('title', 180);
            $table->text('summary');
            $table->text('decision_making')->nullable();
            $table->text('communication_style')->nullable();
            $table->text('work_environment')->nullable();
            $table->json('strengths')->nullable();
            $table->json('challenges')->nullable();
            $table->json('development_advice')->nullable();
            $table->string('source_reference', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['interpretation_type', 'disc_dimension_id'], 'disc_interp_type_dim_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_interpretations');
    }
};
