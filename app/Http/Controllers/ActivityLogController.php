<?php
namespace App\Http\Controllers;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->latest();
        if ($request->get('model')) {
            $query->where('model_type', 'App\\Models\\' . $request->get('model'));
        }
        if ($request->get('action')) {
            $query->where('action', $request->get('action'));
        }
        $logs = $query->paginate(50);
        return view('activity-logs.index', compact('logs'));
    }
}
