<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\JobOrder;
use App\Models\Vendor;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_reports()
    {
        $response = $this->get(route('reports.bom-cost-analysis'));
        $response->assertRedirect(route('login'));

        $response2 = $this->get(route('reports.vendor-performance'));
        $response2->assertRedirect(route('login'));
    }

    public function test_bom_cost_analysis_report_loads()
    {
        $user = User::factory()->create();
        
        // Create sample job order
        JobOrder::factory()->create([
            'job_number' => 'J0001',
            'customer_name' => 'Acme Corp',
            'job_description_code' => 'BODY-MICROBUS',
            'units' => 2,
            'workflow_status' => 'in_production',
        ]);

        $response = $this->actingAs($user)->get(route('reports.bom-cost-analysis'));

        $response->assertStatus(200);
        $response->assertSee('J0001');
        $response->assertSee('Acme Corp');
        $response->assertSee('BODY-MICROBUS');
    }

    public function test_bom_cost_analysis_report_csv_export()
    {
        $user = User::factory()->create();
        
        JobOrder::factory()->create([
            'job_number' => 'J0001',
            'customer_name' => 'Acme Corp',
            'job_description_code' => 'BODY-MICROBUS',
            'units' => 2,
            'workflow_status' => 'in_production',
        ]);

        $response = $this->actingAs($user)->get(route('reports.bom-cost-analysis', ['export' => 'csv']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        
        ob_start();
        $response->sendContent();
        $content = ob_get_clean();
        
        $this->assertStringContainsString('Job#', $content);
        $this->assertStringContainsString('Customer', $content);
        $this->assertStringContainsString('Job Desc', $content);
        $this->assertStringContainsString('Units', $content);
        $this->assertStringContainsString('Status', $content);
        $this->assertStringContainsString('J0001', $content);
        $this->assertStringContainsString('Acme Corp', $content);
        $this->assertStringContainsString('BODY-MICROBUS', $content);
    }

    public function test_vendor_performance_report_loads()
    {
        $user = User::factory()->create();
        
        Vendor::factory()->create([
            'vendor_code' => 'VEND01',
            'name' => 'Supplies Inc',
        ]);

        $response = $this->actingAs($user)->get(route('reports.vendor-performance'));

        $response->assertStatus(200);
        $response->assertSee('VEND01');
        $response->assertSee('Supplies Inc');
    }

    public function test_vendor_performance_report_csv_export()
    {
        $user = User::factory()->create();
        
        Vendor::factory()->create([
            'vendor_code' => 'VEND01',
            'name' => 'Supplies Inc',
        ]);

        $response = $this->actingAs($user)->get(route('reports.vendor-performance', ['export' => 'csv']));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        ob_start();
        $response->sendContent();
        $content = ob_get_clean();

        $this->assertStringContainsString('Vendor Code', $content);
        $this->assertStringContainsString('Name', $content);
        $this->assertStringContainsString('PO Count', $content);
        $this->assertStringContainsString('Receipts', $content);
        $this->assertStringContainsString('VEND01', $content);
        $this->assertStringContainsString('Supplies Inc', $content);
    }
}
