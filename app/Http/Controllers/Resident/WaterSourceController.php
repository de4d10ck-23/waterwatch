<?php
namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\WaterSource;

class WaterSourceController extends Controller
{
    public function index()
    {
        $sources = WaterSource::orderBy('name')->get();

        return view('resident.water-sources', ['sources' => $sources]);
    }
}
