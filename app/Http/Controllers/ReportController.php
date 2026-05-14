<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Report::with('transaction')->latest('completed_at');

        // Filter by date range
        if ($request->filled('from')) {
            $query->whereDate('completed_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('completed_at', '<=', $request->to);
        }

        // Search by customer or txn number
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->search . '%')
                  ->orWhere('transaction_number', 'like', '%' . $request->search . '%');
            });
        }

        $reports      = $query->paginate(10)->withQueryString();
        $totalAmount  = $query->sum('amount');
        $totalCount   = $query->count();

        return view('reports.index', compact('reports', 'totalAmount', 'totalCount'));
    }

    public function show(Report $report)
    {
        return view('reports.show', compact('report'));
    }
}