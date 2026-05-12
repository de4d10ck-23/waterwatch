<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\WaterSource;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $reports = Report::with(['user', 'waterSource', 'reviewer'])
            ->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    public function verify(Report $report)
    {
        if (!$report->water_source_id) {
            $waterSource = WaterSource::create([
                'name'            => 'Verified report #' . $report->id . ' — ' . $report->source_type,
                'type'            => $report->source_type,
                'status'          => 'under_revision',
                'latitude'        => $report->pinned_lat ?? 10.1300,
                'longitude'       => $report->pinned_lng ?? 124.8460,
                'barangay'        => $report->user->barangay,
                'notes'           => 'Verified report pending full contamination review. ' . $report->concern_type . ': ' . $report->description,
                'last_checked_at' => now(),
            ]);

            $report->update(['water_source_id' => $waterSource->id]);
        }

        $report->update([
            'status'      => 'verified',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        ActivityLog::log(
            'Report Verified',
            'green',
            null,
            'Report #' . $report->id . ' verified by ' . auth()->user()->first_name
        );

        return back()->with('success', 'Report verified and source added for review.');
    }

    public function dismiss(Report $report)
    {
        $report->update([
            'status'      => 'dismissed',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        ActivityLog::log(
            'Report Dismissed',
            'gray',
            null,
            'Report #' . $report->id . ' dismissed by ' . auth()->user()->first_name
        );

        return back()->with('success', 'Report dismissed.');
    }

    public function update(Request $request, Report $report)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,verified,dismissed',
        ]);

        $report->update([
            'status'      => $validated['status'],
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        ActivityLog::log(
            'Report Status Updated',
            'blue',
            null,
            'Report #' . $report->id . ' status changed to ' . $validated['status'] . ' by ' . auth()->user()->first_name
        );

        return back()->with('success', 'Report status updated successfully!');
    }

    public function destroy(Report $report)
    {
        $reportId = $report->id;
        $report->delete();

        ActivityLog::log(
            'Report Deleted',
            'red',
            null,
            'Report #' . $reportId . ' deleted by ' . auth()->user()->first_name
        );

        return back()->with('success', 'Report deleted successfully!');
    }
}