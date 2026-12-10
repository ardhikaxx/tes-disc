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
        Schema::create('disc_conversion_tables', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('disc_test_version_id')->constrained('disc_test_versions')->cascadeOnDelete();
            $table->foreignId('disc_dimension_id')->constrained('disc_dimensions')->cascadeOnDelete();
            $table->string('graph_type', 20)->default('CHANGE');
            $table->integer('raw_score');
            $table->decimal('converted_score', 6, 2);
            $table->string('band_label', 60)->nullable();
            $table->string('source_reference', 255)->nullable();
            $table->timestamps();

            $table->unique(
                ['disc_test_version_id', 'disc_dimension_id', 'graph_type', 'raw_score'],
                'disc_conv_ver_dim_graph_raw_uq'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disc_conversion_tables');
    }
};
