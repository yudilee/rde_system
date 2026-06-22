<?php

namespace App\Http\Controllers;

use App\Models\NumberSequence;
use App\Http\Requests\NumberSequenceRequest;
use Illuminate\Http\Request;

class NumberSequenceController extends Controller
{
    public function index()
    {
        $sequences = NumberSequence::orderBy('code')->paginate(15);
        return view('number-sequences.index', compact('sequences'));
    }

    public function edit(NumberSequence $numberSequence)
    {
        return view('number-sequences.edit', compact('numberSequence'));
    }

    public function update(NumberSequenceRequest $request, NumberSequence $numberSequence)
    {
        $validated = $request->validated();
        $numberSequence->update($validated);
        return redirect()->route('number-sequences.index')->with('success', 'Number sequence updated successfully.');
    }
}
