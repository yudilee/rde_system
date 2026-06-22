<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\JobOrder;

class JobOrderTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('job-orders.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_index_page_lists_job_orders()
    {
        $user = User::factory()->create();
        $jobOrders = JobOrder::factory(3)->create();

        $this->actingAs($user);
        $response = $this->get(route('job-orders.index'));

        $response->assertStatus(200);
        foreach ($jobOrders as $job) {
            $response->assertSee($job->job_number);
        }
    }

    public function test_create_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('job-orders.create'));
        $response->assertStatus(200);
    }

    public function test_store_creates_job_order_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $data = [
            'job_number' => 'JO001',
            'job_type' => '1',
            'job_date' => '2026-06-01',
            'units' => 2,
            'status' => '0',
        ];

        $response = $this->post(route('job-orders.store'), $data);
        $response->assertRedirect(route('job-orders.index'));
        $this->assertDatabaseHas('job_orders', ['job_number' => 'JO001']);
    }

    public function test_store_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post(route('job-orders.store'), []);
        $response->assertSessionHasErrors(['job_number', 'job_type']);
    }

    public function test_show_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create();

        $response = $this->get(route('job-orders.show', $jobOrder));
        $response->assertStatus(200);
        $response->assertSee($jobOrder->job_number);
    }

    public function test_edit_page_loads()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create();

        $response = $this->get(route('job-orders.edit', $jobOrder));
        $response->assertStatus(200);
    }

    public function test_update_modifies_job_order_with_valid_data()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create(['notes' => 'Old notes']);

        $response = $this->put(route('job-orders.update', $jobOrder), [
            'job_number' => $jobOrder->job_number,
            'job_type' => $jobOrder->job_type,
            'notes' => 'Updated notes',
        ]);

        $response->assertRedirect(route('job-orders.index'));
        $this->assertDatabaseHas('job_orders', [
            'id' => $jobOrder->id,
            'notes' => 'Updated notes',
        ]);
    }

    public function test_update_fails_without_required_fields()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create();

        $response = $this->put(route('job-orders.update', $jobOrder), [
            'job_number' => '',
            'job_type' => '',
        ]);

        $response->assertSessionHasErrors(['job_number', 'job_type']);
    }

    public function test_destroy_deletes_job_order()
    {
        $user = \App\Models\User::factory()->create(['role' => 'admin']);
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create();

        $response = $this->delete(route('job-orders.destroy', $jobOrder));
        $response->assertRedirect(route('job-orders.index'));
        $this->assertSoftDeleted($jobOrder);
    }

    public function test_print_spk_route_returns_200()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $jobOrder = JobOrder::factory()->create();

        $response = $this->get(route('job-orders.print-spk', $jobOrder));
        $response->assertStatus(200);
    }
}
