<?php

namespace App\Http\Controllers;

use App\Models\attractions;
use App\Models\SavedAttraction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttractionController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('query');
        $accessibilityFeature = $request->input('accessibilityfeatures');

        // Start with a base query
        $queryBuilder = attractions::query();

        // Apply search filter if provided
        if ($query) {
            $queryBuilder->where('name', 'like', "%{$query}%");
        }

        // Apply accessibility feature filter if provided
        if ($accessibilityFeature) {
            $queryBuilder->where('accessibility', 'like', "%{$accessibilityFeature}%");
        }

        // Execute the query and get results
        $attractions = $queryBuilder->get();

        return view('attractions', compact('attractions'));
    }

    public function show($id)
    {
        $attraction = attractions::findOrFail($id);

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
        }, $attraction->accessibility);

        $similarAttractions = attractions::where('id', '!=', $id)
        ->take(4) // Limit to 4 similar attractions
        ->get();

        return view('attractiondetail', [
            'attraction' => $attraction,
            'similarAttractions' => $similarAttractions,
            'accessibilityFeatures' => $accessibilityFeatures,
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Check if the attraction is already saved
        $exists = SavedAttraction::where('user_id', $user->id)
            ->where('attraction_id', $request->attraction_id)
            ->exists();

        if ($exists) {
            // Inform the user that the attraction is already saved
            return redirect()->back()->with('info', 'This attraction is already in your saved list.');
        }

        // Save the attraction
        SavedAttraction::create([
            'user_id' => $user->id,
            'attraction_id' => $request->attraction_id,
        ]);

        // Inform the user of success
        return redirect()->back()->with('success', 'Attraction saved successfully.');
    }

}
