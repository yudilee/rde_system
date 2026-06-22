<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\JobDetail;

class JobDetailTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('job-details.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_records()
    {
        $user = User::factory()->create();
        JobDetail::create(['job_number' => 'JB001', 'job_type' => 'S', 'job_unit' => 1, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 100000]);
        JobDetail::create(['job_number' => 'JB002', 'job_type' => 'R', 'job_unit' => 2, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 200000]);
        JobDetail::create(['job_number' => 'JB003', 'job_type' => 'S', 'job_unit' => 3, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 300000]);

        $this->actingAs($user);
        $response = $this->get(route('job-details.index'));

        $response->assertStatus(200);
        $response->assertSee('JB001');
        $response->assertSee('JB002');
        $response->assertSee('JB003');
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('job-details.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'job_number' => 'JB-01',
            'job_type' => 'S',
            'job_unit' => 5,
            'cost0' => 0,
            'cost1' => 0,
            'cost2' => 0,
            'cost3' => 0,
            'total_cost' => 500000,
        ];

        $response = $this->post(route('job-details.store'), $data);
        $response->assertRedirect(route('job-details.index'));
        $this->assertDatabaseHas('job_details', ['job_number' => 'JB-01']);
    }

    public function test_store_fails_with_invalid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('job-details.store'), [
            'job_unit' => 'not-numeric',
        ]);

        $response->assertSessionHasErrors('job_unit');
    }

    public function test_show_page_displays_record()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobDetail = JobDetail::create(['job_number' => 'JB-SHW', 'job_type' => 'S', 'job_unit' => 1, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 150000]);

        $response = $this->get(route('job-details.show', $jobDetail));
        $response->assertStatus(200);
        $response->assertSee('JB-SHW');
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobDetail = JobDetail::create(['job_number' => 'JB-EDT', 'job_type' => 'R', 'job_unit' => 2, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 250000]);

        $response = $this->get(route('job-details.edit', $jobDetail));
        $response->assertStatus(200);
    }

    public function test_update_modifies_record_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobDetail = JobDetail::create(['job_number' => 'JBUPD', 'job_type' => 'S', 'job_unit' => 3, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 300000]);

        $response = $this->put(route('job-details.update', $jobDetail), [
            'job_number' => 'JBUPD',
            'job_type' => 'S',
            'job_unit' => 3,
            'cost0' => 0,
            'cost1' => 0,
            'cost2' => 0,
            'cost3' => 0,
            'total_cost' => 999999,
        ]);

        $response->assertRedirect(route('job-details.index'));
        $this->assertDatabaseHas('job_details', [
            'id' => $jobDetail->id,
            'total_cost' => 999999,
        ]);
    }

    public function test_destroy_removes_record()
    {
        $user = User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $jobDetail = JobDetail::create(['job_number' => 'JB-DEL', 'job_type' => 'R', 'job_unit' => 4, 'cost0' => 0, 'cost1' => 0, 'cost2' => 0, 'cost3' => 0, 'total_cost' => 400000]);

        $response = $this->delete(route('job-details.destroy', $jobDetail));
        $response->assertRedirect(route('job-details.index'));
        $this->assertSoftDeleted($jobDetail);
    }
}
