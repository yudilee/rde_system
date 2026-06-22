<?php

namespace App\Http\Controllers;

use App\Models\UserSession;
use App\Http\Requests\UserSessionRequest;
use App\Traits\HandlesBatchActions;
use Illuminate\Http\Request;

class UserSessionController extends Controller
{
    use HandlesBatchActions;

    protected function getModelClass(): string
    {
        return \App\Models\UserSession::class;
    }

    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = UserSession::when($search, function ($q) use ($search) {
            $q->where('username', 'like', "%{$search}%")
              ->orWhere('code', 'like', "%{$search}%")
              ->orWhere('program', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('user-sessions', ['Username', 'Date', 'Start', 'Stop', 'Code', 'Program'], $rows->map(fn($r) => [$r->username, $r->work_date ? $r->work_date->format('Y-m-d') : '', $r->start_time, $r->stop_time, $r->code, $r->program]));
        }

        $userSessions = $query->paginate(15);

        return view('user-sessions.index', compact('userSessions', 'search', 'sort', 'direction'));
    }

    public function create()
    {
        return view('user-sessions.create');
    }

    public function store(UserSessionRequest $request)
    {
        $validated = $request->validated();

        UserSession::create($validated);

        return redirect()->route('user-sessions.index')->with('success', 'User Session created successfully.');
    }

    public function show(UserSession $userSession)
    {
        return view('user-sessions.show', compact('userSession'));
    }

    public function edit(UserSession $userSession)
    {
        return view('user-sessions.edit', compact('userSession'));
    }

    public function update(UserSessionRequest $request, UserSession $userSession)
    {
        $validated = $request->validated();

        $userSession->update($validated);

        return redirect()->route('user-sessions.index')->with('success', 'User Session updated successfully.');
    }

    public function destroy(UserSession $userSession)
    {
        $userSession->delete();
        return redirect()->route('user-sessions.index')->with('success', 'User Session deleted successfully.');
    }
}
