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
        Schema::create('disc_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_question_group_id')->constrained('disc_question_groups')->cascadeOnDelete();
            $table->foreignId('disc_dimension_id')->nullable()->constrained('disc_dimensions')->nullOnDelete();
            $table->foreignId('least_dimension_id')->nullable()->constrained('disc_dimensions')->nullOnDelete();
            $table->string('item_code', 30)->nullable();
            $table->text('statement_text');
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->unsignedSmallInteger('sort_order')->default(1);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['disc_question_group_id', 'sort_order'], 'disc_items_group_sort_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_items');
    }
};
