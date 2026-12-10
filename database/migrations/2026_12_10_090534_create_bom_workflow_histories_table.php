<?php

use App\Enums\UserRole;
use App\Enums\WorkflowAction;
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
        Schema::create('bom_workflow_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_change_proposal_id')
                ->constrained('bom_change_proposals')
                ->cascadeOnDelete();
            $table->foreignId('actor_id')->constrained('users');
            $table->enum('actor_role', UserRole::values());
            $table->enum('action', WorkflowAction::values());
            $table->text('comment')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_workflow_histories');
    }
};
