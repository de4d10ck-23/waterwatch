<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Alert;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class AlertController extends Controller
{
    public function index()
    {
        $alerts = Alert::latest()->get();
        return view('admin.alerts', compact('alerts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'type'        => 'required|in:critical,warning,info',
        ]);

        $alert = Alert::create([
            'title'       => $request->title,
            'description' => $request->description,
            'type'        => $request->type,
            'status'      => 'active',
            'created_by'  => auth()->id(),
        ]);

        ActivityLog::log(
            'Alert Sent',
            'yellow',
            null,
            'New ' . $request->type . ' alert: ' . $request->title
        );

        return back()->with('success', 'Alert sent successfully!');
    }

    public function resolve(Alert $alert)
    {
        if ($alert->status !== 'active') {
            return back()->with('error', 'Alert already processed.');
        }

        $alert->update([
            'status'      => 'resolved',
            'resolved_at' => now(),
        ]);

        ActivityLog::log(
            'Alert Resolved',
            'green',
            null,
            $alert->title . ' marked as resolved'
        );

        return back()->with('success', 'Alert resolved successfully!');
    }

    public function dismiss(Alert $alert)
    {
        if ($alert->status !== 'active') {
            return back()->with('error', 'Alert already processed.');
        }

        $alert->update([
            'status' => 'dismissed'
        ]);

        ActivityLog::log(
            'Alert Dismissed',
            'gray',
            null,
            $alert->title . ' was dismissed'
        );

        return back()->with('success', 'Alert dismissed successfully.');
    }
}