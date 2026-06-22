<?php

namespace App\Http\Controllers;

use App\Models\Group;
use App\Http\Requests\GroupRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\Group::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = Group::when($search, function ($q) use ($search) {
            $q->where('group_name', 'like', "%{$search}%")
              ->orWhere('part_number', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('groups', ['Part#', 'Group Name', 'Notes'], $rows->map(fn($r) => [$r->part_number, $r->group_name, $r->notes]));
        }

        $groups = $query->paginate(15);

        return view('groups.index', compact('groups', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        $group = new Group;
        return view('groups.create', compact('group'));
    }

    public function store(GroupRequest $request)
    {
        $validated = $request->validated();

        Group::create($validated);

        return redirect()->route('groups.index')->with('success', 'Group created successfully.');
    }

    public function show(Group $group)
    {
        return view('groups.show', compact('group'));
    }

    public function edit(Group $group)
    {
        return view('groups.edit', compact('group'));
    }

    public function update(GroupRequest $request, Group $group)
    {
        $validated = $request->validated();

        $group->update($validated);

        return redirect()->route('groups.index')->with('success', 'Group updated successfully.');
    }

    public function destroy(Group $group)
    {
        $group->delete();
        return redirect()->route('groups.index')->with('success', 'Group deleted successfully.');
    }
}
