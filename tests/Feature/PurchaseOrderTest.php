<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\Vendor;
use App\Models\PurchaseOrderHeader;

class PurchaseOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('purchase-orders.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_purchase_orders()
    {
        $user = User::factory()->create();
        $vendor = Vendor::factory()->create();
        $headers = PurchaseOrderHeader::factory(3)->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $this->actingAs($user);
        $response = $this->get(route('purchase-orders.index'));

        $response->assertStatus(200);
        foreach ($headers as $header) {
            $response->assertSee($header->voucher_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('purchase-orders.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_purchase_order_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $part = Part::factory()->create();

        $data = [
            'voucher_number' => 'PO0001',
            'voucher_date' => '2026-06-01',
            'vendor_code' => $vendor->vendor_code,
            'items' => [
                [
                    'part_number' => $part->part_number,
                    'quantity' => 10,
                    'unit_price' => 5000,
                ],
            ],
        ];

        $response = $this->post(route('purchase-orders.store'), $data);
        $response->assertRedirect(route('purchase-orders.index'));
        $this->assertDatabaseHas('purchase_order_headers', ['voucher_number' => 'PO0001']);
    }

    public function test_store_fails_without_items()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->post(route('purchase-orders.store'), [
            'voucher_number' => 'PO0002',
            'voucher_date' => '2026-06-01',
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_store_fails_with_empty_items_array()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->post(route('purchase-orders.store'), [
            'voucher_number' => 'PO0003',
            'voucher_date' => '2026-06-01',
            'vendor_code' => $vendor->vendor_code,
            'items' => [],
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_store_fails_with_invalid_part_number_in_items()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();

        $response = $this->post(route('purchase-orders.store'), [
            'voucher_number' => 'PO0004',
            'voucher_date' => '2026-06-01',
            'vendor_code' => $vendor->vendor_code,
            'items' => [
                [
                    'part_number' => 'NONEXIST',
                    'quantity' => 1,
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.part_number');
    }

    public function test_store_fails_without_item_quantity()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $part = Part::factory()->create();

        $response = $this->post(route('purchase-orders.store'), [
            'voucher_number' => 'PO0005',
            'voucher_date' => '2026-06-01',
            'vendor_code' => $vendor->vendor_code,
            'items' => [
                [
                    'part_number' => $part->part_number,
                    'unit_price' => 100,
                ],
            ],
        ]);

        $response->assertSessionHasErrors('items.0.quantity');
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response = $this->get(route('purchase-orders.show', $header));
        $response->assertStatus(200);
        $response->assertSee($header->voucher_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response = $this->get(route('purchase-orders.edit', $header));
        $response->assertStatus(200);
    }

    public function test_update_modifies_purchase_order()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $part = Part::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
            'notes' => 'Old notes',
        ]);

        $response = $this->put(route('purchase-orders.update', $header), [
            'voucher_date' => '2026-06-15',
            'vendor_code' => $vendor->vendor_code,
            'notes' => 'Updated notes',
            'items' => [
                [
                    'part_number' => $part->part_number,
                    'quantity' => 5,
                    'unit_price' => 7500,
                ],
            ],
        ]);

        $response->assertRedirect(route('purchase-orders.show', $header->id));
        $this->assertDatabaseHas('purchase_order_headers', [
            'id' => $header->id,
            'notes' => 'Updated notes',
        ]);
    }

    public function test_update_fails_without_items()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response = $this->put(route('purchase-orders.update', $header), [
            'voucher_date' => '2026-06-15',
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response->assertSessionHasErrors('items');
    }

    public function test_destroy_deletes_purchase_order()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response = $this->delete(route('purchase-orders.destroy', $header));
        $response->assertRedirect(route('purchase-orders.index'));
        $this->assertSoftDeleted($header);
    }

    public function test_print_po_route_returns_200()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $vendor = Vendor::factory()->create();
        $header = PurchaseOrderHeader::factory()->create([
            'vendor_code' => $vendor->vendor_code,
        ]);

        $response = $this->get(route('purchase-orders.print-po', $header));
        $response->assertStatus(200);
    }
}
