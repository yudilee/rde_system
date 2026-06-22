<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\ProductionStage;
use App\Models\MaterialRequirement;
use App\Models\TimeRecord;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductionDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    /** @test */
    public function it_loads_the_production_dashboard_with_all_metrics()
    {
        $this->actingAs($this->admin);

        // 1. Seed stages
        $stageStart = ProductionStage::create([
            'code' => 'CHASSIS_IN',
            'name' => 'Chassis In',
            'sequence' => 1,
            'color' => '#3b82f6',
            'is_start' => true,
            'is_terminal' => false,
        ]);

        $stageEnd = ProductionStage::create([
            'code' => 'DELIVERED',
            'name' => 'Delivered',
            'sequence' => 2,
            'color' => '#10b981',
            'is_start' => false,
            'is_terminal' => true,
        ]);

        // 2. Create JobOrder
        $job = JobOrder::create([
            'job_number' => 'J0001',
            'job_type' => 'S',
            'units' => 1,
            'job_description_code' => 'DESC01',
            'workflow_status' => 'in_production',
        ]);

        // 3. Create active unit in start stage
        $unit = JobUnit::create([
            'job_number' => 'J0001',
            'unit_number' => 'J0001-01',
            'stage_id' => $stageStart->id,
            'planned_completion_date' => now()->subDay()->toDateString(), // late!
            'status' => 'P',
        ]);

        // 4. Create material requirement shortage
        MaterialRequirement::create([
            'job_number' => 'J0001',
            'part_number' => 'P0001',
            'quantity' => 10,
            'status' => 'S', // Short
            'notes' => 'Shortage'
        ]);

        // 5. Create labor record
        Employee::create([
            'employee_code' => 'E001',
            'name' => 'Employee One',
        ]);
        TimeRecord::create([
            'employee_code' => 'E001',
            'job_number' => 'J0001',
            'job_unit' => 1,
            'work_date' => now()->format('Y-m-d'),
            'start_time' => '08:00:00',
            'stop_time' => '12:00:00',
            'work_hours' => 4.0,
        ]);

        // 6. Test GET route
        $response = $this->get(route('dashboard.production'));

        $response->assertStatus(200);
        $response->assertViewHas('activeUnitsCount', 1);
        $response->assertViewHas('overdueUnitsCount', 1);
        $response->assertViewHas('shortageCount', 1);
        $response->assertViewHas('actualHours', 4.0);
        $response->assertSeeText('Production Live Dashboard');
        $response->assertSeeText('J0001-01');
        $response->assertSeeText('P0001');
    }
}
