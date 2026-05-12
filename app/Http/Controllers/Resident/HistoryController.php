<?php
namespace App\Http\Controllers\Resident;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    public function index()
    {
        $userReports = Report::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('resident.history', ['reports' => $userReports]);
    }
}
