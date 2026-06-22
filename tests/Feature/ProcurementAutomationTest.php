<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\PurchaseOrderHeader;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseRequisition;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptLine;
use App\Models\ApprovalWorkflow;
use App\Models\ApprovalWorkflowStep;
use App\Models\ApprovalRequest;
use App\Models\MaterialRequirement;
use App\Models\StockReservation;
use App\Models\StockTake;
use App\Models\TransactionDetail;
use App\Models\TransactionHeader;

class ProcurementAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Create standard roles for users
        $this->admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin User']);
        $this->manager = User::factory()->create(['role' => 'manager', 'name' => 'Manager User']);
        $this->operator = User::factory()->create(['role' => 'operator', 'name' => 'Operator User']);
    }

    public function test_purchase_requisition_submits_to_approval_workflow()
    {
        // Define a workflow for requisitions
        $workflow = ApprovalWorkflow::create([
            'workflow_name' => 'PR Approval Policy',
            'document_type' => PurchaseRequisition::class,
            'is_active' => true,
        ]);

        $step = ApprovalWorkflowStep::create([
            'workflow_id' => $workflow->id,
            'step_number' => 1,
            'step_name' => 'Supervisor Approval',
            'approver_role' => 'manager',
        ]);

        $part = Part::factory()->create(['stock_qty' => 10]);

        $this->actingAs($this->operator);

        // Save PR
        $pr = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-0001',
            'voucher_date' => now(),
            'part_number' => $part->part_number,
            'quantity' => 50,
            'workflow_status' => 'draft',
        ]);

        // Transition PR to submitted
        $pr->transitionTo('submitted');

        $this->assertEquals('submitted', $pr->getWorkflowStatus());

        // Verify Approval Request is created and pending
        $this->assertDatabaseHas('approval_requests', [
            'document_type' => PurchaseRequisition::class,
            'document_id' => $pr->id,
            'status' => 'pending',
            'current_step' => 1,
        ]);
    }

    public function test_approval_request_approve_and_reject_actions()
    {
        $workflow = ApprovalWorkflow::create([
            'workflow_name' => 'PR Approval Policy',
            'document_type' => PurchaseRequisition::class,
            'is_active' => true,
        ]);

        ApprovalWorkflowStep::create([
            'workflow_id' => $workflow->id,
            'step_number' => 1,
            'step_name' => 'Manager Approval',
            'approver_role' => 'manager',
        ]);

        $part = Part::factory()->create(['stock_qty' => 10]);
        $this->actingAs($this->operator);
        $pr = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-0002',
            'voucher_date' => now(),
            'part_number' => $part->part_number,
            'quantity' => 10,
            'workflow_status' => 'draft',
        ]);

        $pr->transitionTo('submitted');

        $approvalRequest = ApprovalRequest::where('document_id', $pr->id)->firstOrFail();

        // 1. Operator attempts to approve - should fail
        $this->actingAs($this->operator);
        $response = $this->post(route('approval-requests.action', $approvalRequest), [
            'action' => 'approve',
            'reason' => 'Approve by operator',
        ]);
        $response->assertSessionHas('error');
        $this->assertEquals('pending', $approvalRequest->fresh()->status);

        // 2. Manager approves - should succeed
        $this->actingAs($this->manager);
        $response = $this->post(route('approval-requests.action', $approvalRequest), [
            'action' => 'approve',
            'reason' => 'Approved by manager',
        ]);
        $response->assertSessionHas('success');
        $this->assertEquals('approved', $approvalRequest->fresh()->status);
        $this->assertEquals('approved', $pr->fresh()->getWorkflowStatus());

        // 3. Test Rejection
        $pr2 = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-0003',
            'voucher_date' => now(),
            'part_number' => $part->part_number,
            'quantity' => 20,
            'workflow_status' => 'draft',
        ]);
        $pr2->transitionTo('submitted');
        $approvalRequest2 = ApprovalRequest::where('document_id', $pr2->id)->firstOrFail();

        $response = $this->post(route('approval-requests.action', $approvalRequest2), [
            'action' => 'reject',
            'reason' => 'Rejecting due to budget',
        ]);
        $response->assertSessionHas('success');
        $this->assertEquals('rejected', $approvalRequest2->fresh()->status);
        $this->assertEquals('rejected', $pr2->fresh()->getWorkflowStatus());
    }

    public function test_goods_receipt_creation_and_posting()
    {
        $part = Part::factory()->create(['stock_qty' => 5, 'vendor1_code' => 'VND001']);
        
        // Setup PO Header & Detail
        $po = PurchaseOrderHeader::create([
            'voucher_number' => 'PO-2026-0001',
            'voucher_date' => now(),
            'vendor_code' => 'VND001',
            'vendor_name' => 'Supplier Inc',
            'total_amount' => 1000,
            'workflow_status' => 'confirmed',
        ]);

        $poDetail = PurchaseOrderDetail::create([
            'voucher_number' => 'PO-2026-0001',
            'part_number' => $part->part_number,
            'description' => 'Test Part',
            'quantity' => 10,
            'unit_price' => 100,
            'net_price' => 100,
            'amount' => 1000,
            'quantity_received' => 0,
        ]);

        // Create shortage requirement to test shortage allocation
        $requirement = MaterialRequirement::create([
            'job_number' => 'J001',
            'job_type' => 'A',
            'job_unit' => 1,
            'part_number' => $part->part_number,
            'quantity' => 8,
            'requisition_date' => now(),
            'status' => 'S', // Shortage
            'notes' => 'Shortage',
        ]);

        // Create existing partial stock reservation
        StockReservation::create([
            'part_number' => $part->part_number,
            'job_number' => 'J001',
            'job_unit' => 1,
            'quantity_reserved' => 2,
            'quantity_issued' => 0,
            'status' => 'reserved',
            'reserved_at' => now(),
        ]);

        $this->actingAs($this->admin);

        // 1. Create Draft Goods Receipt
        $grData = [
            'gr_date' => now()->format('Y-m-d'),
            'po_number' => 'PO-2026-0001',
            'notes' => 'Receiving items',
            'items' => [
                [
                    'part_number' => $part->part_number,
                    'quantity_ordered' => 10,
                    'quantity_received' => 6, // Receive 6 out of 10
                    'unit_cost' => 100,
                    'notes' => 'Good condition',
                ]
            ]
        ];

        $response = $this->post(route('goods-receipts.store'), $grData);
        $gr = GoodsReceipt::firstOrFail();
        $response->assertRedirect(route('goods-receipts.show', $gr->id));

        $this->assertEquals('draft', $gr->status);

        // 2. Post Goods Receipt
        $response = $this->post(route('goods-receipts.post', $gr->id));
        $response->assertRedirect(route('goods-receipts.show', $gr->id));
        $this->assertEquals('posted', $gr->fresh()->status);

        // Verify stock increment
        $this->assertEquals(11, $part->fresh()->stock_qty); // 5 + 6 = 11

        // Verify PO received quantity update
        $this->assertEquals(6, $poDetail->fresh()->quantity_received);
        $this->assertEquals('partial_received', $po->fresh()->getWorkflowStatus());

        // Verify TransactionHeader and TransactionDetail created
        $this->assertDatabaseHas('transaction_headers', [
            'voucher_number' => $gr->gr_number,
            'transaction_type2' => '00',
        ]);
        $this->assertDatabaseHas('transaction_details', [
            'voucher_number' => $gr->gr_number,
            'part_number' => $part->part_number,
            'quantity' => 6,
        ]);

        // Verify stock reservation shortage allocation (should reserve remaining 6 for J001)
        // Needed: 8 - 2 = 6. Allocated: 6. Total reserved now = 8.
        $this->assertEquals('A', $requirement->fresh()->status); // Now fully allocated!
        $this->assertEquals(8, StockReservation::where('job_number', 'J001')->sum('quantity_reserved'));
    }

    public function test_stock_take_posting_creates_adjustment_transactions()
    {
        $part = Part::factory()->create(['stock_qty' => 50, 'avg_cost' => 10]);
        
        $stockTake = StockTake::create([
            'part_number' => $part->part_number,
            'system_qty' => 50,
            'physical_qty' => 45, // Deficit of 5
            'stock_date' => now(),
        ]);

        $this->actingAs($this->admin);

        // Post stock take
        $response = $this->post(route('stock-takes.post', $stockTake->id));
        $response->assertRedirect(route('stock-takes.show', $stockTake->id));

        $stockTake->refresh();
        $this->assertNotNull($stockTake->adjust_date);

        // Verify part stock quantity decremented
        $this->assertEquals(45, $part->fresh()->stock_qty);

        // Verify transaction detail created (type 21: ADJ-)
        $this->assertDatabaseHas('transaction_details', [
            'part_number' => $part->part_number,
            'transaction_type2' => '21',
            'quantity' => 5,
        ]);
    }
}
