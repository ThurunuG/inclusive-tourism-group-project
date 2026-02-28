<?php

namespace App\Http\Controllers;

use App\Models\planners;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TripPlannerController extends Controller
{
    public function index()
    {
        // Ensure the user is authenticated
        $user = Auth::user();

        // Fetch the trip planner details for the authenticated user, including relationships
        $tripPlanners = planners::with(['attraction', 'hotel'])
            ->where('user_id', $user->id)
            ->get();

        return view('tripplanner', ['tripPlanners' => $tripPlanners]);
    }

    public function destroy($id)
    {
        $tripPlanner = planners::findOrFail($id);
        $tripPlanner->delete();

        return redirect()->back()->with('success', 'Item removed from your trip planner.');
    }
}
