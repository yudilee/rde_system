<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Part;
use App\Models\StockTake;

class StockTakeTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('stock-takes.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_stock_takes()
    {
        $user = User::factory()->create();
        $part = Part::factory()->create();
        $stockTakes = StockTake::factory(3)->create([
            'part_number' => $part->part_number,
        ]);

        $this->actingAs($user);
        $response = $this->get(route('stock-takes.index'));

        $response->assertStatus(200);
        foreach ($stockTakes as $st) {
            $response->assertSee($st->part_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('stock-takes.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_stock_take_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();

        $data = [
            'part_number' => $part->part_number,
            'system_qty' => 100,
            'physical_qty' => 98,
            'stock_date' => '2026-06-01',
        ];

        $response = $this->post(route('stock-takes.store'), $data);
        $response->assertRedirect(route('stock-takes.index'));
        $this->assertDatabaseHas('stock_takes', [
            'part_number' => $part->part_number,
            'system_qty' => 100,
            'physical_qty' => 98,
        ]);
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('stock-takes.store'), []);
        $response->assertSessionHasErrors(['part_number', 'system_qty', 'physical_qty', 'stock_date']);
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $stockTake = StockTake::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('stock-takes.show', $stockTake));
        $response->assertStatus(200);
        $response->assertSee($stockTake->part_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $stockTake = StockTake::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->get(route('stock-takes.edit', $stockTake));
        $response->assertStatus(200);
    }

    public function test_update_modifies_stock_take()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $stockTake = StockTake::factory()->create([
            'part_number' => $part->part_number,
            'physical_qty' => 50,
        ]);

        $response = $this->put(route('stock-takes.update', $stockTake), [
            'part_number' => $part->part_number,
            'system_qty' => 100,
            'physical_qty' => 48,
            'stock_date' => '2026-06-15',
        ]);

        $response->assertRedirect(route('stock-takes.index'));
        $this->assertDatabaseHas('stock_takes', [
            'id' => $stockTake->id,
            'physical_qty' => 48,
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $part = Part::factory()->create();
        $stockTake = StockTake::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->put(route('stock-takes.update', $stockTake), [
            'part_number' => '',
            'system_qty' => '',
            'physical_qty' => '',
            'stock_date' => '',
        ]);

        $response->assertSessionHasErrors(['part_number', 'system_qty', 'physical_qty', 'stock_date']);
    }

    public function test_destroy_deletes_stock_take()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $part = Part::factory()->create();
        $stockTake = StockTake::factory()->create([
            'part_number' => $part->part_number,
        ]);

        $response = $this->delete(route('stock-takes.destroy', $stockTake));
        $response->assertRedirect(route('stock-takes.index'));
        $this->assertSoftDeleted($stockTake);
    }
}
