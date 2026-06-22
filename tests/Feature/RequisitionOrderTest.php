<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\RequisitionOrder;

class RequisitionOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('requisition-orders.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        RequisitionOrder::create(['requisition_number' => 'RORD-001', 'purchase_order_number' => 'PO-001', 'part_number' => 'PRT-RO1', 'quantity_ordered' => 10]);
        RequisitionOrder::create(['requisition_number' => 'RORD-002', 'purchase_order_number' => 'PO-002', 'part_number' => 'PRT-RO2', 'quantity_ordered' => 20]);
        RequisitionOrder::create(['requisition_number' => 'RORD-003', 'purchase_order_number' => 'PO-003', 'part_number' => 'PRT-RO3', 'quantity_ordered' => 30]);

        $this->actingAs($user);
        $response = $this->get(route('requisition-orders.index'));

        $response->assertStatus(200);
        $response->assertSee('RORD-001');
        $response->assertSee('RORD-002');
        $response->assertSee('RORD-003');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('requisition-orders.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'requisition_number' => 'RORD-TEST',
            'purchase_order_number' => 'PO-TEST',
            'part_number' => 'PRT-TEST',
            'quantity_ordered' => 50,
        ];

        $response = $this->post(route('requisition-orders.store'), $data);
        $response->assertRedirect(route('requisition-orders.index'));
        $this->assertDatabaseHas('requisition_orders', ['requisition_number' => 'RORD-TEST']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('requisition-orders.store'), []);

        $response->assertSessionHasErrors(['requisition_number', 'part_number', 'quantity_ordered']);
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $requisitionOrder = RequisitionOrder::create(['requisition_number' => 'RORD-SHOW', 'purchase_order_number' => 'PO-SHOW', 'part_number' => 'PRT-SHOW', 'quantity_ordered' => 15]);

        $response = $this->get(route('requisition-orders.show', $requisitionOrder));
        $response->assertStatus(200);
        $response->assertSee('RORD-SHOW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $requisitionOrder = RequisitionOrder::create(['requisition_number' => 'RORD-EDIT', 'purchase_order_number' => 'PO-EDIT', 'part_number' => 'PRT-EDIT', 'quantity_ordered' => 25]);

        $response = $this->get(route('requisition-orders.edit', $requisitionOrder));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $requisitionOrder = RequisitionOrder::create(['requisition_number' => 'RORD-UPD', 'purchase_order_number' => 'PO-UPD', 'part_number' => 'PRT-UPD', 'quantity_ordered' => 5]);

        $response = $this->put(route('requisition-orders.update', $requisitionOrder), [
            'requisition_number' => 'RORD-UPD',
            'purchase_order_number' => 'PO-UPD',
            'part_number' => 'PRT-UPD',
            'quantity_ordered' => 100,
        ]);

        $response->assertRedirect(route('requisition-orders.index'));
        $this->assertDatabaseHas('requisition_orders', [
            'id' => $requisitionOrder->id,
            'quantity_ordered' => 100,
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $requisitionOrder = RequisitionOrder::create(['requisition_number' => 'RORD-DEL', 'purchase_order_number' => 'PO-DEL', 'part_number' => 'PRT-DEL', 'quantity_ordered' => 1]);

        $response = $this->delete(route('requisition-orders.destroy', $requisitionOrder));
        $response->assertRedirect(route('requisition-orders.index'));
        $this->assertDatabaseMissing('requisition_orders', ['id' => $requisitionOrder->id]);
    }
}
