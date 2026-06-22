<?php

namespace App\Http\Controllers;

use App\Models\Constant;
use App\Http\Requests\ConstantRequest;
use Illuminate\Http\Request;

class ConstantController extends Controller
{
    public function index()
    {
        $constants = Constant::orderBy('type')->orderBy('code')->paginate(15);
        $grouped = $constants->groupBy('type');
        return view('constants.index', compact('constants', 'grouped'));
    }

    public function edit(Constant $constant)
    {
        return view('constants.edit', compact('constant'));
    }

    public function update(ConstantRequest $request, Constant $constant)
    {
        $validated = $request->validated();
        $constant->update($validated);
        return redirect()->route('constants.index')->with('success', 'Constant updated successfully.');
    }
}
