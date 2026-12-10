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
        Schema::create('disc_attempts', function (Blueprint $table): void {
            $table->id();
            $table->string('attempt_token', 80)->unique();
            $table->foreignId('disc_test_id')->constrained('disc_tests')->cascadeOnDelete();
            $table->foreignId('disc_test_version_id')->constrained('disc_test_versions')->cascadeOnDelete();
            $table->string('participant_name', 150);
            $table->string('participant_email', 180)->nullable()->index();
            $table->string('session_id', 120)->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('status', 30)->default('IN_PROGRESS')->index();
            $table->unsignedSmallInteger('current_group_number')->default(1);
            $table->string('instrument_version_snapshot', 30);
            $table->string('algorithm_version_snapshot', 50);
            $table->json('version_snapshot_json')->nullable();
            $table->timestamp('started_at')->nullable()->index();
            $table->timestamp('submitted_at')->nullable()->index();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_attempts');
    }
};
