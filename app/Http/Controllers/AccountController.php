<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Http\Requests\AccountRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Account::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Account::when($search, function ($q) use ($search) {
            $q->where('account_code', 'like', "%{$search}%")
              ->orWhere('description', 'like', "%{$search}%")
              ->orWhere('transaction_code', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('accounts', ['Code', 'Description', 'Transaction Code'], $rows->map(fn($r) => [$r->account_code, $r->description, $r->transaction_code]));
        }

        $accounts = $query->paginate(15);

        return view('accounts.index', compact('accounts', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $account = new Account;
        return view('accounts.create', compact('account'));
    }

    public function store(AccountRequest $request)
    {
        $validated = $request->validated();

        Account::create($validated);

        return redirect()->route('accounts.index')->with('success', 'Account created successfully.');
    }

    public function show(Account $account)
    {
        return view('accounts.show', compact('account'));
    }

    public function edit(Account $account)
    {
        return view('accounts.edit', compact('account'));
    }

    public function update(AccountRequest $request, Account $account)
    {
        $validated = $request->validated();

        $account->update($validated);

        return redirect()->route('accounts.index')->with('success', 'Account updated successfully.');
    }

    public function destroy(Account $account)
    {
        $account->delete();
        return redirect()->route('accounts.index')->with('success', 'Account deleted successfully.');
    }
}
