<?php

namespace App\Http\Controllers;

use App\Models\AverageCost;
use Illuminate\Http\Request;

class AverageCostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = AverageCost::query();
        if ($search) {
            $query->where('part_number', 'like', "%{$search}%");
        }
        $costs = $query->orderBy('part_number')->paginate(15);
        return view('average-costs.index', compact('costs'));
    }
}
