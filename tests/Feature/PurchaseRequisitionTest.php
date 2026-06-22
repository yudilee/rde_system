<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\PurchaseRequisition;

class PurchaseRequisitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('purchase-requisitions.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_requisitions()
    {
        $user = User::factory()->create();
        $part = Part::factory()->create();
        $requisitions = PurchaseRequisition::factory(3)->create([
            'part_number' => $part->part_number,
        ]);

        $this->actingAs($user);
        $response = $this->get(route('purchase-requisitions.index'));

        $response->assertStatus(200);
        foreach ($requisitions as $req) {
            $response->assertSee($req->voucher_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('purchase-requisitions.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_requisition_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $data = [
            'voucher_number' => 'PR0001',
            'voucher_date' => '2026-06-01',
            'part_number' => $part->part_number,
            'quantity' => 10,
        ];

        $response = $this->post(route('purchase-requisitions.store'), $data);
        $response->assertRedirect(route('purchase-requisitions.index'));
        $this->assertDatabaseHas('purchase_requisitions', ['voucher_number' => 'PR0001']);
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('purchase-requisitions.store'), []);
        $response->assertSessionHasErrors(['voucher_number', 'voucher_date', 'part_number', 'quantity']);
    }

    public function test_store_fails_with_invalid_part_number()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('purchase-requisitions.store'), [
            'voucher_number' => 'PR0002',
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
        $requisition = PurchaseRequisition::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('purchase-requisitions.show', $requisition));
        $response->assertStatus(200);
        $response->assertSee($requisition->voucher_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $requisition = PurchaseRequisition::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('purchase-requisitions.edit', $requisition));
        $response->assertStatus(200);
    }

    public function test_update_modifies_requisition()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $requisition = PurchaseRequisition::factory()->create([
            'part_number' => $part->part_number,
            'quantity' => 5,
        ]);

        $response = $this->put(route('purchase-requisitions.update', $requisition), [
            'voucher_date' => '2026-06-15',
            'part_number' => $part->part_number,
            'quantity' => 20,
            'notes' => 'Updated notes',
        ]);

        $response->assertRedirect(route('purchase-requisitions.show', $requisition));
        $this->assertDatabaseHas('purchase_requisitions', [
            'id' => $requisition->id,
            'quantity' => 20,
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $requisition = PurchaseRequisition::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->put(route('purchase-requisitions.update', $requisition), [
            'voucher_date' => '',
            'part_number' => '',
            'quantity' => '',
        ]);

        $response->assertSessionHasErrors(['voucher_date', 'part_number', 'quantity']);
    }

    public function test_destroy_deletes_requisition()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $part = Part::factory()->create();
        $requisition = PurchaseRequisition::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->delete(route('purchase-requisitions.destroy', $requisition));
        $response->assertRedirect(route('purchase-requisitions.index'));
        $this->assertSoftDeleted($requisition);
    }
}
