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
        Schema::create('disc_answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_attempt_id')->constrained('disc_attempts')->cascadeOnDelete();
            $table->foreignId('disc_question_group_id')->constrained('disc_question_groups')->cascadeOnDelete();
            $table->foreignId('most_item_id')->constrained('disc_items')->cascadeOnDelete();
            $table->foreignId('least_item_id')->constrained('disc_items')->cascadeOnDelete();
            $table->timestamp('answered_at')->nullable();
            $table->timestamps();

            $table->unique(['disc_attempt_id', 'disc_question_group_id'], 'disc_answers_attempt_group_uq');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_answers');
    }
};
