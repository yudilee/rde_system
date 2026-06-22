<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\GiroIn;

class GiroInTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('giro-in.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        GiroIn::create(['bank_note' => 'BN/001', 'giro_number' => 'GIR-001', 'amount' => 100000]);
        GiroIn::create(['bank_note' => 'BN/002', 'giro_number' => 'GIR-002', 'amount' => 200000]);
        GiroIn::create(['bank_note' => 'BN/003', 'giro_number' => 'GIR-003', 'amount' => 300000]);

        $this->actingAs($user);
        $response = $this->get(route('giro-in.index'));

        $response->assertStatus(200);
        $response->assertSee('BN/001');
        $response->assertSee('BN/002');
        $response->assertSee('BN/003');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('giro-in.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'bank_note' => 'BN/TEST',
            'giro_number' => 'GIR-TEST',
            'amount' => 500000,
        ];

        $response = $this->post(route('giro-in.store'), $data);
        $response->assertRedirect(route('giro-in.index'));
        $this->assertDatabaseHas('giro_in', ['bank_note' => 'BN/TEST']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('giro-in.store'), [
            'amount' => 'not-a-number',
        ]);

        $response->assertSessionHasErrors('amount');
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $giroIn = GiroIn::create(['bank_note' => 'BN/SHOW', 'giro_number' => 'GIR-SHOW', 'amount' => 750000]);

        $response = $this->get(route('giro-in.show', $giroIn));
        $response->assertStatus(200);
        $response->assertSee('BN/SHOW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $giroIn = GiroIn::create(['bank_note' => 'BN/EDIT', 'giro_number' => 'GIR-EDIT', 'amount' => 250000]);

        $response = $this->get(route('giro-in.edit', $giroIn));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $giroIn = GiroIn::create(['bank_note' => 'BN/UPD', 'giro_number' => 'GIR-UPD', 'amount' => 100000]);

        $response = $this->put(route('giro-in.update', $giroIn), [
            'bank_note' => 'BN/UPD',
            'giro_number' => 'GIR-UPD',
            'amount' => 999999,
        ]);

        $response->assertRedirect(route('giro-in.index'));
        $this->assertDatabaseHas('giro_in', [
            'id' => $giroIn->id,
            'amount' => 999999,
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $giroIn = GiroIn::create(['bank_note' => 'BN/DEL', 'giro_number' => 'GIR-DEL', 'amount' => 50000]);

        $response = $this->delete(route('giro-in.destroy', $giroIn));
        $response->assertRedirect(route('giro-in.index'));
        $this->assertSoftDeleted($giroIn);
    }
}
