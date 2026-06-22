<?php

namespace App\Http\Controllers;

use App\Models\TaxIn;
use Illuminate\Http\Request;

class TaxInController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = TaxIn::query();
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('tax_voucher', 'like', "%{$search}%")
                  ->orWhere('voucher_number', 'like', "%{$search}%");
            });
        }
        $taxes = $query->orderBy('tax_date', 'desc')->paginate(15);
        return view('tax-in.index', compact('taxes'));
    }

    public function show($id)
    {
        $tax = TaxIn::findOrFail($id);
        return view('tax-in.show', compact('tax'));
    }
}
