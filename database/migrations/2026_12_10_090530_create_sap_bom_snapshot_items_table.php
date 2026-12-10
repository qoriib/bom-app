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
        Schema::create('sap_bom_snapshot_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sap_bom_snapshot_id')
                ->constrained('sap_bom_snapshots')
                ->cascadeOnDelete();
            $table->string('item_no', 20);
            $table->string('item_id_code', 30)->nullable();
            $table->foreignId('component_id')->constrained('materials');
            $table->string('bom_component_name', 150);
            $table->string('item_category', 10)->default('L');
            $table->string('bom_category', 10)->default('M');
            $table->decimal('quantity', 15, 4);
            $table->string('uom', 20);
            $table->string('item_change_no', 50)->nullable();
            $table->string('deletion_indicator', 20)->nullable();
            $table->string('strategy', 20)->nullable();
            $table->string('item_group', 20)->nullable();
            $table->string('storage_location', 20)->nullable();
            $table->string('alt_item', 10)->nullable();
            $table->decimal('usage_probability', 6, 2)->nullable();
            $table->string('costing', 10)->nullable();
            $table->string('priority', 20)->nullable();
            $table->string('sap_flag', 20)->nullable();
            $table->string('combine_key', 120)->nullable()->index();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->timestamps();

            $table->index(['sap_bom_snapshot_id', 'item_no'], 'idx_snap_items_lookup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_bom_snapshot_items');
    }
};
