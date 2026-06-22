<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('requisition_orders', function (Blueprint $table) {
            $table->id();
            $table->string('requisition_number', 20);
            $table->string('purchase_order_number', 20)->nullable();
            $table->string('part_number', 20)->nullable();
            $table->decimal('quantity_ordered', 8, 2)->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requisition_orders');
    }
};
