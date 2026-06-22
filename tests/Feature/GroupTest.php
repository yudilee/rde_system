<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Group;

class GroupTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('groups.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        Group::create(['group_name' => 'Group Alpha', 'part_number' => 'PRT-001', 'notes' => 'Note 1']);
        Group::create(['group_name' => 'Group Beta', 'part_number' => 'PRT-002', 'notes' => 'Note 2']);
        Group::create(['group_name' => 'Group Gamma', 'part_number' => 'PRT-003', 'notes' => 'Note 3']);

        $this->actingAs($user);
        $response = $this->get(route('groups.index'));

        $response->assertStatus(200);
        $response->assertSee('Group Alpha');
        $response->assertSee('Group Beta');
        $response->assertSee('Group Gamma');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('groups.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'group_name' => 'Test Group',
            'part_number' => 'PRT-TEST',
            'notes' => 'Test notes',
        ];

        $response = $this->post(route('groups.store'), $data);
        $response->assertRedirect(route('groups.index'));
        $this->assertDatabaseHas('groups', ['group_name' => 'Test Group']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('groups.store'), [
            'group_name' => str_repeat('A', 50),
        ]);

        $response->assertSessionHasErrors('group_name');
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $group = Group::create(['group_name' => 'Show Group', 'part_number' => 'PRT-SHOW', 'notes' => 'Show notes']);

        $response = $this->get(route('groups.show', $group));
        $response->assertStatus(200);
        $response->assertSee('Show Group');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $group = Group::create(['group_name' => 'Edit Group', 'part_number' => 'PRT-EDIT', 'notes' => 'Edit notes']);

        $response = $this->get(route('groups.edit', $group));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $group = Group::create(['group_name' => 'Old Group', 'part_number' => 'PRT-UPD', 'notes' => 'Old notes']);

        $response = $this->put(route('groups.update', $group), [
            'group_name' => 'Updated Group',
            'part_number' => 'PRT-UPD',
        ]);

        $response->assertRedirect(route('groups.index'));
        $this->assertDatabaseHas('groups', [
            'id' => $group->id,
            'group_name' => 'Updated Group',
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $group = Group::create(['group_name' => 'Delete Group', 'part_number' => 'PRT-DEL', 'notes' => 'Delete notes']);

        $response = $this->delete(route('groups.destroy', $group));
        $response->assertRedirect(route('groups.index'));
        $this->assertSoftDeleted($group);
    }
}
