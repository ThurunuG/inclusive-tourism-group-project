<?php

namespace App\Http\Controllers;

use App\Models\hotels;
use App\Models\SavedHotel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotels::all();

        return view('hotels', compact('hotels'));
    }

    public function home()
    {
        // Fetch the first 4 hotels for the popular section
        $popularHotels = Hotels::take(4)->get();

        // Check if the user is authenticated to get their accessibility preferences
        $user = Auth::user();
        $recommendedHotels = [];

        if ($user && $user->accessibility) {
            $userAccessibilities = $user->accessibility;

            // Fetch hotels that match at least one of the user's accessibility preferences
            $recommendedHotels = Hotels::where(function ($query) use ($userAccessibilities) {
                foreach ($userAccessibilities as $accessibility) {
                    $query->orWhereJsonContains('accessibility', $accessibility);
                }
            })->get();
        }

        return view('home', compact('popularHotels', 'recommendedHotels'));
    }

    public function hotels(Request $request)
    {
        $query = $request->input('query');
        $accessibilityFeature = $request->input('accessibilityfeatures');

        // Start with a base query
        $queryBuilder = Hotels::query();

        // Apply search filter if provided
        if ($query) {
            $queryBuilder->where('name', 'like', "%{$query}%");
        }

        // Apply accessibility feature filter if provided
        if ($accessibilityFeature) {
            $queryBuilder->where('accessibility', 'like', "%{$accessibilityFeature}%");
        }

        // Execute the query and get results
        $hotels = $queryBuilder->get();

        // Calculate average ratings for each hotel
        foreach ($hotels as $hotel) {
            $hotel->averageRating = $hotel->reviews()->average('rating');
        }

        return view('hotels', compact('hotels'));
    }


    public function show($id)
    {
        $hotel = hotels::with(['reviews'])->findOrFail($id);

        // Calculate the average rating
        $averageRating = $hotel->reviews()->average('rating');

        // Retrieve the hotel by ID
        $hotel = hotels::findOrFail($id);

        // Define the mapping for accessibility features
        $accessibilityFeaturesMap = [
            'wheelchair-accessible' => 'Wheelchair Accessible',
            'stroller-friendly' => 'Stroller Friendly',
            'hearing-impaired' => 'Hearing Impaired Assistance',
            'visual-impaired' => 'Visual Impaired Assistance',
            'senior-friendly' => 'Senior Friendly',
            'multilingual-support' => 'Multilingual Support',
            'elevators' => 'Elevators',
            'accessible-restrooms' => 'Accessible Restrooms',
            'braille-signage' => 'Braille Signage',
            'tactile-maps' => 'Tactile Maps',
        ];

        // Map the features from database keys to human-readable descriptions
        $accessibilityFeatures = array_map(function($feature) use ($accessibilityFeaturesMap) {
            return $accessibilityFeaturesMap[$feature] ?? $feature;
        }, $hotel->accessibility);

        // Find similar hotels (assuming you have this logic)
        $similarHotels = hotels::where('id', '!=', $id)->limit(4)->get();

        // Pass the data to the view
        return view('hoteldetail', [
            'hotel' => $hotel,
            'similarHotels' => $similarHotels,
            'accessibilityFeatures' => $accessibilityFeatures,
            'averageRating' => $averageRating,
        ]);
    }

    public function saveHotel(Request $request)
    {
        // Check if the hotel is already saved by this user
        $existingSave = SavedHotel::where('user_id', Auth::id())
                                  ->where('hotel_id', $request->hotel_id)
                                  ->first();

        if (!$existingSave) {
            SavedHotel::create([
                'user_id' => Auth::id(),
                'hotel_id' => $request->hotel_id,
            ]);

            return redirect()->back()->with('success', 'Hotel saved to your list.');
        }

        return redirect()->back()->with('error', 'Hotel already saved.');
    }
}
