<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // transaction_details — most queried join columns
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('transaction_type2');
            $table->index(['voucher_date', 'transaction_type2']);
        });

        // job_units — frequently filtered by job + status
        Schema::table('job_units', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('status');
        });

        // job_deliveries
        Schema::table('job_deliveries', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('contract_number');
        });

        // material_requirements — BOM explosion queries
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('part_number');
            $table->index('status');
        });

        // purchase_order_details
        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->index('part_number');
        });

        // purchase_requisitions
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('part_number');
            $table->index('status');
        });

        // accounts_payable
        Schema::table('accounts_payable', function (Blueprint $table) {
            $table->index('status');
            $table->index('voucher_date');
        });

        // accounts_receivable
        Schema::table('accounts_receivable', function (Blueprint $table) {
            $table->index('customer_code');
            $table->index('status');
            $table->index('voucher_date');
        });

        // time_records — job costing labor queries
        Schema::table('time_records', function (Blueprint $table) {
            $table->index('job_number');
            $table->index('employee_code');
            $table->index('work_date');
        });
    }

    public function down(): void
    {
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['transaction_type2']);
            $table->dropIndex(['voucher_date', 'transaction_type2']);
        });
        Schema::table('job_units', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['status']);
        });
        Schema::table('job_deliveries', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['contract_number']);
        });
        Schema::table('material_requirements', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['part_number']);
            $table->dropIndex(['status']);
        });
        Schema::table('purchase_order_details', function (Blueprint $table) {
            $table->dropIndex(['part_number']);
        });
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['part_number']);
            $table->dropIndex(['status']);
        });
        Schema::table('accounts_payable', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['voucher_date']);
        });
        Schema::table('accounts_receivable', function (Blueprint $table) {
            $table->dropIndex(['customer_code']);
            $table->dropIndex(['status']);
            $table->dropIndex(['voucher_date']);
        });
        Schema::table('time_records', function (Blueprint $table) {
            $table->dropIndex(['job_number']);
            $table->dropIndex(['employee_code']);
            $table->dropIndex(['work_date']);
        });
    }
};
