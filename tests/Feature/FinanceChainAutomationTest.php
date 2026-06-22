<?php

namespace Tests\Feature;

use App\Models\Account;
use App\Models\AccountMapping;
use App\Models\AccountsPayable;
use App\Models\AccountsReceivable;
use App\Models\Constant;
use App\Models\Contract;
use App\Models\ContractJob;
use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\DocumentLink;
use App\Models\JobDelivery;
use App\Models\JobDescription;
use App\Models\JobOrder;
use App\Models\Ledger;
use App\Models\Part;
use App\Models\TaxOut;
use App\Models\TransactionDetail;
use App\Models\User;
use App\Models\Vendor;
use App\Models\VendorPayment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class FinanceChainAutomationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Part $part;
    protected Vendor $vendor;
    protected Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => 'admin']);

        // Create initial config/constants
        Constant::create([
            'type' => 'SYS',
            'code' => 'CLOSED_PERIOD',
            'char_value' => '000000',
            'description' => 'Last closed period',
        ]);

        // Create standard mappings
        AccountMapping::create(['transaction_type' => 'CASH', 'account_code' => '11100', 'description' => 'Cash']);
        AccountMapping::create(['transaction_type' => 'AR', 'account_code' => '11200', 'description' => 'AR']);
        AccountMapping::create(['transaction_type' => '13', 'account_code' => '11300', 'description' => 'Inventory']);
        AccountMapping::create(['transaction_type' => 'FA', 'account_code' => '12100', 'description' => 'Fixed Assets']);
        AccountMapping::create(['transaction_type' => 'AD', 'account_code' => '12199', 'description' => 'Accumulated Depr.']);
        AccountMapping::create(['transaction_type' => 'AP', 'account_code' => '21100', 'description' => 'AP']);
        AccountMapping::create(['transaction_type' => 'TAX', 'account_code' => '21200', 'description' => 'Tax Out']);
        AccountMapping::create(['transaction_type' => 'TAX_IN', 'account_code' => '11400', 'description' => 'Tax In']);
        AccountMapping::create(['transaction_type' => 'RE', 'account_code' => '31100', 'description' => 'Retained Earnings']);

        AccountMapping::create(['transaction_type' => '00', 'account_code' => '21000', 'description' => 'AP Clearing']);
        AccountMapping::create(['transaction_type' => '17', 'account_code' => '51200', 'description' => 'WIP Materials']);
        AccountMapping::create(['transaction_type' => '20', 'account_code' => '61100', 'description' => 'Adjustment Gain']);
        AccountMapping::create(['transaction_type' => '21', 'account_code' => '61200', 'description' => 'Adjustment Loss']);
        AccountMapping::create(['transaction_type' => '11', 'account_code' => '41100', 'description' => 'Sales Revenue']);

        $this->part = Part::create([
            'part_number' => 'PART001',
            'description' => 'Test Part',
            'stock_qty' => 10,
            'avg_cost' => 5000,
            'last_cost' => 5000,
            'account_code' => '11300',
        ]);

        $this->vendor = Vendor::create([
            'vendor_code' => 'VEND01',
            'name' => 'Vendor One',
        ]);

        $this->customer = Customer::create([
            'customer_code' => 'CUST01',
            'name1' => 'Customer One',
        ]);
    }

    /** @test */
    public function it_auto_posts_ledger_entries_on_inventory_transaction_store_update_delete()
    {
        $this->actingAs($this->admin);

        // 1. Create Inbound Transaction (Type 00 RECV)
        $response = $this->post(route('transactions.store'), [
            'transaction_type2' => '00',
            'voucher_number'    => 'TRX-001',
            'voucher_date'      => '2026-06-20',
            'part_number'       => 'PART001',
            'quantity'          => 5,
            'unit_price'        => 6000,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'TRX-001',
            'account_code' => '11300', // Inventory Account
            'amount'       => 30000.00, // Debit
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'TRX-001',
            'account_code' => '21000', // Clearing Account
            'amount'       => -30000.00, // Credit
        ]);

        // 2. Update Transaction (change qty to 8, amount = 48000)
        $detail = TransactionDetail::where('voucher_number', 'TRX-001')->first();
        $response = $this->put(route('transactions.update', $detail->id), [
            'transaction_type2' => '00',
            'voucher_number'    => 'TRX-001',
            'voucher_date'      => '2026-06-20',
            'part_number'       => 'PART001',
            'quantity'          => 8,
            'unit_price'        => 6000,
        ]);

        $response->assertRedirect();
        // Old entries should be deleted and new ones inserted
        $this->assertEquals(2, Ledger::where('reference', 'TRX-001')->count());
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'TRX-001',
            'account_code' => '11300',
            'amount'       => 48000.00,
        ]);

        // 3. Delete Transaction
        $response = $this->delete(route('transactions.destroy', $detail->id));
        $response->assertRedirect();
        $this->assertEquals(0, Ledger::where('reference', 'TRX-001')->count());
    }

    /** @test */
    public function it_auto_posts_ledger_entries_on_invoices_and_payments()
    {
        $this->actingAs($this->admin);

        // Test Accounts Payable (AP Invoice) auto-posting via Model event
        $ap = AccountsPayable::create([
            'vendor_code'    => 'VEND01',
            'voucher_number' => 'AP0001',
            'voucher_date'   => '2026-06-20',
            'tax_amount'     => 1100,
            'total_amount'   => 11100,
            'paid_amount'    => 0,
            'status'         => 'OP',
        ]);

        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AP0001',
            'account_code' => '21000', // clearing
            'amount'       => 10000.00, // net
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AP0001',
            'account_code' => '11400', // tax in
            'amount'       => 1100.00, // tax
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AP0001',
            'account_code' => '21100', // AP liability
            'amount'       => -11100.00, // total credit
        ]);

        // Test Accounts Receivable (AR Invoice) auto-posting via Model event
        $ar = AccountsReceivable::create([
            'customer_code'  => 'CUST01',
            'voucher_number' => 'AR0001',
            'voucher_type'   => 'S',
            'voucher_date'   => '2026-06-20',
            'tax_amount'     => 2200,
            'total_amount'   => 22200,
            'paid_amount'    => 0,
            'paid_amount2'   => 0,
            'status'         => 'OP',
        ]);

        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AR0001',
            'account_code' => '11200', // AR asset
            'amount'       => 22200.00, // total debit
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AR0001',
            'account_code' => '21200', // tax out
            'amount'       => -2200.00, // tax credit
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'AR0001',
            'account_code' => '41100', // revenue credit
            'amount'       => -20000.00, // net credit
        ]);

        // Test Vendor Payment (AP payment) auto-posting
        $vp = VendorPayment::create([
            'voucher_number' => 'AP0001',
            'payment_code'   => 'VP0001',
            'payment_date'   => '2026-06-21',
            'vendor_code'    => 'VEND01',
            'amount'         => 11100,
        ]);

        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'VP0001',
            'account_code' => '21100', // AP debit (liability decrease)
            'amount'       => 11100.00,
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'VP0001',
            'account_code' => '11100', // Cash credit (asset decrease)
            'amount'       => -11100.00,
        ]);

        // Test Customer Payment (AR payment) auto-posting
        $cp = CustomerPayment::create([
            'payment_code'   => 'CP0001',
            'payment_date'   => '2026-06-21',
            'customer_code'  => 'CUST01',
            'voucher_number' => 'AR0001',
            'amount'         => 22200,
        ]);

        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'CP0001',
            'account_code' => '11100', // Cash debit (asset increase)
            'amount'       => 22200.00,
        ]);
        $this->assertDatabaseHas('ledgers', [
            'reference'    => 'CP0001',
            'account_code' => '11200', // AR credit (asset decrease)
            'amount'       => -22200.00,
        ]);
    }

    /** @test */
    public function it_generates_ar_invoice_from_job_delivery()
    {
        $this->actingAs($this->admin);

        // Setup Contract and ContractJob for price lookup
        Contract::create([
            'contract_number' => 'CON001',
            'customer_code'   => 'CUST01',
        ]);

        ContractJob::create([
            'contract_number'      => 'CON001',
            'job_description_code' => 'DESC001',
            'units'                => 1,
            'unit_price'           => 100000,
        ]);

        $delivery = JobDelivery::create([
            'delivery_code'        => 'DEL001',
            'delivery_date'        => '2026-06-20',
            'acc_date'             => '2026-06-20',
            'contract_number'      => 'CON001',
            'job_number'           => 'JOB01',
            'job_type'             => 'S',
            'job_unit'             => 1,
            'job_description_code' => 'DESC001',
        ]);

        $response = $this->post(route('job-deliveries.generate-invoice', $delivery->id));

        $response->assertRedirect();
        
        // Assert invoice is generated
        $delivery->refresh();
        $this->assertNotNull($delivery->invoice_code);
        $invoiceNumber = $delivery->invoice_code;

        // Assert AccountsReceivable created
        $this->assertDatabaseHas('accounts_receivable', [
            'voucher_number'    => $invoiceNumber,
            'reference_voucher' => 'DEL001',
            'total_amount'      => 111000.00, // 100000 + 11000 (11%)
            'tax_amount'        => 11000.00,
        ]);

        // Assert TaxOut created
        $this->assertDatabaseHas('tax_out', [
            'voucher_number' => $invoiceNumber,
            'tax_amount'     => 11000.00,
        ]);

        // Assert DocumentLink created
        $this->assertDatabaseHas('document_links', [
            'from_type' => JobDelivery::class,
            'from_id'   => $delivery->id,
            'to_type'   => AccountsReceivable::class,
        ]);
    }

    /** @test */
    public function it_calculates_and_closes_periods_correctly()
    {
        $this->actingAs($this->admin);

        // Run calculation
        $response = $this->post(route('system.period-closing.run'), [
            'period' => '202606',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('period_closings', [
            'period' => '202606',
            'status' => 'calculated',
        ]);

        // Close and lock the period
        $response = $this->post(route('system.period-closing.close'), [
            'period' => '202606',
        ]);
        $response->assertRedirect();

        $this->assertDatabaseHas('period_closings', [
            'period' => '202606',
            'status' => 'closed',
        ]);

        $this->assertEquals('202606', DB::table('constants')->where('code', 'CLOSED_PERIOD')->value('char_value'));
    }
}
