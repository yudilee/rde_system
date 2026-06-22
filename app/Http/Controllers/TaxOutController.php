<?php

namespace App\Http\Controllers;

use App\Models\TaxOut;
use Illuminate\Http\Request;

class TaxOutController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = TaxOut::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('tax_voucher', 'like', "%{$search}%")
                  ->orWhere('voucher_number', 'like', "%{$search}%");
            });
        }
        $taxes = $query->orderBy('tax_date', 'desc')->paginate(15);
        return view('tax-out.index', compact('taxes'));
    }

    public function show($id)
    {
        $tax = TaxOut::findOrFail($id);
        return view('tax-out.show', compact('tax'));
    }
}
