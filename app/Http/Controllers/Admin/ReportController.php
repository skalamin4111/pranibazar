<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['user', 'animal'])
            ->orderBy('status')
            ->latest()
            ->paginate(20);

        return view('admin.reports.index', compact('reports'));
    }

    public function review(Report $report)
    {
        $report->update(['status' => 'reviewed']);
        return back()->with('success', 'Report marked as reviewed.');
    }

    public function dismiss(Report $report)
    {
        $report->update(['status' => 'dismissed']);
        return back()->with('success', 'Report dismissed.');
    }
}
