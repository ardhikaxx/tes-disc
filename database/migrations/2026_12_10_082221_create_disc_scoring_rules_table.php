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
        Schema::create('disc_scoring_rules', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_version_id')->constrained('disc_test_versions')->cascadeOnDelete();
            $table->string('rule_key', 60);
            $table->string('rule_name', 150);
            $table->string('scoring_mode', 50)->default('most_least_change');
            $table->boolean('compute_change')->default(true);
            $table->boolean('use_conversion_table')->default(false);
            $table->decimal('most_weight', 5, 2)->default(1.00);
            $table->decimal('least_weight', 5, 2)->default(1.00);
            $table->json('tie_breaker_order')->nullable();
            $table->text('source_reference')->nullable();
            $table->json('config_json')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->unique(['disc_test_version_id', 'rule_key'], 'disc_scoring_rules_ver_key_uq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_scoring_rules');
    }
};
