<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fifo_layers', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10);
            $table->decimal('quantity', 8, 2);
            $table->decimal('unit_cost', 13, 2);
            $table->decimal('total_cost', 13, 2);
            $table->timestamps();
            $table->softDeletes();

            $table->index('part_number');
        });

        Schema::create('average_costs', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10);
            $table->decimal('quantity', 8, 2);
            $table->decimal('unit_cost', 11, 2);
            $table->timestamps();
            $table->softDeletes();

            $table->index('part_number');
        });

        Schema::create('material_requirements', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('request_group', 2)->nullable();
            $table->string('request_sequence', 3)->nullable();
            $table->string('part_number', 10)->nullable();
            $table->decimal('quantity', 8, 2);
            $table->string('requisition_code', 6)->nullable();
            $table->date('requisition_date')->nullable();
            $table->string('status', 1)->nullable();
            $table->boolean('printed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('stock_takes', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10)->nullable();
            $table->decimal('system_qty', 8, 2);
            $table->decimal('physical_qty', 8, 2);
            $table->date('stock_date')->nullable();
            $table->string('stock_time', 8)->nullable();
            $table->date('current_date')->nullable();
            $table->date('adjust_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('stock_differences', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10)->nullable();
            $table->decimal('system_qty', 8, 2);
            $table->decimal('physical_qty', 8, 2);
            $table->date('stock_date')->nullable();
            $table->string('stock_time', 8)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_deliveries', function (Blueprint $table) {
            $table->id();
            $table->string('delivery_code', 6)->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('acc_date')->nullable();
            $table->string('contract_number', 6)->nullable();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('voucher_type', 2)->nullable();
            $table->string('job_description_code', 9)->nullable();
            $table->string('invoice_code', 6)->nullable();
            $table->text('description')->nullable();
            $table->string('chassis', 25)->nullable();
            $table->string('engineer', 25)->nullable();
            $table->string('product', 15)->nullable();
            $table->string('police_number', 12)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->string('sequence_code', 2)->nullable();
            $table->integer('sequence_number');
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('operation_code', 10)->nullable();
            $table->date('work_date')->nullable();
            $table->decimal('work_hours', 6, 2);
            $table->string('start_time', 5)->nullable();
            $table->string('stop_time', 5)->nullable();
            $table->string('flags', 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('time_records', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 5)->nullable();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('operation_code', 10)->nullable();
            $table->string('operation_desc', 20)->nullable();
            $table->date('work_date')->nullable();
            $table->string('start_time', 8)->nullable();
            $table->string('stop_time', 8)->nullable();
            $table->decimal('work_hours', 5, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('time_in', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->string('hind_code', 10)->nullable();
            $table->string('hind_desc', 20)->nullable();
            $table->date('work_date')->nullable();
            $table->string('start_time', 8)->nullable();
            $table->string('stop_time', 8)->nullable();
            $table->decimal('work_hours', 5, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('giro_in', function (Blueprint $table) {
            $table->id();
            $table->string('bank_note', 8)->nullable();
            $table->string('giro_number', 14)->nullable();
            $table->string('bank_name', 10)->nullable();
            $table->string('account_no', 14)->nullable();
            $table->string('account1', 8)->nullable();
            $table->string('account2', 8)->nullable();
            $table->date('entry_date')->nullable();
            $table->date('due_date')->nullable();
            $table->date('due_date2')->nullable();
            $table->date('clear_date')->nullable();
            $table->string('from_party', 15)->nullable();
            $table->text('notes')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('cancel_code', 8)->nullable();
            $table->date('cancel_date')->nullable();
            $table->string('reason', 30)->nullable();
            $table->integer('part_count')->default(0);
            $table->string('is_third', 1)->nullable();
            $table->boolean('is_debit')->default(false);
            $table->string('is_ready', 1)->nullable();
            $table->text('memo_notes')->nullable();
            $table->string('is_last', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('general_entries', function (Blueprint $table) {
            $table->id();
            $table->string('bank_note', 8)->nullable();
            $table->string('giro_number', 2)->nullable();
            $table->string('account1', 8)->nullable();
            $table->string('account2', 8)->nullable();
            $table->date('entry_date')->nullable();
            $table->decimal('amount', 15, 2);
            $table->text('notes')->nullable();
            $table->boolean('is_debit')->default(false);
            $table->string('cancel_code', 8)->nullable();
            $table->date('cancel_date')->nullable();
            $table->integer('part_count')->default(0);
            $table->text('memo_notes')->nullable();
            $table->string('is_last', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ledger', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 8)->nullable();
            $table->string('description', 40)->nullable();
            $table->string('reference', 8)->nullable();
            $table->string('transaction_date', 8)->nullable();
            $table->decimal('amount', 15, 2);
            $table->integer('line_id')->default(0);
            $table->string('area', 1)->nullable();
            $table->string('fact', 7)->nullable();
            $table->string('is_corrected', 1)->nullable();
            $table->string('fid', 4)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ledger_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('account_code', 8)->nullable();
            $table->date('date')->nullable();
            $table->string('description', 40)->nullable();
            $table->decimal('amount', 13, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('gap_faktur', function (Blueprint $table) {
            $table->id();
            $table->string('faktur_code', 8)->nullable();
            $table->string('customer_code', 10)->nullable();
            $table->string('bank_note', 8)->nullable();
            $table->string('giro_number', 14)->nullable();
            $table->date('entry_date')->nullable();
            $table->date('clear_date')->nullable();
            $table->decimal('amount', 15, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('garansi_faktur', function (Blueprint $table) {
            $table->id();
            $table->string('faktur_code', 8)->nullable();
            $table->string('customer_code', 10)->nullable();
            $table->string('bank_note', 8)->nullable();
            $table->string('giro_number', 14)->nullable();
            $table->date('entry_date')->nullable();
            $table->date('clear_date')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('payment_status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('transaction_reports', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_type3', 1)->nullable();
            $table->string('voucher_number', 6);
            $table->date('voucher_date')->nullable();
            $table->string('reference_voucher', 6)->nullable();
            $table->string('vendor_code', 10)->nullable();
            $table->text('vendor_name')->nullable();
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->integer('job_unit')->nullable();
            $table->decimal('sparepart_amount', 11, 2);
            $table->string('tax_type', 1)->nullable();
            $table->decimal('tax_amount', 11, 2);
            $table->decimal('total_amount', 11, 2);
            $table->string('status', 5)->nullable();
            $table->text('notes')->nullable();
            $table->string('operator_code', 2)->nullable();
            $table->integer('copy_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('part_replacements', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10);
            $table->string('description_override', 60)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('part_replacements');
        Schema::dropIfExists('transaction_reports');
        Schema::dropIfExists('garansi_faktur');
        Schema::dropIfExists('gap_faktur');
        Schema::dropIfExists('ledger_adjustments');
        Schema::dropIfExists('ledger');
        Schema::dropIfExists('general_entries');
        Schema::dropIfExists('giro_in');
        Schema::dropIfExists('time_in');
        Schema::dropIfExists('time_records');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('job_deliveries');
        Schema::dropIfExists('stock_differences');
        Schema::dropIfExists('stock_takes');
        Schema::dropIfExists('material_requirements');
        Schema::dropIfExists('average_costs');
        Schema::dropIfExists('fifo_layers');
    }
};
