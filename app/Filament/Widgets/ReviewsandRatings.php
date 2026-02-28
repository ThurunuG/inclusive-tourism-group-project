<?php

namespace App\Filament\Widgets;

use App\Models\hotels;
use Filament\Widgets\ChartWidget;

class ReviewsandRatings extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Hotel Reviews and Ratings';

    protected function getData(): array
    {
        // Step 1: Get the hotels and their average ratings
        $hotels = hotels::with('reviews')
            ->get()
            ->map(function ($hotel) {
                // Calculate average rating for each hotel
                $averageRating = $hotel->reviews->avg('rating');
                return [
                    'name' => $hotel->name,
                    'average_rating' => $averageRating ?: 0, // Handle no reviews case
                ];
            });

        // Step 2: Prepare the data for the bar chart
        $hotelNames = $hotels->pluck('name')->toArray();
        $ratings = $hotels->pluck('average_rating')->toArray();

        return [
            'labels' => $hotelNames,
            'datasets' => [
                [
                    'label' => 'Average Rating',
                    'data' => $ratings,
                    'backgroundColor' => '#36A2EB', // Color of the bars
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
