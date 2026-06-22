<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $sort = $request->get('sort');
        $direction = $request->get('direction');
        $query = AuditLog::when($search, function ($q) use ($search) {
            $q->where('username', 'like', "%{$search}%")
              ->orWhere('voucher_number', 'like', "%{$search}%")
              ->orWhere('change_description', 'like', "%{$search}%");
        })->sort($sort, $direction);

        if ($request->get('export') === 'csv') {
            $rows = $query->get();
            return \App\Helpers\CsvExport::stream('audit-logs', ['Username', 'Date', 'Time', 'Voucher#', 'Description'], $rows->map(fn($r) => [$r->username, $r->change_date ? $r->change_date->format('Y-m-d') : '', $r->change_time, $r->voucher_number, $r->change_description]));
        }

        $auditLogs = $query->paginate(15);

        return view('audit-logs.index', compact('auditLogs', 'search', 'sort', 'direction'));
    }
}
