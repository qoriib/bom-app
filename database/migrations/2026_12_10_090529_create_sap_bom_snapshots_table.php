<?php

use App\Enums\SapSourceType;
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
        Schema::create('sap_bom_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('material_id')->constrained('materials');
            $table->string('plant', 20);
            $table->string('bom_usage', 20);
            $table->string('bom_number', 50);
            $table->string('alt_bom', 20);
            $table->string('bom_status', 20);
            $table->decimal('base_quantity', 15, 4);
            $table->string('base_uom', 20);
            $table->string('header_change_no', 50)->nullable();
            $table->string('bom_description', 255)->nullable();
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->enum('source_type', SapSourceType::values())
                ->default(SapSourceType::SapInitial->value);
            $table->string('source_filename', 255)->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users');
            $table->timestamps();

            $table->index(
                ['material_id', 'plant', 'bom_number', 'alt_bom', 'header_change_no'],
                'idx_bom_lookup'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_bom_snapshots');
    }
};
