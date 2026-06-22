<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\PurchaseOrderHeader;
use App\Models\PurchaseRequisition;
use App\Models\TimelineEntry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChatterTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    public function test_purchase_requisition_shows_timeline_entries()
    {
        $requisition = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-001',
            'voucher_date' => '2026-06-22',
            'part_number' => 'PART-A',
            'description' => 'Test Part',
            'quantity' => 10,
            'uom' => 'PCS',
            'status' => 'Draft',
            'workflow_status' => 'draft',
        ]);

        TimelineEntry::create([
            'timelineable_type' => PurchaseRequisition::class,
            'timelineable_id' => $requisition->id,
            'user_id' => $this->user->id,
            'type' => 'comment',
            'content' => 'Please expedite this requisition.',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('purchase-requisitions.show', $requisition->id));

        $response->assertStatus(200);
        $response->assertSee('Please expedite this requisition.');
        $response->assertSee('Chatter');
    }

    public function test_purchase_order_shows_timeline_entries()
    {
        $po = PurchaseOrderHeader::create([
            'voucher_number' => 'PO-2026-001',
            'voucher_date' => '2026-06-22',
            'vendor_code' => 'VEND-01',
            'vendor_name' => 'Supplier A',
            'total_amount' => 500000,
            'status' => 'Draft',
            'workflow_status' => 'draft',
        ]);

        TimelineEntry::create([
            'timelineable_type' => PurchaseOrderHeader::class,
            'timelineable_id' => $po->id,
            'user_id' => $this->user->id,
            'type' => 'comment',
            'content' => 'PO sent to vendor via email.',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('purchase-orders.show', $po->id));

        $response->assertStatus(200);
        $response->assertSee('PO sent to vendor via email.');
        $response->assertSee('Chatter');
    }

    public function test_contract_shows_timeline_entries()
    {
        $contract = Contract::create([
            'contract_number' => 'CTR-2026-001',
            'contract_name' => 'Annual Coachbuilding Maintenance',
            'contract_date' => '2026-06-22',
            'customer_code' => 'CUST-01',
            'customer_name' => 'Client A',
            'sales_amount' => 1000000,
            'status' => 'draft',
            'workflow_status' => 'draft',
        ]);

        TimelineEntry::create([
            'timelineable_type' => Contract::class,
            'timelineable_id' => $contract->id,
            'user_id' => $this->user->id,
            'type' => 'comment',
            'content' => 'Contract approved by legal.',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('contracts.show', $contract->id));

        $response->assertStatus(200);
        $response->assertSee('Contract approved by legal.');
        $response->assertSee('Chatter');
    }

    public function test_can_post_timeline_entry_with_attachment()
    {
        Storage::fake('local');
        $file = UploadedFile::fake()->create('contract_copy.pdf', 150);

        $contract = Contract::create([
            'contract_number' => 'CTR-2026-002',
            'contract_name' => 'Contract B',
            'contract_date' => '2026-06-22',
            'status' => 'draft',
            'workflow_status' => 'draft',
        ]);

        $response = $this->actingAs($this->user)
            ->post(route('timeline.store'), [
                'timelineable_type' => Contract::class,
                'timelineable_id' => $contract->id,
                'type' => 'comment',
                'content' => 'Here is the signed copy of the contract.',
                'attachment' => $file,
            ]);

        $response->assertRedirect();
        
        $entry = TimelineEntry::where('timelineable_type', Contract::class)->first();
        $this->assertNotNull($entry);
        $this->assertEquals('Here is the signed copy of the contract.', $entry->content);
        $this->assertEquals('attachment', $entry->type);
        $this->assertEquals('contract_copy.pdf', $entry->file_name);
        
        Storage::disk('local')->assertExists($entry->file_path);
    }

    public function test_can_download_timeline_attachment()
    {
        Storage::fake('local');
        $filePath = 'timeline-attachments/test_doc.txt';
        Storage::put($filePath, 'Document Content');

        $requisition = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-002',
            'voucher_date' => '2026-06-22',
            'part_number' => 'PART-A',
            'quantity' => 10,
            'uom' => 'PCS',
            'workflow_status' => 'draft',
        ]);

        $entry = TimelineEntry::create([
            'timelineable_type' => PurchaseRequisition::class,
            'timelineable_id' => $requisition->id,
            'user_id' => $this->user->id,
            'type' => 'attachment',
            'file_path' => $filePath,
            'file_name' => 'specs.txt',
            'file_mime' => 'text/plain',
            'file_size' => 16,
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('timeline.download', $entry->id));

        $response->assertStatus(200);
        $this->assertEquals('Document Content', $response->streamedContent());
    }

    public function test_download_timeline_attachment_not_found_returns_404()
    {
        $requisition = PurchaseRequisition::create([
            'voucher_number' => 'PR-2026-003',
            'voucher_date' => '2026-06-22',
            'part_number' => 'PART-A',
            'quantity' => 10,
            'uom' => 'PCS',
            'workflow_status' => 'draft',
        ]);

        $entry = TimelineEntry::create([
            'timelineable_type' => PurchaseRequisition::class,
            'timelineable_id' => $requisition->id,
            'user_id' => $this->user->id,
            'type' => 'attachment',
            'file_path' => 'timeline-attachments/non_existent.txt',
            'file_name' => 'missing.txt',
        ]);

        $response = $this->actingAs($this->user)
            ->get(route('timeline.download', $entry->id));

        $response->assertStatus(404);
    }
}
