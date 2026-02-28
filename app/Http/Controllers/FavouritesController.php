<?php

namespace App\Http\Controllers;

use App\Models\SavedAttraction;
use App\Models\SavedHotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavouritesController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Retrieve saved hotels and attractions
        $savedHotels = SavedHotel::where('user_id', $user->id)->with('hotel')->get(); // Assuming you have a relationship defined in SavedHotel model
        $savedAttractions = SavedAttraction::where('user_id', $user->id)->with('attraction')->get(); // Assuming you have a relationship defined in SavedAttraction model

        return view('favourites', compact('savedHotels', 'savedAttractions'));
    }
}
