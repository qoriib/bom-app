<?php

use App\Enums\ProposalItemChangeOption;
use App\Enums\ProposalItemChangeStatus;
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
        Schema::create('bom_proposal_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bom_change_proposal_id')
                ->constrained('bom_change_proposals')
                ->cascadeOnDelete();
            $table->foreignId('original_snapshot_item_id')
                ->nullable()
                ->constrained('sap_bom_snapshot_items')
                ->nullOnDelete();
            $table->string('item_no', 20);
            $table->string('item_id_code', 30)->nullable();
            $table->foreignId('component_id')->constrained('materials');
            $table->string('bom_component_name', 150);
            $table->string('item_category', 10)->default('L');
            $table->decimal('quantity', 15, 4);
            $table->string('uom', 20);
            $table->string('item_change_no', 50)->nullable();
            $table->string('storage_location', 20)->nullable();
            $table->string('alt_item', 10)->nullable();
            $table->string('alt_item_group', 20)->nullable();
            $table->string('item_group', 20)->nullable();
            $table->string('strategy', 20)->nullable();
            $table->string('priority', 20)->nullable();
            $table->decimal('usage_probability', 6, 2)->nullable();
            $table->string('combine_key', 120)->nullable()->index();
            $table->enum('change_status', ProposalItemChangeStatus::values())
                ->default(ProposalItemChangeStatus::NoChange->value);
            $table->string('auto_remark', 20)->default('No Change');
            $table->enum('change_option', ProposalItemChangeOption::values())
                ->default(ProposalItemChangeOption::None->value);
            $table->string('option_code', 5)->nullable();
            $table->string('item_remark', 255)->nullable();
            $table->boolean('is_deleted_component')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bom_proposal_items');
    }
};
