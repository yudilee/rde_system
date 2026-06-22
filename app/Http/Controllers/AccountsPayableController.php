<?php

namespace App\Http\Controllers;

use App\Models\AccountsPayable;
use Illuminate\Http\Request;

class AccountsPayableController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = AccountsPayable::query();
        if ($search) {
            $query->where('vendor_code', 'like', "%{$search}%");
        }
        $ap = $query->orderBy('voucher_date', 'desc')->paginate(15);
        return view('accounts-payable.index', compact('ap'));
    }

    public function show($id)
    {
        $ap = AccountsPayable::findOrFail($id);
        return view('accounts-payable.show', compact('ap'));
    }
}
