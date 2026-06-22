<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Contract;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('contracts.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_contracts()
    {
        $user = User::factory()->create();
        $contracts = Contract::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('contracts.index'));

        $response->assertStatus(200);
        foreach ($contracts as $contract) {
            $response->assertSee($contract->contract_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('contracts.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_contract_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'contract_number' => 'CTR001',
            'contract_name' => 'Test Contract',
            'contract_date' => '2026-06-01',
            'sales_amount' => 5000000,
            'status' => '0',
        ];

        $response = $this->post(route('contracts.store'), $data);
        $response->assertRedirect(route('contracts.index'));
        $this->assertDatabaseHas('contracts', ['contract_number' => 'CTR001']);
    }

    public function test_store_fails_with_duplicate_contract_number()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Contract::factory()->create(['contract_number' => 'DUP001']);

        $response = $this->post(route('contracts.store'), [
            'contract_number' => 'DUP001',
        ]);

        $response->assertSessionHasErrors('contract_number');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('contracts.store'), []);
        $response->assertSessionHasErrors('contract_number');
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contract = Contract::factory()->create();

        $response = $this->get(route('contracts.show', $contract));
        $response->assertStatus(200);
        $response->assertSee($contract->contract_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contract = Contract::factory()->create();

        $response = $this->get(route('contracts.edit', $contract));
        $response->assertStatus(200);
    }

    public function test_update_modifies_contract_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contract = Contract::factory()->create(['contract_name' => 'Old Name']);

        $response = $this->put(route('contracts.update', $contract), [
            'contract_number' => $contract->contract_number,
            'contract_name' => 'New Name',
        ]);

        $response->assertRedirect(route('contracts.index'));
        $this->assertDatabaseHas('contracts', [
            'id' => $contract->id,
            'contract_name' => 'New Name',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contract = Contract::factory()->create();

        $response = $this->put(route('contracts.update', $contract), [
            'contract_number' => '',
        ]);

        $response->assertSessionHasErrors('contract_number');
    }

    public function test_destroy_deletes_contract()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $contract = Contract::factory()->create();

        $response = $this->delete(route('contracts.destroy', $contract));
        $response->assertRedirect(route('contracts.index'));
        $this->assertSoftDeleted($contract);
    }
}
