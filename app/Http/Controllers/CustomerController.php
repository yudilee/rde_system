<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Http\Requests\CustomerRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Customer::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Customer::when($search, function ($q) use ($search) {
            $q->where('customer_code', 'like', "%{$search}%")
              ->orWhere('name1', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('customers', ['Code', 'Name', 'Address', 'City', 'Phone', 'NPWP'], $rows->map(fn($r) => [$r->customer_code, $r->name1, $r->address1_line1, $r->city1, $r->phone, $r->npwp]));
        }

        $customers = $query->paginate(15);

        return view('customers.index', compact('customers', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(CustomerRequest $request)
    {
        $validated = $request->validated();

        Customer::create($validated);

        return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer)
    {
        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $validated = $request->validated();

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Customer deleted successfully.');
    }
}
