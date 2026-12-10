<?php

use App\Enums\ProposalStatus;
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
        Schema::create('bom_change_proposals', function (Blueprint $table) {
            $table->id();
            $table->string('proposal_code', 50)->unique();
            $table->foreignId('base_snapshot_id')->constrained('sap_bom_snapshots');
            $table->foreignId('updated_sap_snapshot_id')
                ->nullable()
                ->constrained('sap_bom_snapshots');
            $table->string('target_change_no', 50)->nullable();
            $table->string('bom_no_doc', 50)->nullable();
            $table->string('product_code', 64)->nullable();
            $table->string('reference_code', 100)->nullable();
            $table->date('issued_date')->nullable();
            $table->decimal('batch_size', 15, 4)->nullable();
            $table->string('pack_size', 50)->nullable();
            $table->decimal('proposed_base_quantity', 15, 4);
            $table->string('proposed_base_uom', 20);
            $table->text('notes')->nullable();
            $table->enum('status', ProposalStatus::values())
                ->default(ProposalStatus::Draft->value);
            $table->foreignId('created_by')->constrained('users');
            $table->foreignId('reviewed_by')->nullable()->constrained('users');
            $table->timestamp('reviewed_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_change_proposals');
    }
};
