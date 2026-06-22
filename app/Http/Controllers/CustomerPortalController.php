<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\JobOrder;
use App\Models\JobUnit;
use App\Models\TimelineEntry;
use App\Models\AccountsReceivable;

class CustomerPortalController extends Controller
{
    public function showLoginForm()
    {
        if (session()->has('portal_customer_code')) {
            return redirect()->route('portal.jobs');
        }
        return view('portal.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'customer_code' => 'required|string',
            'portal_pin' => 'required|string',
        ]);

        $customer = Customer::where('customer_code', $request->customer_code)->first();

        if (!$customer || $customer->portal_pin !== $request->portal_pin) {
            return back()->withErrors([
                'customer_code' => 'Invalid customer code or PIN.',
            ])->withInput($request->only('customer_code'));
        }

        session(['portal_customer_code' => $customer->customer_code]);

        return redirect()->route('portal.jobs');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('portal_customer_code');
        return redirect()->route('portal.login');
    }

    public function jobs(Request $request)
    {
        $customer = $request->attributes->get('customer');
        
        $jobs = JobOrder::where('customer_code', $customer->customer_code)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('portal.jobs', compact('jobs'));
    }

    public function jobShow(Request $request, $id)
    {
        $customer = $request->attributes->get('customer');

        $job = JobOrder::where('customer_code', $customer->customer_code)
            ->where(function($q) use ($id) {
                $q->where('id', $id)->orWhere('job_number', $id);
            })->firstOrFail();

        $units = $job->units()->with('stage')->get();

        // Get recent timeline entries for this job and its units
        $unitIds = $units->pluck('id');
        $timeline = TimelineEntry::where(function($q) use ($job, $unitIds) {
            $q->where(function($q2) use ($job) {
                $q2->where('timelineable_type', JobOrder::class)->where('timelineable_id', $job->id);
            })->orWhere(function($q2) use ($unitIds) {
                $q2->where('timelineable_type', JobUnit::class)->whereIn('timelineable_id', $unitIds);
            });
        })->with('user')->orderBy('created_at', 'desc')->take(10)->get();

        return view('portal.job-show', compact('job', 'units', 'timeline'));
    }

    public function jobTimeline(Request $request, $id)
    {
        $customer = $request->attributes->get('customer');

        $job = JobOrder::where('customer_code', $customer->customer_code)
            ->where(function($q) use ($id) {
                $q->where('id', $id)->orWhere('job_number', $id);
            })->firstOrFail();

        $unitIds = $job->units()->pluck('id');
        $timeline = TimelineEntry::where(function($q) use ($job, $unitIds) {
            $q->where(function($q2) use ($job) {
                $q2->where('timelineable_type', JobOrder::class)->where('timelineable_id', $job->id);
            })->orWhere(function($q2) use ($unitIds) {
                $q2->where('timelineable_type', JobUnit::class)->whereIn('timelineable_id', $unitIds);
            });
        })->with('user')->orderBy('created_at', 'desc')->paginate(20);

        return view('portal.job-timeline', compact('job', 'timeline'));
    }

    public function invoices(Request $request)
    {
        $customer = $request->attributes->get('customer');

        $invoices = AccountsReceivable::where('customer_code', $customer->customer_code)
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('portal.invoices', compact('invoices'));
    }
}
