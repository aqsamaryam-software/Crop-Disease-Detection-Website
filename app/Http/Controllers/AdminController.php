<?php
namespace App\Http\Controllers;

use App\Models\Scan;
use App\Models\User;
use App\Models\Disease;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalScans    = Scan::count();
        $totalFarmers  = User::where('role', 'farmer')->count();
        $totalDiseases = Disease::count();
        $recentScans   = Scan::with('user')->latest()->take(10)->get();

        return view('admin.dashboard', compact(
            'totalScans', 'totalFarmers',
            'totalDiseases', 'recentScans'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string',
            'crop_type'   => 'required|string',
            'description' => 'required|string',
            'solution'    => 'required|string',
            'severity'    => 'required|in:low,medium,high',
            'prevention'  => 'nullable|string',
        ]);

        Disease::create($request->all());
        return back()->with('success', 'Disease added successfully!');
    }

    public function destroy(Disease $disease)
    {
        $disease->delete();
        return back()->with('success', 'Disease deleted!');
    }
}