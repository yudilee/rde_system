<?php

namespace App\Http\Controllers;

use App\Models\FifoLayer;
use Illuminate\Http\Request;

class FifoLayerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $query = FifoLayer::query();
        if ($search) {
            $query->where('part_number', 'like', "%{$search}%");
        }
        $layers = $query->orderBy('part_number')->orderBy('created_at')->paginate(15);
        return view('fifo-layers.index', compact('layers'));
    }
}
