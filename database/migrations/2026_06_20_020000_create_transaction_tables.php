<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_headers', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type1', 1)->nullable()->comment('I/O');
            $table->string('transaction_type2', 2)->nullable();
            $table->string('voucher_number', 10);
            $table->date('voucher_date')->nullable();
            $table->string('reference_voucher', 10)->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->text('vendor_name')->nullable();
            $table->decimal('sparepart_amount', 13, 2)->default(0);
            $table->string('tax_type', 1)->nullable();
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 13, 2)->default(0);
            $table->text('notes')->nullable();
            $table->string('status', 5)->nullable();
            $table->string('operator_code', 2)->nullable();
            $table->integer('copy_count')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index('voucher_number');
            $table->index('voucher_date');
        });

        Schema::create('transaction_details', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type1', 1)->nullable();
            $table->string('transaction_type2', 2)->nullable();
            $table->string('voucher_number', 10);
            $table->date('voucher_date')->nullable();
            $table->string('reference_voucher', 10)->nullable();
            $table->string('part_number', 10)->nullable();
            $table->string('description', 25)->nullable();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->decimal('quantity', 8, 2)->default(0);
            $table->decimal('unit_price', 13, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('net_price', 13, 2)->default(0);
            $table->decimal('amount', 13, 2)->default(0);
            $table->decimal('fifo_cost', 13, 2)->default(0);
            $table->decimal('avg_cost', 13, 2)->default(0);
            $table->decimal('std_cost', 13, 2)->default(0);
            $table->string('status', 1)->nullable();
            $table->string('account_code', 8)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('voucher_number');
            $table->index('part_number');
            $table->index('voucher_date');
        });

        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_number', 10);
            $table->date('voucher_date')->nullable();
            $table->string('part_number', 10)->nullable();
            $table->text('description')->nullable();
            $table->decimal('quantity', 8, 2)->default(0);
            $table->decimal('quantity_received', 8, 2)->default(0);
            $table->decimal('unit_price', 13, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('net_price', 13, 2)->default(0);
            $table->decimal('amount', 13, 2)->default(0);
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('voucher_number');
        });

        Schema::create('purchase_order_headers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_number', 10);
            $table->date('voucher_date')->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->text('vendor_name')->nullable();
            $table->decimal('sparepart_amount', 13, 2)->default(0);
            $table->string('tax_type', 1)->nullable();
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 13, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_number', 10);
            $table->date('voucher_date')->nullable();
            $table->string('requisition_type', 1)->nullable();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->string('part_number', 10)->nullable();
            $table->string('description', 25)->nullable();
            $table->decimal('quantity', 8, 2)->default(0);
            $table->decimal('quantity_ordered', 8, 2)->default(0);
            $table->integer('priority')->default(0);
            $table->text('notes')->nullable();
            $table->string('status', 3)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vendor_payments', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_number', 6)->nullable();
            $table->string('payment_code', 8)->nullable();
            $table->string('reference_payment', 14)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->decimal('amount', 13, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 8)->nullable();
            $table->string('reference_payment', 14)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('customer_code', 10)->nullable();
            $table->string('voucher_number', 6)->nullable();
            $table->decimal('amount', 11, 0);
            $table->string('status', 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('down_payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 8)->nullable();
            $table->string('reference_payment', 10)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('contract_number', 6)->nullable();
            $table->string('voucher_number', 6)->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->decimal('amount', 11, 0);
            $table->decimal('tax_amount', 11, 0);
            $table->string('tax_voucher', 17)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('other_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('type', 1)->nullable();
            $table->string('voucher_number', 10)->nullable();
            $table->date('voucher_date')->nullable();
            $table->string('payment_code', 8)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('amount', 14, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('accounts_payable', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code', 10)->nullable();
            $table->string('voucher_number', 6);
            $table->date('voucher_date')->nullable();
            $table->string('reference_voucher', 6)->nullable();
            $table->decimal('tax_amount', 11, 2);
            $table->decimal('total_amount', 13, 2);
            $table->decimal('paid_amount', 13, 2);
            $table->text('notes')->nullable();
            $table->string('account1', 8)->nullable();
            $table->string('account2', 8)->nullable();
            $table->string('status', 2)->nullable();
            $table->date('last_paid_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('vendor_code');
        });

        Schema::create('accounts_receivable', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 10)->nullable();
            $table->string('voucher_number', 6);
            $table->string('voucher_type', 1)->nullable();
            $table->date('voucher_date')->nullable();
            $table->string('reference_voucher', 6)->nullable();
            $table->decimal('tax_amount', 11, 0);
            $table->decimal('total_amount', 11, 0);
            $table->decimal('paid_amount', 11, 0);
            $table->decimal('paid_amount2', 11, 0);
            $table->string('status', 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tax_in', function (Blueprint $table) {
            $table->id();
            $table->string('tax_voucher', 19)->nullable();
            $table->date('tax_date')->nullable();
            $table->date('report_date')->nullable();
            $table->string('voucher_number', 6)->nullable();
            $table->date('voucher_date')->nullable();
            $table->decimal('vat_amount', 12, 2);
            $table->decimal('luxury_tax', 12, 2);
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('tax_out', function (Blueprint $table) {
            $table->id();
            $table->string('tax_voucher', 19)->nullable();
            $table->date('tax_date')->nullable();
            $table->date('report_date')->nullable();
            $table->string('voucher_number', 6)->nullable();
            $table->date('voucher_date')->nullable();
            $table->decimal('tax_amount', 10, 0);
            $table->string('type', 2)->nullable();
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tax_out');
        Schema::dropIfExists('tax_in');
        Schema::dropIfExists('accounts_receivable');
        Schema::dropIfExists('accounts_payable');
        Schema::dropIfExists('other_transactions');
        Schema::dropIfExists('down_payments');
        Schema::dropIfExists('customer_payments');
        Schema::dropIfExists('vendor_payments');
        Schema::dropIfExists('purchase_requisitions');
        Schema::dropIfExists('purchase_order_headers');
        Schema::dropIfExists('purchase_order_details');
        Schema::dropIfExists('transaction_details');
        Schema::dropIfExists('transaction_headers');
    }
};
