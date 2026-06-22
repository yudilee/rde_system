<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Part;
use App\Models\Customer;
use App\Models\Vendor;
use App\Models\JobOrder;
use App\Models\PurchaseOrderHeader;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->get('q', '');
        if (strlen($q) < 2) {
            return response()->json([
                'parts' => [],
                'customers' => [],
                'vendors' => [],
                'jobs' => [],
                'purchase_orders' => [],
            ]);
        }

        $parts = Part::where('part_number', 'like', "%{$q}%")
            ->orWhere('description', 'like', "%{$q}%")
            ->take(5)
            ->get(['id', 'part_number', 'description'])
            ->map(fn($p) => [
                'title' => $p->part_number,
                'subtitle' => $p->description,
                'url' => route('parts.show', $p->id)
            ]);

        $customers = Customer::where('customer_code', 'like', "%{$q}%")
            ->orWhere('name1', 'like', "%{$q}%")
            ->take(5)
            ->get(['id', 'customer_code', 'name1'])
            ->map(fn($c) => [
                'title' => $c->name1,
                'subtitle' => $c->customer_code,
                'url' => route('customers.show', $c->id)
            ]);

        $vendors = Vendor::where('vendor_code', 'like', "%{$q}%")
            ->orWhere('name', 'like', "%{$q}%")
            ->take(5)
            ->get(['id', 'vendor_code', 'name'])
            ->map(fn($v) => [
                'title' => $v->name,
                'subtitle' => $v->vendor_code,
                'url' => route('vendors.show', $v->id)
            ]);

        $jobs = JobOrder::where('job_number', 'like', "%{$q}%")
            ->orWhere('customer_name', 'like', "%{$q}%")
            ->orWhere('job_description_code', 'like', "%{$q}%")
            ->take(5)
            ->get(['id', 'job_number', 'customer_name', 'job_description_code'])
            ->map(fn($j) => [
                'title' => $j->job_number,
                'subtitle' => $j->customer_name . ' (' . $j->job_description_code . ')',
                'url' => route('job-orders.show', $j->id)
            ]);

        $pos = PurchaseOrderHeader::where('voucher_number', 'like', "%{$q}%")
            ->orWhere('vendor_code', 'like', "%{$q}%")
            ->take(5)
            ->get(['id', 'voucher_number', 'vendor_code'])
            ->map(fn($po) => [
                'title' => $po->voucher_number,
                'subtitle' => 'Vendor: ' . $po->vendor_code,
                'url' => route('purchase-orders.show', $po->id)
            ]);

        return response()->json([
            'parts' => $parts,
            'customers' => $customers,
            'vendors' => $vendors,
            'jobs' => $jobs,
            'purchase_orders' => $pos,
        ]);
    }
}
