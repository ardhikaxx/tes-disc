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
        Schema::create('disc_tests', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('title', 180);
            $table->string('subtitle', 255)->nullable();
            $table->text('description')->nullable();
            $table->text('instructions_summary')->nullable();
            $table->unsignedSmallInteger('estimated_minutes')->default(10);
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_public_default')->default(false)->index();
            $table->boolean('require_email')->default(false);
            $table->unsignedBigInteger('current_version_id')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_tests');
    }
};
