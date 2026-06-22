<?php

namespace App\Http\Controllers;

use App\Models\BomHeader;
use App\Models\BomLine;
use App\Models\BomRevision;
use App\Models\Part;
use App\Models\Routing;
use App\Models\JobDescription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BomController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $type = $request->get('type');

        $query = BomHeader::query();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('bom_code', 'like', "%{$search}%")
                  ->orWhere('bom_name', 'like', "%{$search}%")
                  ->orWhere('job_code', 'like', "%{$search}%");
            });
        }

        if ($status) {
            $query->where('status', $status);
        }

        if ($type) {
            $query->where('bom_type', $type);
        }

        $boms = $query->orderBy('bom_code')->paginate(15);

        return view('bom.index', compact('boms', 'search', 'status', 'type'));
    }

    public function create()
    {
        $routings = Routing::all();
        $jobDescriptions = JobDescription::all();
        $parts = Part::orderBy('part_number')->get(['part_number', 'description', 'unit']);
        return view('bom.create', compact('routings', 'jobDescriptions', 'parts'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'bom_code'     => 'required|string|unique:bom_headers,bom_code',
            'bom_name'     => 'required|string',
            'bom_type'     => 'required|string|in:manufactured,semi_finished,phantom,purchased',
            'job_code'     => 'nullable|string|exists:job_descriptions,job_code',
            'vehicle_type' => 'nullable|string',
            'body_variant' => 'nullable|string',
            'routing_id'   => 'nullable|integer|exists:routings,id',
            'effective_from' => 'nullable|date',
            'notes'        => 'nullable|string',
            'lines'        => 'nullable|array',
            'lines.*.part_number' => 'nullable|string|exists:parts,part_number',
            'lines.*.description' => 'required|string',
            'lines.*.quantity'    => 'required|numeric|min:0.0001',
            'lines.*.unit'        => 'required|string',
            'lines.*.scrap_factor' => 'nullable|numeric|min:0|max:1',
        ]);

        DB::transaction(function () use ($validated) {
            $header = BomHeader::create([
                'bom_code'       => $validated['bom_code'],
                'bom_name'       => $validated['bom_name'],
                'bom_type'       => $validated['bom_type'],
                'job_code'       => $validated['job_code'],
                'vehicle_type'   => $validated['vehicle_type'],
                'body_variant'   => $validated['body_variant'],
                'routing_id'     => $validated['routing_id'],
                'effective_from' => $validated['effective_from'] ?? now()->toDateString(),
                'status'         => 'draft',
                'created_by'     => Auth::id(),
                'notes'          => $validated['notes'],
            ]);

            if (!empty($validated['lines'])) {
                foreach ($validated['lines'] as $index => $line) {
                    BomLine::create([
                        'bom_id'         => $header->id,
                        'line_number'    => $index + 1,
                        'component_type' => 'part',
                        'part_number'    => $line['part_number'],
                        'description'    => $line['description'],
                        'quantity'       => $line['quantity'],
                        'unit'           => $line['unit'],
                        'scrap_factor'   => $line['scrap_factor'] ?? 0,
                    ]);
                }
            }
        });

        return redirect()->route('bom.index')->with('success', 'BOM created successfully as Draft.');
    }

    public function show($id)
    {
        $bom = BomHeader::with(['bomLines.part', 'routing', 'creator', 'approver', 'revisions.user'])->findOrFail($id);
        
        // Calculate estimated costing based on average cost of parts
        $totalEstimatedCost = 0;
        foreach ($bom->bomLines as $line) {
            if ($line->component_type === 'part' && $line->part) {
                $cost = $line->part->avg_cost > 0 ? $line->part->avg_cost : $line->part->last_cost;
                $totalEstimatedCost += $line->quantity * (1 + $line->scrap_factor) * $cost;
            }
        }

        return view('bom.show', compact('bom', 'totalEstimatedCost'));
    }

    public function edit($id)
    {
        $bom = BomHeader::with('bomLines')->findOrFail($id);
        $routings = Routing::all();
        $jobDescriptions = JobDescription::all();
        $parts = Part::orderBy('part_number')->get(['part_number', 'description', 'unit']);
        return view('bom.edit', compact('bom', 'routings', 'jobDescriptions', 'parts'));
    }

    public function update(Request $request, $id)
    {
        $bom = BomHeader::findOrFail($id);

        $validated = $request->validate([
            'bom_name'     => 'required|string',
            'bom_type'     => 'required|string|in:manufactured,semi_finished,phantom,purchased',
            'job_code'     => 'nullable|string|exists:job_descriptions,job_code',
            'vehicle_type' => 'nullable|string',
            'body_variant' => 'nullable|string',
            'routing_id'   => 'nullable|integer|exists:routings,id',
            'effective_from' => 'nullable|date',
            'notes'        => 'nullable|string',
            'status'       => 'required|string|in:draft,active,obsolete',
            'lines'        => 'nullable|array',
            'lines.*.part_number' => 'nullable|string|exists:parts,part_number',
            'lines.*.description' => 'required|string',
            'lines.*.quantity'    => 'required|numeric|min:0.0001',
            'lines.*.unit'        => 'required|string',
            'lines.*.scrap_factor' => 'nullable|numeric|min:0|max:1',
        ]);

        DB::transaction(function () use ($bom, $validated) {
            // Keep snapshot of current lines for revision log
            $oldLines = $bom->bomLines->map(fn($l) => [
                'part_number' => $l->part_number,
                'description' => $l->description,
                'quantity' => (float)$l->quantity,
                'unit' => $l->unit,
                'scrap_factor' => (float)$l->scrap_factor,
            ])->toArray();

            // Update header
            $bom->update([
                'bom_name'       => $validated['bom_name'],
                'bom_type'       => $validated['bom_type'],
                'job_code'       => $validated['job_code'],
                'vehicle_type'   => $validated['vehicle_type'],
                'body_variant'   => $validated['body_variant'],
                'routing_id'     => $validated['routing_id'],
                'effective_from' => $validated['effective_from'],
                'status'         => $validated['status'],
                'notes'          => $validated['notes'],
            ]);

            // Delete old lines
            BomLine::where('bom_id', $bom->id)->delete();

            // Re-create lines
            $newLines = [];
            if (!empty($validated['lines'])) {
                foreach ($validated['lines'] as $index => $line) {
                    $newLine = BomLine::create([
                        'bom_id'         => $bom->id,
                        'line_number'    => $index + 1,
                        'component_type' => 'part',
                        'part_number'    => $line['part_number'],
                        'description'    => $line['description'],
                        'quantity'       => $line['quantity'],
                        'unit'           => $line['unit'],
                        'scrap_factor'   => $line['scrap_factor'] ?? 0,
                    ]);
                    $newLines[] = [
                        'part_number' => $newLine->part_number,
                        'description' => $newLine->description,
                        'quantity' => (float)$newLine->quantity,
                        'unit' => $newLine->unit,
                        'scrap_factor' => (float)$newLine->scrap_factor,
                    ];
                }
            }

            // If lines changed or status changed, log revision
            if ($oldLines != $newLines) {
                $newRevNo = $bom->revisions()->max('revision_number') + 1;
                BomRevision::create([
                    'bom_id' => $bom->id,
                    'revision_number' => $newRevNo,
                    'changed_by' => Auth::id(),
                    'change_summary' => 'BOM lines updated.',
                    'changes_json' => [
                        'before' => $oldLines,
                        'after' => $newLines,
                    ],
                    'created_at' => now(),
                ]);

                // Increment revision on header
                $bom->increment('revision');
            }
        });

        return redirect()->route('bom.show', $bom)->with('success', 'BOM updated successfully.');
    }
}
