<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WaterSource;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class WaterSourceController extends Controller
{
    public function index()
    {
        $sources = WaterSource::latest()->get();
        return view('admin.water-sources', compact('sources'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|string',
            'status'    => 'required|in:safe,under_revision,ecoli_positive,coliform_positive,both_positive,contaminated,risk',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'barangay'  => 'nullable|string|max:255',
            'notes'     => 'nullable|string',
        ]);

        $source = WaterSource::create([
            'name'            => $request->name,
            'type'            => $request->type,
            'status'          => $request->status,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'barangay'        => $request->barangay,
            'notes'           => $request->notes,
            'last_checked_at' => now(),
        ]);

        ActivityLog::log(
            'Water Source Added',
            'blue',
            null,
            $source->name . ' added as ' . $source->type
        );

        return back()->with('success', 'Water source added successfully!');
    }

    public function update(Request $request, WaterSource $waterSource)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|string',
            'status'    => 'required|in:safe,under_revision,ecoli_positive,coliform_positive,both_positive,contaminated,risk',
            'latitude'  => 'required|numeric',
            'longitude' => 'required|numeric',
            'barangay'  => 'nullable|string|max:255',
            'notes'     => 'nullable|string',
        ]);

        $waterSource->update([
            'name'            => $request->name,
            'type'            => $request->type,
            'status'          => $request->status,
            'latitude'        => $request->latitude,
            'longitude'       => $request->longitude,
            'barangay'        => $request->barangay,
            'notes'           => $request->notes,
            'last_checked_at' => now(),
        ]);

        ActivityLog::log(
            'Water Source Updated',
            'green',
            null,
            $waterSource->name . ' status set to ' . $waterSource->status
        );

        return back()->with('success', 'Water source updated successfully!');
    }

    public function destroy(WaterSource $waterSource)
    {
        $name = $waterSource->name;
        $waterSource->delete();

        ActivityLog::log(
            'Water Source Removed',
            'gray',
            null,
            $name . ' has been removed from the system'
        );

        return back()->with('success', 'Water source removed successfully!');
    }

    public function api()
    {
        // This endpoint feeds ALL maps (public, resident, admin)
        return response()->json(WaterSource::all());
    }
}