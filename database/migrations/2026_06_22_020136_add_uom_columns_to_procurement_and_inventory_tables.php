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
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->string('uom', 10)->nullable()->after('quantity');
            $table->decimal('conversion_factor', 12, 4)->default(1.0000)->after('uom');
            $table->decimal('stock_qty', 10, 4)->default(0.0000)->after('conversion_factor');
        });

        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->string('uom', 10)->nullable()->after('quantity');
            $table->decimal('conversion_factor', 12, 4)->default(1.0000)->after('uom');
            $table->decimal('stock_qty', 10, 4)->default(0.0000)->after('conversion_factor');
            $table->decimal('stock_qty_received', 10, 4)->default(0.0000)->after('stock_qty');
        });

        Schema::table('goods_receipt_lines', function (Blueprint $table) {
            $table->string('uom', 10)->nullable()->after('quantity_received');
            $table->decimal('conversion_factor', 12, 4)->default(1.0000)->after('uom');
            $table->decimal('stock_qty_ordered', 10, 4)->default(0.0000)->after('conversion_factor');
            $table->decimal('stock_qty_received', 10, 4)->default(0.0000)->after('stock_qty_ordered');
        });

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->string('uom', 10)->nullable()->after('quantity');
            $table->decimal('conversion_factor', 12, 4)->default(1.0000)->after('uom');
            $table->decimal('stock_qty', 10, 4)->default(0.0000)->after('conversion_factor');
        });

        Schema::table('material_requirements', function (Blueprint $table) {
            $table->string('uom', 10)->nullable()->after('quantity');
            $table->decimal('conversion_factor', 12, 4)->default(1.0000)->after('uom');
            $table->decimal('stock_qty', 10, 4)->default(0.0000)->after('conversion_factor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->dropColumn(['uom', 'conversion_factor', 'stock_qty']);
        });

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropColumn(['uom', 'conversion_factor', 'stock_qty']);
        });

        Schema::table('goods_receipt_lines', function (Blueprint $table) {
            $table->dropColumn(['uom', 'conversion_factor', 'stock_qty_ordered', 'stock_qty_received']);
        });

        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->dropColumn(['uom', 'conversion_factor', 'stock_qty', 'stock_qty_received']);
        });

        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropColumn(['uom', 'conversion_factor', 'stock_qty']);
        });
    }
};
