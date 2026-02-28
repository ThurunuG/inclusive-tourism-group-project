<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\reviews;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
            'hotel_id' => 'required|exists:hotels,id',
        ]);

        reviews::create([
            'rating' => $request->rating,
            'comment' => $request->comment,
            'hotel_id' => $request->hotel_id,
            'user_id' => Auth::id(),
            'date' => now(),
        ]);

        return redirect()->back()->with('success', 'Review submitted successfully.');
    }
}
