<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\MaterialList;

class MaterialListTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('material-lists.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        MaterialList::create(['job_number' => 'JOB-ML1', 'part_number' => 'PRT-ML1', 'quantity' => 5]);
        MaterialList::create(['job_number' => 'JOB-ML2', 'part_number' => 'PRT-ML2', 'quantity' => 10]);
        MaterialList::create(['job_number' => 'JOB-ML3', 'part_number' => 'PRT-ML3', 'quantity' => 15]);

        $this->actingAs($user);
        $response = $this->get(route('material-lists.index'));

        $response->assertStatus(200);
        $response->assertSee('JOB-ML1');
        $response->assertSee('JOB-ML2');
        $response->assertSee('JOB-ML3');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('material-lists.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'job_number' => 'JOB-TEST',
            'part_number' => 'PRT-TEST',
            'quantity' => 20,
        ];

        $response = $this->post(route('material-lists.store'), $data);
        $response->assertRedirect(route('material-lists.index'));
        $this->assertDatabaseHas('material_lists', ['job_number' => 'JOB-TEST']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('material-lists.store'), []);

        $response->assertSessionHasErrors(['job_number', 'part_number', 'quantity']);
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialList = MaterialList::create(['job_number' => 'JOB-SHOW', 'part_number' => 'PRT-SHOW', 'quantity' => 25]);

        $response = $this->get(route('material-lists.show', $materialList));
        $response->assertStatus(200);
        $response->assertSee('JOB-SHOW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialList = MaterialList::create(['job_number' => 'JOB-EDIT', 'part_number' => 'PRT-EDIT', 'quantity' => 30]);

        $response = $this->get(route('material-lists.edit', $materialList));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $materialList = MaterialList::create(['job_number' => 'JOB-UPD', 'part_number' => 'PRT-UPD', 'quantity' => 5]);

        $response = $this->put(route('material-lists.update', $materialList), [
            'job_number' => 'JOB-UPD',
            'part_number' => 'PRT-UPD',
            'quantity' => 99,
        ]);

        $response->assertRedirect(route('material-lists.index'));
        $this->assertDatabaseHas('material_lists', [
            'id' => $materialList->id,
            'quantity' => 99,
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $materialList = MaterialList::create(['job_number' => 'JOB-DEL', 'part_number' => 'PRT-DEL', 'quantity' => 1]);

        $response = $this->delete(route('material-lists.destroy', $materialList));
        $response->assertRedirect(route('material-lists.index'));
        $this->assertDatabaseMissing('material_lists', ['id' => $materialList->id]);
    }
}
