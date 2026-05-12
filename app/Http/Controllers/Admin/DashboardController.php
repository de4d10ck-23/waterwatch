<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaterSource;
use App\Models\Report;
use App\Models\Alert;
use App\Models\ActivityLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalResidents = User::where('role', 'resident')->count();
        $activeAlerts   = Alert::where('status', 'active')->count();
        $totalSources   = WaterSource::count();
        $pendingReports = Report::where('status', 'pending')->count();
        $recentActivity = ActivityLog::latest()->take(6)->get();

        // Reports per day — last 7 days
        $chartLabels  = [];
        $chartReports = [];
        for ($i = 6; $i >= 0; $i--) {
            $date           = now()->subDays($i);
            $chartLabels[]  = $date->format('D'); // Mon, Tue...
            $chartReports[] = Report::whereDate('created_at', $date)->count();
        }

        // Water sources by status
        $chartSourceLabels = ['Safe', 'E. coli Positive', 'Coliform Positive', 'Both Positive', 'Under Revision'];
        $chartSources      = [
            WaterSource::where('status', 'safe')->count(),
            WaterSource::where('status', 'ecoli_positive')->count(),
            WaterSource::where('status', 'coliform_positive')->count(),
            WaterSource::where('status', 'both_positive')->count(),
            WaterSource::where('status', 'under_revision')->count(),
        ];

        return view('admin.dashboard', compact(
            'totalResidents', 'activeAlerts', 'totalSources',
            'pendingReports', 'recentActivity',
            'chartLabels', 'chartReports',
            'chartSourceLabels', 'chartSources'
        ));
    }

    public function account()
    {
        return view('admin.account');
    }

    public function updateAccount(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'name'       => $request->first_name . ' ' . $request->last_name,
            'email'      => $request->email,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $user->update(['password' => bcrypt($request->password)]);
        }

        ActivityLog::log('Account Updated', 'green', null, $user->name . ' updated their profile');

        return back()->with('success', 'Account updated successfully!');
    }
}