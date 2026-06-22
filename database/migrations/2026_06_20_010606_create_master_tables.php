<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parts', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10)->unique();
            $table->string('description', 25);
            $table->text('description_long')->nullable();
            $table->string('replacement_part', 10)->nullable();
            $table->string('location', 8)->nullable();
            $table->string('unit', 3)->nullable();
            $table->date('created_date')->nullable();
            $table->decimal('avg_cost', 11, 2)->default(0);
            $table->decimal('last_cost', 11, 2)->default(0);
            $table->decimal('sales_price', 9, 0)->default(0);
            $table->decimal('stock_qty', 8, 2)->default(0);
            $table->decimal('po_req_qty', 8, 2)->default(0);
            $table->decimal('open_po_qty', 8, 2)->default(0);
            $table->date('last_order_date')->nullable();
            $table->decimal('qty_received_mtd', 8, 2)->default(0);
            $table->decimal('qty_received_ytd', 8, 2)->default(0);
            $table->date('last_receipt_date')->nullable();
            $table->decimal('qty_sold_mtd', 8, 2)->default(0);
            $table->decimal('qty_sold_ytd', 8, 2)->default(0);
            $table->date('last_sale_date')->nullable();
            $table->decimal('qty_return_mtd', 8, 2)->default(0);
            $table->decimal('qty_return_ytd', 8, 2)->default(0);
            $table->decimal('min_stock', 8, 2)->default(0);
            $table->decimal('max_stock', 8, 2)->default(0);
            $table->decimal('profit_percent', 11, 2)->default(0);
            $table->decimal('price1', 11, 2)->default(0);
            $table->date('price1_date')->nullable();
            $table->string('vendor1_code', 10)->nullable();
            $table->decimal('price2', 11, 2)->default(0);
            $table->date('price2_date')->nullable();
            $table->string('vendor2_code', 10)->nullable();
            $table->decimal('price3', 11, 2)->default(0);
            $table->date('price3_date')->nullable();
            $table->string('vendor3_code', 10)->nullable();
            $table->string('account_code', 8)->nullable();
            $table->string('status_flags', 3)->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('account_code');
            $table->index('location');
        });

        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code', 10)->unique();
            $table->string('name1', 40)->nullable();
            $table->string('address1_line1', 40)->nullable();
            $table->string('address1_line2', 40)->nullable();
            $table->string('city1', 25)->nullable();
            $table->string('zip1', 8)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('name2', 40)->nullable();
            $table->string('address2_line1', 40)->nullable();
            $table->string('address2_line2', 40)->nullable();
            $table->string('city2', 25)->nullable();
            $table->string('zip2', 8)->nullable();
            $table->string('name3', 40)->nullable();
            $table->string('contact_person1', 20)->nullable();
            $table->string('position1', 15)->nullable();
            $table->string('contact_person2', 20)->nullable();
            $table->string('position2', 15)->nullable();
            $table->string('contact_person3', 20)->nullable();
            $table->string('position3', 15)->nullable();
            $table->string('sales_code', 10)->nullable();
            $table->string('npwp', 16)->nullable();
            $table->date('last_visit_date')->nullable();
            $table->date('last_record_date')->nullable();
            $table->text('notes')->nullable();
            $table->string('product1', 9)->nullable();
            $table->string('product2', 9)->nullable();
            $table->string('product3', 9)->nullable();
            $table->string('file_no', 4)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code', 10)->unique();
            $table->string('name', 25)->nullable();
            $table->string('address', 30)->nullable();
            $table->string('city', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('npwp', 16)->nullable();
            $table->string('pkp', 16)->nullable();
            $table->decimal('payment_ytd', 13, 2)->default(0);
            $table->decimal('payment_mtd', 13, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('vendor_period_balances', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code', 10);
            $table->integer('period_year');
            $table->integer('period_month');
            $table->decimal('balance', 13, 2);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['vendor_code', 'period_year', 'period_month']);
        });

        Schema::create('job_orders', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 5);
            $table->string('job_type', 1);
            $table->date('job_date')->nullable();
            $table->string('contract_number', 6)->nullable();
            $table->integer('units')->default(0);
            $table->string('job_description_code', 9)->nullable();
            $table->text('notes')->nullable();
            $table->integer('units_finished')->default(0);
            $table->date('finish_date')->nullable();
            $table->string('chassis', 25)->nullable();
            $table->string('police_number', 10)->nullable();
            $table->string('customer_code', 10)->nullable();
            $table->string('customer_name', 25)->nullable();
            $table->string('customer_address', 30)->nullable();
            $table->string('customer_city', 20)->nullable();
            $table->string('customer_name2', 25)->nullable();
            $table->string('customer_address2', 30)->nullable();
            $table->string('customer_city2', 20)->nullable();
            $table->decimal('sparepart_cost', 13, 2)->default(0);
            $table->text('memo')->nullable();
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::table('job_orders', function (Blueprint $table) {
            $table->index(['job_number', 'job_type']);
        });

        Schema::create('job_details', function (Blueprint $table) {
            $table->id();
            $table->string('job_number', 5);
            $table->string('job_type', 1);
            $table->integer('job_unit');
            $table->decimal('cost0', 12, 2);
            $table->decimal('cost1', 12, 2);
            $table->decimal('cost2', 12, 2);
            $table->decimal('cost3', 12, 2);
            $table->decimal('total_cost', 12, 2);
            $table->string('status', 1)->nullable();
            $table->string('status2', 1)->nullable();
            $table->string('chassis', 25)->nullable();
            $table->string('engineer', 25)->nullable();
            $table->string('police_number', 15)->nullable();
            $table->string('product', 15)->nullable();
            $table->string('received_by', 10)->nullable();
            $table->date('receive_date')->nullable();
            $table->string('finish_code', 6)->nullable();
            $table->date('finish_date')->nullable();
            $table->string('delivery_code', 6)->nullable();
            $table->date('delivery_date')->nullable();
            $table->date('acc_date')->nullable();
            $table->date('actual_date')->nullable();
            $table->date('last_operation_date')->nullable();
            $table->string('last_operation_time', 8)->nullable();
            $table->string('operation_code', 10)->nullable();
            $table->string('operation_desc', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 6)->unique();
            $table->string('contract_name', 30)->nullable();
            $table->date('contract_date')->nullable();
            $table->decimal('sales_amount', 11, 0)->default(0);
            $table->string('sales_code', 2)->nullable();
            $table->string('customer_code', 10)->nullable();
            $table->string('customer_name', 25)->nullable();
            $table->string('customer_address', 30)->nullable();
            $table->string('customer_city', 20)->nullable();
            $table->string('customer_name2', 25)->nullable();
            $table->string('customer_address2', 30)->nullable();
            $table->string('customer_city2', 20)->nullable();
            $table->date('finish_date')->nullable();
            $table->string('status', 1)->nullable();
            $table->text('payment_notes')->nullable();
            $table->text('delivery_notes')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contract_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 6);
            $table->string('job_description_code', 9);
            $table->text('description')->nullable();
            $table->integer('units')->default(0);
            $table->decimal('unit_price', 11, 0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_descriptions', function (Blueprint $table) {
            $table->id();
            $table->string('job_code', 9)->unique();
            $table->string('description', 25)->nullable();
            $table->text('description_long')->nullable();
            $table->decimal('unit_price', 11, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_description_codes', function (Blueprint $table) {
            $table->id();
            $table->integer('position');
            $table->integer('length');
            $table->string('code', 5)->nullable();
            $table->string('description', 40)->nullable();
            $table->text('description_long')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_operations', function (Blueprint $table) {
            $table->id();
            $table->string('job_description_code', 9);
            $table->integer('sequence_number');
            $table->string('operation_code', 10)->nullable();
            $table->decimal('work_hours', 6, 2);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('profile_code', 6);
            $table->string('job_description_code', 9)->nullable();
            $table->decimal('unit_price', 11, 2);
            $table->integer('units')->default(0);
            $table->string('status', 1)->nullable();
            $table->decimal('sparepart_cost', 11, 2);
            $table->decimal('labor_cost', 11, 2);
            $table->decimal('overhead_cost', 11, 2);
            $table->decimal('profit', 11, 2);
            $table->decimal('total_cost', 11, 2);
            $table->string('job_number', 5)->nullable();
            $table->string('job_type', 1)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('job_materials', function (Blueprint $table) {
            $table->id();
            $table->string('job_description_code', 9);
            $table->string('part_number', 10)->nullable();
            $table->string('description', 25)->nullable();
            $table->decimal('quantity', 8, 2);
            $table->string('group_code', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code', 5)->unique();
            $table->string('name', 25)->nullable();
            $table->string('job_title', 25)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('number_sequences', function (Blueprint $table) {
            $table->id();
            $table->string('key', 10)->unique();
            $table->integer('current_value')->default(0);
            $table->integer('start_value')->default(0);
            $table->integer('stop_value')->default(0);
            $table->date('last_date')->nullable();
            $table->integer('digit_length')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('constants', function (Blueprint $table) {
            $table->id();
            $table->string('type', 3);
            $table->string('code', 10)->nullable();
            $table->string('char_value', 40)->nullable();
            $table->decimal('numeric_value', 15, 2)->nullable();
            $table->date('date_value')->nullable();
            $table->string('description', 20)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'code']);
        });

        Schema::create('accounts', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 10)->nullable();
            $table->string('account_code', 8)->nullable();
            $table->string('description', 25)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('groups', function (Blueprint $table) {
            $table->id();
            $table->string('part_number', 10)->nullable();
            $table->string('group_name', 25)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('audit_log', function (Blueprint $table) {
            $table->id();
            $table->string('username', 10)->nullable();
            $table->string('change_description', 30)->nullable();
            $table->string('voucher_number', 10)->nullable();
            $table->date('change_date')->nullable();
            $table->string('change_time', 8)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('username');
            $table->index('voucher_number');
        });

        Schema::create('user_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('username', 10)->nullable();
            $table->string('session_id', 3)->nullable();
            $table->date('work_date')->nullable();
            $table->string('start_time', 8)->nullable();
            $table->string('stop_time', 8)->nullable();
            $table->string('code', 1)->nullable();
            $table->string('program', 30)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('database_documentation', function (Blueprint $table) {
            $table->id();
            $table->string('file_name', 12)->nullable();
            $table->string('field_name', 10)->nullable();
            $table->integer('sequence')->default(0);
            $table->string('field_type', 1)->nullable();
            $table->integer('field_length')->default(0);
            $table->integer('field_decimals')->default(0);
            $table->string('file_name2', 12)->nullable();
            $table->string('field_name2', 10)->nullable();
            $table->text('notes')->nullable();
            $table->string('status', 1)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('database_documentation');
        Schema::dropIfExists('user_sessions');
        Schema::dropIfExists('audit_log');
        Schema::dropIfExists('groups');
        Schema::dropIfExists('accounts');
        Schema::dropIfExists('constants');
        Schema::dropIfExists('number_sequences');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('job_materials');
        Schema::dropIfExists('job_profiles');
        Schema::dropIfExists('job_operations');
        Schema::dropIfExists('job_description_codes');
        Schema::dropIfExists('job_descriptions');
        Schema::dropIfExists('contract_jobs');
        Schema::dropIfExists('contracts');
        Schema::dropIfExists('job_details');
        Schema::dropIfExists('job_orders');
        Schema::dropIfExists('vendor_period_balances');
        Schema::dropIfExists('vendors');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('parts');
    }
};
