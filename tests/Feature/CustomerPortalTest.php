<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Customer;
use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\TimelineEntry;
use App\Models\AccountsReceivable;
use App\Models\User;

class CustomerPortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_is_redirected_to_login()
    {
        $response = $this->get(route('portal.jobs'));
        $response->assertRedirect(route('portal.login'));
    }

    public function test_login_page_loads()
    {
        $response = $this->get(route('portal.login'));
        $response->assertStatus(200);
        $response->assertSee('Customer Login');
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $response = $this->post(route('portal.login.post'), [
            'customer_code' => 'PORT01',
            'portal_pin' => 'wrong-pin',
        ]);

        $response->assertSessionHasErrors('customer_code');
        $this->assertFalse(session()->has('portal_customer_code'));
    }

    public function test_login_succeeds_with_valid_credentials()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $response = $this->post(route('portal.login.post'), [
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $response->assertRedirect(route('portal.jobs'));
        $this->assertEquals('PORT01', session('portal_customer_code'));
    }

    public function test_logout_clears_session()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $response = $this->withSession(['portal_customer_code' => $customer->customer_code])
            ->post(route('portal.logout'));

        $response->assertRedirect(route('portal.login'));
        $this->assertFalse(session()->has('portal_customer_code'));
    }

    public function test_jobs_list_displays_only_customer_jobs()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $otherCustomer = Customer::factory()->create([
            'customer_code' => 'OTHER01',
        ]);

        $job1 = JobOrder::factory()->create([
            'customer_code' => $customer->customer_code,
            'job_number' => 'J0001',
            'workflow_status' => 'in_production',
        ]);

        $job2 = JobOrder::factory()->create([
            'customer_code' => $otherCustomer->customer_code,
            'job_number' => 'J0002',
            'workflow_status' => 'in_production',
        ]);

        $response = $this->withSession(['portal_customer_code' => $customer->customer_code])
            ->get(route('portal.jobs'));

        $response->assertStatus(200);
        $response->assertSee('J0001');
        $response->assertDontSee('J0002');
    }

    public function test_job_details_and_timeline_shows_correctly()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $job = JobOrder::factory()->create([
            'customer_code' => $customer->customer_code,
            'job_number' => 'J0001',
            'workflow_status' => 'in_production',
        ]);

        $unit = JobUnit::create([
            'job_number' => $job->job_number,
            'unit_number' => 'J0001-01',
            'status' => 'P',
        ]);

        $user = User::factory()->create();

        $timelineEntry = TimelineEntry::create([
            'timelineable_type' => JobOrder::class,
            'timelineable_id' => $job->id,
            'user_id' => $user->id,
            'type' => 'status_change',
            'content' => 'Production started on vehicle.',
        ]);

        $response = $this->withSession(['portal_customer_code' => $customer->customer_code])
            ->get(route('portal.jobs.show', $job->id));

        $response->assertStatus(200);
        $response->assertSee('J0001-01');
        $response->assertSee('Production started on vehicle.');

        $timelineResponse = $this->withSession(['portal_customer_code' => $customer->customer_code])
            ->get(route('portal.jobs.timeline', $job->id));

        $timelineResponse->assertStatus(200);
        $timelineResponse->assertSee('Production started on vehicle.');
    }

    public function test_invoices_page_shows_outstanding_receivables()
    {
        $customer = Customer::factory()->create([
            'customer_code' => 'PORT01',
            'portal_pin' => '1234',
        ]);

        $otherCustomer = Customer::factory()->create([
            'customer_code' => 'OTHER01',
        ]);

        $invoice1 = AccountsReceivable::create([
            'customer_code' => $customer->customer_code,
            'voucher_number' => 'INV001',
            'total_amount' => 10000000,
            'paid_amount' => 3000000,
            'paid_amount2' => 0,
            'tax_amount' => 1000000,
            'status' => 'PP',
        ]);

        $invoice2 = AccountsReceivable::create([
            'customer_code' => $otherCustomer->customer_code,
            'voucher_number' => 'INV002',
            'total_amount' => 5000000,
            'paid_amount' => 5000000,
            'paid_amount2' => 0,
            'tax_amount' => 500000,
            'status' => 'FP',
        ]);

        $response = $this->withSession(['portal_customer_code' => $customer->customer_code])
            ->get(route('portal.invoices'));

        $response->assertStatus(200);
        $response->assertSee('INV001');
        $response->assertSee(number_format(7000000, 2)); // Remaining balance
        $response->assertDontSee('INV002');
    }
}
