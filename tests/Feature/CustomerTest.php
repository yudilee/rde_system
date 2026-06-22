<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Customer;

class CustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('customers.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_customers()
    {
        $user = User::factory()->create();
        $customers = Customer::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('customers.index'));

        $response->assertStatus(200);
        foreach ($customers as $customer) {
            $response->assertSee($customer->customer_code);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('customers.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_customer_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'customer_code' => 'CUST001',
            'name1' => 'Test Company',
            'phone' => '021-123456',
        ];

        $response = $this->post(route('customers.store'), $data);
        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', ['customer_code' => 'CUST001']);
    }

    public function test_store_fails_with_duplicate_customer_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Customer::factory()->create(['customer_code' => 'DUP001']);

        $response = $this->post(route('customers.store'), [
            'customer_code' => 'DUP001',
        ]);

        $response->assertSessionHasErrors('customer_code');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('customers.store'), []);
        $response->assertSessionHasErrors('customer_code');
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $customer = Customer::factory()->create();

        $response = $this->get(route('customers.show', $customer));
        $response->assertStatus(200);
        $response->assertSee($customer->customer_code);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $customer = Customer::factory()->create();

        $response = $this->get(route('customers.edit', $customer));
        $response->assertStatus(200);
    }

    public function test_update_modifies_customer_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $customer = Customer::factory()->create(['name1' => 'Old Name']);

        $response = $this->put(route('customers.update', $customer), [
            'customer_code' => $customer->customer_code,
            'name1' => 'New Name',
        ]);

        $response->assertRedirect(route('customers.index'));
        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'name1' => 'New Name',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $customer = Customer::factory()->create();

        $response = $this->put(route('customers.update', $customer), [
            'customer_code' => '',
        ]);

        $response->assertSessionHasErrors('customer_code');
    }

    public function test_destroy_deletes_customer()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $customer = Customer::factory()->create();

        $response = $this->delete(route('customers.destroy', $customer));
        $response->assertRedirect(route('customers.index'));
        $this->assertSoftDeleted($customer);
    }
}
