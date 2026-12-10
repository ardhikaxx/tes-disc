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
        Schema::create('disc_test_versions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_id')->constrained('disc_tests')->cascadeOnDelete();
            $table->string('version_number', 30);
            $table->string('algorithm_version', 50)->default('tally-change-v1');
            $table->string('scoring_method', 50)->default('most_least_tally');
            $table->unsignedSmallInteger('expected_group_count')->default(24);
            $table->unsignedTinyInteger('items_per_group')->default(4);
            $table->boolean('has_official_norms')->default(false);
            $table->string('instrument_source', 255)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 30)->default('DRAFT')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['disc_test_id', 'version_number'], 'disc_test_versions_test_ver_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_test_versions');
    }
};
