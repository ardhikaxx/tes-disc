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
        Schema::create('disc_question_groups', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_version_id')->constrained('disc_test_versions')->cascadeOnDelete();
            $table->unsignedSmallInteger('group_number');
            $table->string('prompt_text', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['disc_test_version_id', 'group_number'], 'disc_qgroups_ver_num_idx');
            $table->index(['disc_test_version_id', 'sort_order'], 'disc_qgroups_ver_sort_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_question_groups');
    }
};
