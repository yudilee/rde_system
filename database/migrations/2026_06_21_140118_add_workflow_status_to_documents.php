<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Add workflow_status columns to all major documents.
 * We keep legacy `status` columns intact for backward compat.
 * New `workflow_status` is the Odoo-style state machine field.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Job Orders — coachbuild production lifecycle
        Schema::table('job_orders', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft')->after('status');
            $table->timestamp('confirmed_at')->nullable()->after('workflow_status');
            $table->unsignedBigInteger('confirmed_by')->nullable()->after('confirmed_at');
        });

        // Contracts
        Schema::table('contracts', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft')->after('status');
        });

        // Purchase Requisitions
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft')->after('status');
            $table->unsignedBigInteger('submitted_by')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->text('rejection_reason')->nullable();
        });

        // Purchase Orders
        Schema::table('purchase_order_headers', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft');
            $table->string('status', 10)->nullable()->after('workflow_status'); // add proper status
            $table->date('expected_delivery_date')->nullable();
        });

        // Accounts Payable
        Schema::table('accounts_payable', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft')->after('status');
        });

        // Accounts Receivable
        Schema::table('accounts_receivable', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft')->after('status');
        });

        // Proformas (Quotes)
        Schema::table('proformas', function (Blueprint $table) {
            $table->string('workflow_status', 30)->default('draft');
        });
    }

    public function down(): void
    {
        Schema::table('job_orders', function (Blueprint $table) {
            $table->dropColumn(['workflow_status', 'confirmed_at', 'confirmed_by']);
        });
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropColumn('workflow_status');
        });
        Schema::table('purchase_requisitions', function (Blueprint $table) {
            $table->dropColumn(['workflow_status', 'submitted_by', 'submitted_at',
                                 'approved_by', 'approved_at', 'rejection_reason']);
        });
        Schema::table('purchase_order_headers', function (Blueprint $table) {
            $table->dropColumn(['workflow_status', 'status', 'expected_delivery_date']);
        });
        Schema::table('accounts_payable', function (Blueprint $table) {
            $table->dropColumn('workflow_status');
        });
        Schema::table('accounts_receivable', function (Blueprint $table) {
            $table->dropColumn('workflow_status');
        });
        Schema::table('proformas', function (Blueprint $table) {
            $table->dropColumn('workflow_status');
        });
    }
};
