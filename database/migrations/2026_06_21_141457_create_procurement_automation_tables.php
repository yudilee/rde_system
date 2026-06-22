<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. approval_workflows
        Schema::create('approval_workflows', function (Blueprint $table) {
            $table->id();
            $table->string('workflow_name', 100);
            $table->string('document_type', 80); // 'App\Models\PurchaseRequisition' etc.
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. approval_workflow_steps
        Schema::create('approval_workflow_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workflow_id');
            $table->integer('step_number');
            $table->string('step_name', 100);
            $table->string('approver_role', 50)->nullable();
            $table->unsignedBigInteger('approver_user_id')->nullable();
            $table->decimal('amount_min', 15, 2)->nullable();
            $table->decimal('amount_max', 15, 2)->nullable();
            $table->boolean('requires_all')->default(false);
            $table->integer('timeout_hours')->default(48);
            $table->integer('escalate_to_step')->nullable();
            $table->timestamps();

            $table->foreign('workflow_id')->references('id')->on('approval_workflows')->onDelete('cascade');
        });

        // 3. approval_requests
        Schema::create('approval_requests', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('workflow_id');
            $table->string('document_type', 80);
            $table->unsignedBigInteger('document_id');
            $table->integer('current_step')->default(1);
            $table->enum('status', ['pending', 'approved', 'rejected', 'escalated'])->default('pending');
            $table->unsignedBigInteger('requested_by')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('workflow_id')->references('id')->on('approval_workflows')->onDelete('cascade');
            $table->index(['document_type', 'document_id']);
        });

        // 4. approval_actions
        Schema::create('approval_actions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('approval_request_id');
            $table->integer('step_number');
            $table->enum('action', ['approved', 'rejected', 'escalated']);
            $table->unsignedBigInteger('acted_by')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->foreign('approval_request_id')->references('id')->on('approval_requests')->onDelete('cascade');
        });

        // 5. goods_receipts
        Schema::create('goods_receipts', function (Blueprint $table) {
            $table->id();
            $table->string('gr_number', 20)->unique();
            $table->date('gr_date');
            $table->string('po_number', 20);
            $table->string('vendor_code', 20);
            $table->unsignedBigInteger('received_by')->nullable();
            $table->unsignedBigInteger('posted_by')->nullable();
            $table->enum('status', ['draft', 'posted'])->default('draft');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        // 6. goods_receipt_lines
        Schema::create('goods_receipt_lines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('gr_id');
            $table->unsignedBigInteger('po_line_id')->nullable(); // FK to purchase_order_details if tracked
            $table->string('part_number', 20);
            $table->decimal('quantity_ordered', 10, 4);
            $table->decimal('quantity_received', 10, 4);
            $table->decimal('unit_cost', 13, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('gr_id')->references('id')->on('goods_receipts')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('goods_receipt_lines');
        Schema::dropIfExists('goods_receipts');
        Schema::dropIfExists('approval_actions');
        Schema::dropIfExists('approval_requests');
        Schema::dropIfExists('approval_workflow_steps');
        Schema::dropIfExists('approval_workflows');
    }
};
