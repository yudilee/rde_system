<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;

class PartTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('parts.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_parts()
    {
        $user = User::factory()->create();
        $parts = Part::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('parts.index'));

        $response->assertStatus(200);
        foreach ($parts as $part) {
            $response->assertSee($part->part_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('parts.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_part_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'part_number' => 'TEST001',
            'description' => 'Test Part',
            'unit' => 'PCS',
            'stock_qty' => 10,
            'avg_cost' => 1000,
            'last_cost' => 1100,
            'sales_price' => 2500,
        ];

        $response = $this->post(route('parts.store'), $data);
        $response->assertRedirect(route('parts.index'));
        $this->assertDatabaseHas('parts', ['part_number' => 'TEST001']);
    }

    public function test_store_fails_with_duplicate_part_number()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Part::factory()->create(['part_number' => 'UNIQ001']);

        $response = $this->post(route('parts.store'), [
            'part_number' => 'UNIQ001',
            'description' => 'Duplicate',
        ]);

        $response->assertSessionHasErrors('part_number');
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('parts.store'), []);
        $response->assertSessionHasErrors(['part_number', 'description']);
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->get(route('parts.show', $part));
        $response->assertStatus(200);
        $response->assertSee($part->part_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->get(route('parts.edit', $part));
        $response->assertStatus(200);
    }

    public function test_update_modifies_part_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create(['description' => 'Old Description']);

        $response = $this->put(route('parts.update', $part), [
            'part_number' => $part->part_number,
            'description' => 'New Description',
        ]);

        $response->assertRedirect(route('parts.index'));
        $this->assertDatabaseHas('parts', [
            'id' => $part->id,
            'description' => 'New Description',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->put(route('parts.update', $part), [
            'part_number' => '',
        ]);

        $response->assertSessionHasErrors(['part_number', 'description']);
    }

    public function test_destroy_deletes_part()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->delete(route('parts.destroy', $part));
        $response->assertRedirect(route('parts.index'));
        $this->assertSoftDeleted($part);
    }

    public function test_stock_history_route_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $response = $this->get(route('parts.stock-history', $part));
        $response->assertStatus(200);
    }
}
