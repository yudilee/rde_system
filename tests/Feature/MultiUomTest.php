<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\PartUomConversion;
use App\Models\Vendor;
use App\Models\PurchaseOrderHeader;
use App\Models\PurchaseOrderDetail;
use App\Models\PurchaseRequisition;
use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptLine;
use App\Models\StockTake;
use App\Models\TransactionDetail;
use App\Models\TransactionHeader;
use App\Services\CostCalculationService;
use Illuminate\Support\Facades\DB;

class MultiUomTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin', 'name' => 'Admin User']);
        $this->actingAs($this->admin);
    }

    public function test_can_create_part_with_uom_conversions()
    {
        $response = $this->post(route('parts.store'), [
            'part_number' => 'PART-UOM1',
            'description' => 'Test Part with UOM',
            'unit' => 'PCS',
            'location' => 'A1',
            'account_code' => '11300',
            'stock_qty' => 10,
            'uom_conversions' => [
                [
                    'uom' => 'BOX',
                    'conversion_factor' => 10.0000,
                ],
                [
                    'uom' => 'PACK',
                    'conversion_factor' => 5.0000,
                ]
            ]
        ]);

        $response->assertRedirect(route('parts.index'));

        $this->assertDatabaseHas('parts', ['part_number' => 'PART-UOM1', 'unit' => 'PCS']);
        $this->assertDatabaseHas('part_uom_conversions', ['part_number' => 'PART-UOM1', 'uom' => 'BOX', 'conversion_factor' => 10.0000]);
        $this->assertDatabaseHas('part_uom_conversions', ['part_number' => 'PART-UOM1', 'uom' => 'PACK', 'conversion_factor' => 5.0000]);
    }

    public function test_purchase_requisition_with_alternate_uom()
    {
        $part = Part::factory()->create(['part_number' => 'PART-UOM2', 'unit' => 'PCS']);
        PartUomConversion::create([
            'part_number' => 'PART-UOM2',
            'uom' => 'BOX',
            'conversion_factor' => 12.0000,
        ]);

        $response = $this->post(route('purchase-requisitions.store'), [
            'voucher_number' => 'PR-UOM-01',
            'voucher_date' => '2026-06-22',
            'part_number' => 'PART-UOM2',
            'description' => 'Requisition in BOX',
            'quantity' => 5,
            'uom' => 'BOX',
            'conversion_factor' => 12.0000,
        ]);

        $response->assertRedirect(route('purchase-requisitions.index'));

        $this->assertDatabaseHas('purchase_requisitions', [
            'voucher_number' => 'PR-UOM-01',
            'part_number' => 'PART-UOM2',
            'quantity' => 5.00,
            'uom' => 'BOX',
            'conversion_factor' => 12.0000,
            'stock_qty' => 60.0000, // 5 * 12
        ]);
    }

    public function test_converting_pr_in_alternate_uom_to_po()
    {
        $part = Part::factory()->create([
            'part_number' => 'PART-UOM3',
            'unit' => 'PCS',
            'avg_cost' => 10.00,
            'vendor1_code' => 'VND1'
        ]);
        Vendor::create([
            'vendor_code' => 'VND1',
            'name' => 'Vendor One'
        ]);

        $pr = PurchaseRequisition::create([
            'voucher_number' => 'PR-UOM-03',
            'voucher_date' => '2026-06-22',
            'part_number' => 'PART-UOM3',
            'description' => 'BOX request',
            'quantity' => 5,
            'uom' => 'BOX',
            'conversion_factor' => 10.0000,
            'stock_qty' => 50.0000,
            'workflow_status' => 'approved',
        ]);

        $response = $this->post(route('purchase-requisitions.create-po', $pr));
        
        $poHeader = PurchaseOrderHeader::orderBy('id', 'desc')->firstOrFail();
        $response->assertRedirect(route('purchase-orders.show', $poHeader->id));

        // Total amount = 5 BOX * ($10 * 10) = 500
        $this->assertEquals(500.00, $poHeader->total_amount);

        $this->assertDatabaseHas('purchase_order_details', [
            'voucher_number' => $poHeader->voucher_number,
            'part_number' => 'PART-UOM3',
            'quantity' => 5.00,
            'uom' => 'BOX',
            'conversion_factor' => 10.0000,
            'stock_qty' => 50.0000,
            'unit_price' => 100.00, // $10 base * 10 factor = $100 per BOX
            'net_price' => 100.00,
            'amount' => 500.00,
        ]);
    }

    public function test_direct_purchase_order_in_alternate_uom()
    {
        $part = Part::factory()->create(['part_number' => 'PART-UOM4', 'unit' => 'PCS']);
        $vendor = Vendor::factory()->create();

        $response = $this->post(route('purchase-orders.store'), [
            'voucher_number' => 'PO-UOM-04',
            'voucher_date' => '2026-06-22',
            'vendor_code' => $vendor->vendor_code,
            'items' => [
                [
                    'part_number' => 'PART-UOM4',
                    'description' => 'Test direct PO',
                    'quantity' => 10,
                    'uom' => 'BOX',
                    'conversion_factor' => 10.0000,
                    'unit_price' => 100.00,
                    'discount_percent' => 10.00, // 10% discount
                ]
            ]
        ]);

        $response->assertRedirect(route('purchase-orders.index'));

        // Net price = 100 * 0.9 = 90. Amount = 10 * 90 = 900
        $this->assertDatabaseHas('purchase_order_details', [
            'voucher_number' => 'PO-UOM-04',
            'part_number' => 'PART-UOM4',
            'quantity' => 10.00,
            'uom' => 'BOX',
            'conversion_factor' => 10.0000,
            'stock_qty' => 100.0000, // 10 * 10
            'unit_price' => 100.00,
            'discount_percent' => 10.00,
            'net_price' => 90.00,
            'amount' => 900.00,
        ]);
    }

    public function test_goods_receipt_posting_stores_base_uom_costs_and_stock_adjustments()
    {
        $part = Part::factory()->create([
            'part_number' => 'PART-UOM5',
            'unit' => 'PCS',
            'stock_qty' => 10.00,
            'avg_cost' => 8.00,
        ]);

        $po = PurchaseOrderHeader::create([
            'voucher_number' => 'PO-UOM-05',
            'voucher_date' => '2026-06-22',
            'vendor_code' => 'VND1',
            'total_amount' => 200.00,
            'workflow_status' => 'confirmed',
        ]);

        $poDetail = PurchaseOrderDetail::create([
            'voucher_number' => 'PO-UOM-05',
            'part_number' => 'PART-UOM5',
            'quantity' => 2,
            'uom' => 'BOX',
            'conversion_factor' => 10.0000,
            'stock_qty' => 20.0000,
            'unit_price' => 100.00, // $100 per BOX
            'net_price' => 100.00,
            'amount' => 200.00,
        ]);

        // Post Goods Receipt for 2 BOX
        $grData = [
            'gr_date' => '2026-06-22',
            'po_number' => 'PO-UOM-05',
            'items' => [
                [
                    'part_number' => 'PART-UOM5',
                    'quantity_ordered' => 2,
                    'quantity_received' => 2,
                    'unit_cost' => 100.00,
                    'uom' => 'BOX',
                    'conversion_factor' => 10.0000,
                ]
            ]
        ];

        $response = $this->post(route('goods-receipts.store'), $grData);
        $gr = GoodsReceipt::firstOrFail();
        $response->assertRedirect(route('goods-receipts.show', $gr->id));

        // Post the Goods Receipt
        $response = $this->post(route('goods-receipts.post', $gr->id));
        $response->assertRedirect(route('goods-receipts.show', $gr->id));

        $gr->refresh();
        $this->assertEquals('posted', $gr->status);

        // Verify part stock increment by 20 PCS (2 BOX * 10)
        $this->assertEquals(30.00, $part->fresh()->stock_qty); // 10 base + 20 received = 30

        // Verify PO detail received qty increments
        $poDetail->refresh();
        $this->assertEquals(2.00, $poDetail->quantity_received);
        $this->assertEquals(20.00, $poDetail->stock_qty_received);

        // Verify Transaction Detail is in base UOM
        $this->assertDatabaseHas('transaction_details', [
            'voucher_number' => $gr->gr_number,
            'part_number' => 'PART-UOM5',
            'quantity' => 20.0000, // 20 PCS (base UOM)
            'unit_price' => 10.0000, // $100 / 10 = $10 base unit price
            'net_price' => 10.0000,
            'amount' => 200.0000,
        ]);
    }

    public function test_stock_take_posting_with_uom_columns()
    {
        $part = Part::factory()->create(['part_number' => 'PART-UOM6', 'unit' => 'PCS', 'stock_qty' => 50.00]);

        $stockTake = StockTake::create([
            'part_number' => 'PART-UOM6',
            'system_qty' => 50.00,
            'physical_qty' => 60.00, // 10 surplus
            'stock_date' => '2026-06-22',
        ]);

        $response = $this->post(route('stock-takes.post', $stockTake->id));
        $response->assertRedirect(route('stock-takes.show', $stockTake->id));

        $this->assertDatabaseHas('transaction_details', [
            'part_number' => 'PART-UOM6',
            'transaction_type2' => '20', // ADJ+
            'quantity' => 10.00,
            'uom' => 'PCS',
            'conversion_factor' => 1.0000,
            'stock_qty' => 10.00,
        ]);
    }

    public function test_period_cost_calculation_updates_parts_average_cost()
    {
        // Setup a part and initial snapshots/closing
        $part = Part::factory()->create([
            'part_number' => 'PART-UOM7',
            'unit' => 'PCS',
            'stock_qty' => 0,
            'avg_cost' => 0,
        ]);

        // Insert average cost snapshot for 202605
        DB::table('average_cost_snapshots')->insert([
            'period' => '202605',
            'part_number' => 'PART-UOM7',
            'quantity' => 10,
            'unit_cost' => 5.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('fifo_period_snapshots')->insert([
            'period' => '202605',
            'part_number' => 'PART-UOM7',
            'layer_sequence' => 1,
            'quantity' => 10,
            'unit_cost' => 5.00,
            'total_cost' => 50.00,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Transaction detail in base UOM
        TransactionDetail::create([
            'transaction_type1' => 'I',
            'transaction_type2' => '00',
            'voucher_number' => 'VCH-1',
            'voucher_date' => '2026-06-10',
            'part_number' => 'PART-UOM7',
            'quantity' => 10.00, // 10 PCS
            'uom' => 'PCS',
            'conversion_factor' => 1.0000,
            'stock_qty' => 10.00,
            'unit_price' => 15.00, // $15 base cost
            'net_price' => 15.00,
            'amount' => 150.00,
            'status' => 'P',
        ]);

        // Seed period closings table
        DB::table('period_closings')->insert([
            'period' => '202606',
            'status' => 'open',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Run the cost calculation
        $errors = app(CostCalculationService::class)->calculate('202606');
        $this->assertEmpty($errors);

        // Weighted Average Cost should be: (10 * $5 + 10 * $15) / 20 = $200 / 20 = $10
        $part->refresh();
        $this->assertEquals(10.00, $part->avg_cost);

        $this->assertDatabaseHas('average_costs', [
            'part_number' => 'PART-UOM7',
            'unit_cost' => 10.00,
        ]);
    }
}
