<?php

namespace App\Http\Controllers;

use App\Models\AccountsReceivable;
use Illuminate\Http\Request;

class AccountsReceivableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = AccountsReceivable::query();
        if ($search) {
            $query->where('customer_code', 'like', "%{$search}%");
        }
        $ar = $query->orderBy('voucher_date', 'desc')->paginate(15);
        return view('accounts-receivable.index', compact('ar'));
    }

    public function show($id)
    {
        $ar = AccountsReceivable::findOrFail($id);
        return view('accounts-receivable.show', compact('ar'));
    }
}
