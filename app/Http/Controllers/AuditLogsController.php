<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->when($request->action, fn ($q) => $q->where('action', $request->action))
            ->when($request->search, fn ($q) =>
                $q->where('description', 'like', '%' . $request->search . '%')
            )
            ->when($request->date_from, fn ($q) => $q->whereDate('created_at', '>=', $request->date_from))
            ->when($request->date_to,   fn ($q) => $q->whereDate('created_at', '<=', $request->date_to));

        $logs    = $query->latest()->paginate(30)->withQueryString();
        $actions = AuditLog::distinct()->pluck('action')->sort()->values();

        return view('audit-logs.index', compact('logs', 'actions'));
    }
}
