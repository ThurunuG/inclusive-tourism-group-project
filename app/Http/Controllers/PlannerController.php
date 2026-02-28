<?php

namespace App\Http\Controllers;

use App\Models\planners;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlannerController extends Controller
{
    public function add(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time' => 'required',
            'location' => 'required|string',
        ]);

        planners::create([
            'user_id' => Auth::id(),
            'hotel_id' => $request->hotel_id,
            'attraction_id' => $request->attraction_id,
            'date' => $request->date,
            'time' => $request->time,
            'location' => $request->location,
        ]);

        return redirect()->back()->with('success', 'Hotel added to your trip planner.');
    }
}
