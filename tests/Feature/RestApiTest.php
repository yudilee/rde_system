<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\ProductionStage;
use App\Models\Part;
use App\Models\TimeRecord;
use App\Models\StockTake;
use App\Models\Employee;
use Laravel\Sanctum\Sanctum;

class RestApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_routes_require_authentication()
    {
        $response = $this->getJson('/api/jobs');
        $response->assertStatus(401);
    }

    public function test_get_jobs_returns_active_jobs()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        JobOrder::factory()->create(['status' => 'confirmed', 'job_number' => 'JOB001']);
        JobOrder::factory()->create(['status' => 'draft', 'job_number' => 'JOB002']);

        $response = $this->getJson('/api/jobs');
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.job_number', 'JOB001');
    }

    public function test_get_job_units_returns_units()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $job = JobOrder::factory()->create(['status' => 'confirmed', 'job_number' => 'JOB001']);
        $unit = JobUnit::create(['job_number' => 'JOB001', 'unit_number' => 12]);

        $response = $this->getJson("/api/jobs/{$job->id}/units");
        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data');
        $response->assertJsonPath('data.0.unit_number', 12);
    }

    public function test_patch_job_unit_stage_updates_stage()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $stage = ProductionStage::create([
            'code' => 'TEST_STAGE',
            'name' => 'Test Stage',
            'sequence' => 1,
        ]);

        $unit = JobUnit::create(['job_number' => 'JOB001', 'unit_number' => 1, 'stage_id' => null]);

        $response = $this->patchJson("/api/job-units/{$unit->id}/stage", [
            'stage_id' => $stage->id,
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('data.stage_id', $stage->id);
        $this->assertDatabaseHas('job_units', [
            'id' => $unit->id,
            'stage_id' => $stage->id,
        ]);
    }

    public function test_time_records_clock_in_and_out()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $employee = Employee::factory()->create(['rate_hourly' => 50.00]);
        $unit = JobUnit::create(['job_number' => 'JOB001', 'unit_number' => 1]);

        // Start timer
        $response = $this->postJson('/api/time-records', [
            'action_type' => 'start',
            'employee_id' => $employee->id,
            'job_unit_id' => $unit->id,
            'operation_code' => 'OP01',
        ]);

        $response->assertStatus(200);
        $response->assertJsonPath('success', true);
        $this->assertDatabaseHas('time_records', [
            'employee_id' => $employee->id,
            'operation_code' => 'OP01',
            'stop_time' => null,
        ]);

        $recordId = $response->json('data.id');

        // Stop timer
        $responseStop = $this->postJson('/api/time-records', [
            'action_type' => 'stop',
            'record_id' => $recordId,
        ]);

        $responseStop->assertStatus(200);
        $responseStop->assertJsonPath('success', true);
        $this->assertDatabaseMissing('time_records', [
            'id' => $recordId,
            'stop_time' => null,
        ]);
    }

    public function test_get_part_stock_returns_correct_level()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $part = Part::factory()->create([
            'part_number' => 'PART123',
            'stock_qty' => 55,
        ]);

        $response = $this->getJson("/api/parts/{$part->part_number}/stock");
        $response->assertStatus(200);
        $response->assertJsonPath('data.stock_qty', 55);

        $responseById = $this->getJson("/api/parts/{$part->id}/stock");
        $responseById->assertStatus(200);
        $responseById->assertJsonPath('data.stock_qty', 55);
    }

    public function test_stock_take_count_submits_physical_qty()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $stockTake = StockTake::factory()->create([
            'physical_qty' => 10,
            'adjust_date' => null,
        ]);

        $response = $this->postJson("/api/stock-takes/{$stockTake->id}/count", [
            'physical_qty' => 15,
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('stock_takes', [
            'id' => $stockTake->id,
            'physical_qty' => 15,
        ]);
    }
}
