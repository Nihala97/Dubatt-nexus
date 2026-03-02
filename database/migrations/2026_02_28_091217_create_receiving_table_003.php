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
        Schema::create('receiving', function (Blueprint $table) {
            $table->id();
            $table->date('receipt_date');
            $table->unsignedBigInteger('supplier_id');
            $table->unsignedBigInteger('material_id');
            $table->decimal('invoice_qty', 12, 3);
            $table->decimal('received_qty', 12, 3);
            $table->string('unit');
            $table->string('vehicle_number');
            $table->string('lot_no')->unique();
            $table->string('remarks')->nullable();
            $table->string('status')->default('draft');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receiving');
    }
};
