<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\ContractJob;

class ContractJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('contract-jobs.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        ContractJob::create(['contract_number' => 'CNT001', 'job_description_code' => 'JDC001', 'description' => 'Index Test 1', 'units' => 10, 'unit_price' => 10000]);
        ContractJob::create(['contract_number' => 'CNT002', 'job_description_code' => 'JDC002', 'description' => 'Index Test 2', 'units' => 20, 'unit_price' => 20000]);
        ContractJob::create(['contract_number' => 'CNT003', 'job_description_code' => 'JDC003', 'description' => 'Index Test 3', 'units' => 30, 'unit_price' => 30000]);

        $this->actingAs($user);
        $response = $this->get(route('contract-jobs.index'));

        $response->assertStatus(200);
        $response->assertSee('CNT001');
        $response->assertSee('CNT002');
        $response->assertSee('CNT003');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('contract-jobs.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'contract_number' => 'CNT-01',
            'job_description_code' => 'JDC-TST',
            'description' => 'Test Contract Job',
            'units' => 5,
            'unit_price' => 50000,
        ];

        $response = $this->post(route('contract-jobs.store'), $data);
        $response->assertRedirect(route('contract-jobs.index'));
        $this->assertDatabaseHas('contract_jobs', ['contract_number' => 'CNT-01']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('contract-jobs.store'), []);

        $response->assertSessionHasErrors(['contract_number', 'job_description_code']);
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contractJob = ContractJob::create(['contract_number' => 'CNT-03', 'job_description_code' => 'JDC-SHW', 'description' => 'Show Test', 'units' => 1, 'unit_price' => 1000]);

        $response = $this->get(route('contract-jobs.show', $contractJob));
        $response->assertStatus(200);
        $response->assertSee('CNT-03');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contractJob = ContractJob::create(['contract_number' => 'CNT-04', 'job_description_code' => 'JDC-EDT', 'description' => 'Edit Test', 'units' => 2, 'unit_price' => 2000]);

        $response = $this->get(route('contract-jobs.edit', $contractJob));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $contractJob = ContractJob::create(['contract_number' => 'CNT-05', 'job_description_code' => 'JDC-UPD', 'description' => 'Old Description', 'units' => 3, 'unit_price' => 3000]);

        $response = $this->put(route('contract-jobs.update', $contractJob), [
            'contract_number' => 'CNT-05',
            'job_description_code' => 'JDC-UPD',
            'description' => 'New Description',
        ]);

        $response->assertRedirect(route('contract-jobs.index'));
        $this->assertDatabaseHas('contract_jobs', [
            'id' => $contractJob->id,
            'description' => 'New Description',
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $contractJob = ContractJob::create(['contract_number' => 'CNT-06', 'job_description_code' => 'JDC-DEL', 'description' => 'Delete Test', 'units' => 4, 'unit_price' => 4000]);

        $response = $this->delete(route('contract-jobs.destroy', $contractJob));
        $response->assertRedirect(route('contract-jobs.index'));
        $this->assertSoftDeleted($contractJob);
    }
}
