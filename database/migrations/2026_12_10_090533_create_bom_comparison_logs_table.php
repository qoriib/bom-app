<?php

use App\Enums\ComparisonStage;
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
        Schema::create('bom_comparison_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_change_proposal_id')
                ->constrained('bom_change_proposals')
                ->cascadeOnDelete();
            $table->enum('comparison_stage', ComparisonStage::values());
            $table->string('item_no', 20)->nullable();
            $table->foreignId('component_id')
                ->nullable()
                ->constrained('materials')
                ->nullOnDelete();
            $table->string('field_name', 50)->nullable();
            $table->string('old_value', 255)->nullable();
            $table->string('new_value', 255)->nullable();
            $table->string('comparison_remark', 100);
            $table->boolean('is_matched')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users');
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_comparison_logs');
    }
};
