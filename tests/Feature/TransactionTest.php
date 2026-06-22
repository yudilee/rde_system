<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\TransactionDetail;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('transactions.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_transactions()
    {
        $user = User::factory()->create();
        $part = Part::factory()->create();
        $transactions = TransactionDetail::factory(3)->create([
            'part_number' => $part->part_number,
        ]);

        $this->actingAs($user);
        $response = $this->get(route('transactions.index'));

        $response->assertStatus(200);
        foreach ($transactions as $t) {
            $response->assertSee($t->voucher_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('transactions.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_transaction_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create(['stock_qty' => 0]);

        $data = [
            'transaction_type2' => '00',
            'voucher_number' => 'TRX001',
            'voucher_date' => '2026-06-01',
            'part_number' => $part->part_number,
            'quantity' => 10,
            'unit_price' => 5000,
        ];

        $response = $this->post(route('transactions.store'), $data);
        $response->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transaction_details', ['voucher_number' => 'TRX001']);
    }

    public function test_store_fails_with_invalid_transaction_type2()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->post(route('transactions.store'), [
            'transaction_type2' => '99',
            'voucher_number' => 'TRX002',
            'voucher_date' => '2026-06-01',
            'part_number' => $part->part_number,
            'quantity' => 5,
        ]);

        $response->assertSessionHasErrors('transaction_type2');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('transactions.store'), []);
        $response->assertSessionHasErrors([
            'transaction_type2', 'voucher_number', 'voucher_date',
            'part_number', 'quantity',
        ]);
    }

    public function test_store_fails_with_nonexistent_part_number()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('transactions.store'), [
            'transaction_type2' => '00',
            'voucher_number' => 'TRX003',
            'voucher_date' => '2026-06-01',
            'part_number' => 'NONEXIST',
            'quantity' => 5,
        ]);

        $response->assertSessionHasErrors('part_number');
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('transactions.show', $transaction));
        $response->assertStatus(200);
        $response->assertSee($transaction->voucher_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('transactions.edit', $transaction));
        $response->assertStatus(200);
    }

    public function test_update_modifies_transaction()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create(['stock_qty' => 0]);
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
            'transaction_type2' => '00',
            'transaction_type1' => 'I',
            'quantity' => 5,
        ]);

        $response = $this->put(route('transactions.update', $transaction), [
            'transaction_type2' => '00',
            'voucher_number' => $transaction->voucher_number,
            'voucher_date' => '2026-06-15',
            'part_number' => $part->part_number,
            'quantity' => 15,
            'unit_price' => 7500,
        ]);

        $response->assertRedirect(route('transactions.show', $transaction->id));
        $this->assertDatabaseHas('transaction_details', [
            'id' => $transaction->id,
            'quantity' => 15,
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->put(route('transactions.update', $transaction), [
            'transaction_type2' => '',
            'voucher_number' => '',
            'voucher_date' => '',
            'part_number' => '',
            'quantity' => '',
        ]);

        $response->assertSessionHasErrors([
            'transaction_type2', 'voucher_number', 'voucher_date',
            'part_number', 'quantity',
        ]);
    }

    public function test_destroy_deletes_transaction()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $part = Part::factory()->create(['stock_qty' => 10]);
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
            'transaction_type2' => '00',
            'transaction_type1' => 'I',
            'quantity' => 5,
        ]);

        $response = $this->delete(route('transactions.destroy', $transaction));
        $response->assertRedirect(route('transactions.index'));
        $this->assertSoftDeleted($transaction);
    }

    public function test_print_invoice_route_returns_200()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
            'transaction_type2' => '11',
            'voucher_number' => 'INV001',
        ]);

        $response = $this->get(route('transactions.print-invoice', [
            'voucher_number' => 'INV001',
            'type' => '11',
        ]));
        $response->assertStatus(200);
    }

    public function test_print_do_route_returns_200()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $transaction = TransactionDetail::factory()->create([
            'part_number' => $part->part_number,
            'transaction_type2' => '10',
            'voucher_number' => 'DO001',
        ]);

        $response = $this->get(route('transactions.print-do', [
            'voucher_number' => 'DO001',
            'type' => '10',
        ]));
        $response->assertStatus(200);
    }
}
