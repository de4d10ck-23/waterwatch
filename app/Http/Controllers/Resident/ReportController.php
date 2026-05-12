<?php
namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function create()
    {
        return view('resident.reports');
    }

    public function store(Request $request)
    {
        $request->validate([
            'source_type'  => 'required|string',
            'concern_type' => 'required|in:Unusual odor or taste,Discoloration or debris',
            'description'  => 'nullable|string|max:1000',
            'pinned_lat'   => 'nullable|numeric',
            'pinned_lng'   => 'nullable|numeric',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png|max:5048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        Report::create([
            'user_id'         => auth()->id(),
            'water_source_id' => null,
            'source_type'     => $request->source_type,
            'concern_type'    => $request->concern_type,
            'description'     => $request->description,
            'pinned_lat'      => $request->pinned_lat,
            'pinned_lng'      => $request->pinned_lng,
            'photo'           => $photoPath,
            'status'          => 'pending',
        ]);

        ActivityLog::log(
            'Report Submitted',
            'yellow',
            auth()->user()->first_name ?? auth()->user()->name,
            $request->concern_type . ' reported — ' . $request->source_type
        );

        return redirect()->route('resident.dashboard')
            ->with('success', 'Report submitted! An admin will review it shortly.');
    }
}