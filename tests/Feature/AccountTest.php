<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Account;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('accounts.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        Account::create(['account_code' => 'ACC-IDX1', 'description' => 'Index Test 1', 'transaction_code' => 'TRX1']);
        Account::create(['account_code' => 'ACC-IDX2', 'description' => 'Index Test 2', 'transaction_code' => 'TRX2']);
        Account::create(['account_code' => 'ACC-IDX3', 'description' => 'Index Test 3', 'transaction_code' => 'TRX3']);

        $this->actingAs($user);
        $response = $this->get(route('accounts.index'));

        $response->assertStatus(200);
        $response->assertSee('ACC-IDX1');
        $response->assertSee('ACC-IDX2');
        $response->assertSee('ACC-IDX3');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('accounts.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'account_code' => 'ACC-TEST',
            'description' => 'Test Account',
            'transaction_code' => 'TRX001',
        ];

        $response = $this->post(route('accounts.store'), $data);
        $response->assertRedirect(route('accounts.index'));
        $this->assertDatabaseHas('accounts', ['account_code' => 'ACC-TEST']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('accounts.store'), [
            'account_code' => str_repeat('A', 20),
        ]);

        $response->assertSessionHasErrors('account_code');
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $account = Account::create(['account_code' => 'ACC-SHOW', 'description' => 'Show Test', 'transaction_code' => 'TRX-SHOW']);

        $response = $this->get(route('accounts.show', $account));
        $response->assertStatus(200);
        $response->assertSee('ACC-SHOW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $account = Account::create(['account_code' => 'ACC-EDIT', 'description' => 'Edit Test', 'transaction_code' => 'TRX-EDIT']);

        $response = $this->get(route('accounts.edit', $account));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $account = Account::create(['account_code' => 'ACC-UPD', 'description' => 'Old Description', 'transaction_code' => 'TRX-UPD']);

        $response = $this->put(route('accounts.update', $account), [
            'account_code' => 'ACC-UPD',
            'description' => 'New Description',
        ]);

        $response->assertRedirect(route('accounts.index'));
        $this->assertDatabaseHas('accounts', [
            'id' => $account->id,
            'description' => 'New Description',
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $account = Account::create(['account_code' => 'ACC-DEL', 'description' => 'Delete Test', 'transaction_code' => 'TRX-DEL']);

        $response = $this->delete(route('accounts.destroy', $account));
        $response->assertRedirect(route('accounts.index'));
        $this->assertSoftDeleted($account);
    }
}
