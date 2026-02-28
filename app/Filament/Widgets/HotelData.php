<?php

namespace App\Filament\Widgets;

use App\Models\hotels;
use Filament\Widgets\ChartWidget;

class HotelData extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?string $heading = 'Hotel Accessibility Features Distribution';

    protected function getData(): array
    {
        // Step 1: Define the accessibility categories
        $accessibilityGroups = [
            'wheelchair-accessible' => 0,
            'stroller-friendly' => 0,
            'hearing-impaired' => 0,
            'visual-impaired' => 0,
            'senior-friendly' => 0,
            'multilingual-support' => 0,
            'elevators' => 0,
            'accessible-restrooms' => 0,
            'braille-signage' => 0,
            'tactile-maps' => 0,
        ];

        // Step 2: Retrieve the accessibility data for all hotels
        $hotels = hotels::pluck('accessibility')->toArray();

        // Step 3: Count how many hotels have each accessibility feature
        foreach ($hotels as $accessibility) {
            foreach ($accessibility as $feature) {
                if (array_key_exists($feature, $accessibilityGroups)) {
                    $accessibilityGroups[$feature]++;
                }
            }
        }

        // Step 4: Prepare data for the pie chart
        return [
            'labels' => array_keys($accessibilityGroups),
            'datasets' => [
                [
                    'label' => 'Accessibility Distribution',
                    'data' => array_values($accessibilityGroups),
                    'backgroundColor' => [
                        '#FF6384', // Colors for each category
                        '#36A2EB',
                        '#FFCE56',
                        '#4BC0C0',
                        '#9966FF',
                        '#FF9F40',
                        '#FFCD56',
                        '#46BFBD',
                        '#FDB45C',
                        '#949FB1',
                        '#D2691E',
                    ],
                ],
            ],
        ];
    }


    protected function getType(): string
    {
        return 'pie';
    }
}
