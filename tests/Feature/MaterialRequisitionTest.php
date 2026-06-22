<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\MaterialRequisition;

class MaterialRequisitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('material-requisitions.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        MaterialRequisition::create(['requisition_number' => 'REQ-001', 'part_number' => 'PRT-MR1', 'quantity' => 10]);
        MaterialRequisition::create(['requisition_number' => 'REQ-002', 'part_number' => 'PRT-MR2', 'quantity' => 20]);
        MaterialRequisition::create(['requisition_number' => 'REQ-003', 'part_number' => 'PRT-MR3', 'quantity' => 30]);

        $this->actingAs($user);
        $response = $this->get(route('material-requisitions.index'));

        $response->assertStatus(200);
        $response->assertSee('REQ-001');
        $response->assertSee('REQ-002');
        $response->assertSee('REQ-003');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('material-requisitions.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'requisition_number' => 'REQ-TEST',
            'part_number' => 'PRT-TEST',
            'quantity' => 50,
        ];

        $response = $this->post(route('material-requisitions.store'), $data);
        $response->assertRedirect(route('material-requisitions.index'));
        $this->assertDatabaseHas('material_requisitions', ['requisition_number' => 'REQ-TEST']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('material-requisitions.store'), []);

        $response->assertSessionHasErrors(['requisition_number', 'part_number', 'quantity']);
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialRequisition = MaterialRequisition::create(['requisition_number' => 'REQ-SHOW', 'part_number' => 'PRT-SHOW', 'quantity' => 15]);

        $response = $this->get(route('material-requisitions.show', $materialRequisition));
        $response->assertStatus(200);
        $response->assertSee('REQ-SHOW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialRequisition = MaterialRequisition::create(['requisition_number' => 'REQ-EDIT', 'part_number' => 'PRT-EDIT', 'quantity' => 25]);

        $response = $this->get(route('material-requisitions.edit', $materialRequisition));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialRequisition = MaterialRequisition::create(['requisition_number' => 'REQ-UPD', 'part_number' => 'PRT-UPD', 'quantity' => 5]);

        $response = $this->put(route('material-requisitions.update', $materialRequisition), [
            'requisition_number' => 'REQ-UPD',
            'part_number' => 'PRT-UPD',
            'quantity' => 100,
        ]);

        $response->assertRedirect(route('material-requisitions.index'));
        $this->assertDatabaseHas('material_requisitions', [
            'id' => $materialRequisition->id,
            'quantity' => 100,
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $materialRequisition = MaterialRequisition::create(['requisition_number' => 'REQ-DEL', 'part_number' => 'PRT-DEL', 'quantity' => 1]);

        $response = $this->delete(route('material-requisitions.destroy', $materialRequisition));
        $response->assertRedirect(route('material-requisitions.index'));
        $this->assertDatabaseMissing('material_requisitions', ['id' => $materialRequisition->id]);
    }
}
