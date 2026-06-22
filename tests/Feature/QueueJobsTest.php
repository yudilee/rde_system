<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\JobOrder;
use App\Models\Part;
use App\Models\BomHeader;
use App\Models\BomLine;
use App\Jobs\ExplodeBomJob;
use App\Jobs\CalculatePeriodCostJob;
use App\Jobs\SendNotificationJob;
use App\Jobs\GenerateLargeCsvJob;
use App\Notifications\LowStockAlert;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Notification;

class QueueJobsTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        $exportDir = storage_path('app/exports');
        if (File::exists($exportDir)) {
            File::deleteDirectory($exportDir);
        }
        parent::tearDown();
    }

    public function test_explode_bom_job_runs_successfully()
    {
        $job = JobOrder::factory()->create([
            'job_number' => 'JOBQ01',
            'units' => 1,
            'job_description_code' => 'BOMQ01',
            'status' => 'draft',
        ]);

        $part = Part::factory()->create();

        $bom = BomHeader::create([
            'bom_code' => 'BOMQ01',
            'bom_name' => 'Test BOM',
            'bom_type' => 'manufactured',
            'job_code' => 'BOMQ01',
            'status' => 'active',
        ]);

        BomLine::create([
            'bom_id' => $bom->id,
            'component_type' => 'part',
            'part_number' => $part->part_number,
            'quantity' => 5,
            'line_number' => 1,
        ]);

        // Dispatch and execute the job
        ExplodeBomJob::dispatchSync($job);

        // Verify requirements are generated
        $this->assertDatabaseHas('material_requirements', [
            'job_number' => 'JOBQ01',
            'part_number' => $part->part_number,
            'quantity' => 5,
        ]);
    }

    public function test_calculate_period_cost_job_runs_successfully()
    {
        $period = '202606';

        // Dispatch and execute job
        CalculatePeriodCostJob::dispatchSync($period);

        // It should complete successfully without exceptions
        $this->assertTrue(true);
    }

    public function test_send_notification_job_runs_successfully()
    {
        $user = User::factory()->create();
        $part = Part::factory()->create(['stock_qty' => 1]);
        $notification = new LowStockAlert($part);

        SendNotificationJob::dispatchSync($user, $notification);

        $this->assertEquals(1, $user->unreadNotifications->count());
        $this->assertEquals('Low Stock Warning', $user->unreadNotifications->first()->data['title']);
    }

    public function test_generate_large_csv_job_runs_successfully()
    {
        $user = User::factory()->create();
        $filename = 'test_export_' . time() . '.csv';
        $headers = ['Col1', 'Col2'];
        $data = [
            ['Val1', 'Val2'],
            ['Val3', 'Val4'],
        ];

        GenerateLargeCsvJob::dispatchSync($filename, $headers, $data, $user->id);

        $path = storage_path('app/exports/' . $filename);
        $this->assertTrue(File::exists($path));

        $content = file_get_contents($path);
        $this->assertStringContainsString('Col1,Col2', $content);
        $this->assertStringContainsString('Val1,Val2', $content);
    }
}
