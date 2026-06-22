<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vendor;

class VendorTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('vendors.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_vendors()
    {
        $user = User::factory()->create();
        $vendors = Vendor::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('vendors.index'));

        $response->assertStatus(200);
        foreach ($vendors as $vendor) {
            $response->assertSee($vendor->vendor_code);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('vendors.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_vendor_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'vendor_code' => 'VEND001',
            'name' => 'Test Supplier',
            'city' => 'Jakarta',
        ];

        $response = $this->post(route('vendors.store'), $data);
        $response->assertRedirect(route('vendors.index'));
        $this->assertDatabaseHas('vendors', ['vendor_code' => 'VEND001']);
    }

    public function test_store_fails_with_duplicate_vendor_code()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Vendor::factory()->create(['vendor_code' => 'DUP001']);

        $response = $this->post(route('vendors.store'), [
            'vendor_code' => 'DUP001',
        ]);

        $response->assertSessionHasErrors('vendor_code');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('vendors.store'), []);
        $response->assertSessionHasErrors('vendor_code');
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->get(route('vendors.show', $vendor));
        $response->assertStatus(200);
        $response->assertSee($vendor->vendor_code);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->get(route('vendors.edit', $vendor));
        $response->assertStatus(200);
    }

    public function test_update_modifies_vendor_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create(['name' => 'Old Supplier']);

        $response = $this->put(route('vendors.update', $vendor), [
            'vendor_code' => $vendor->vendor_code,
            'name' => 'New Supplier',
        ]);

        $response->assertRedirect(route('vendors.index'));
        $this->assertDatabaseHas('vendors', [
            'id' => $vendor->id,
            'name' => 'New Supplier',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->put(route('vendors.update', $vendor), [
            'vendor_code' => '',
        ]);

        $response->assertSessionHasErrors('vendor_code');
    }

    public function test_destroy_deletes_vendor()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->delete(route('vendors.destroy', $vendor));
        $response->assertRedirect(route('vendors.index'));
        $this->assertSoftDeleted($vendor);
    }
}
