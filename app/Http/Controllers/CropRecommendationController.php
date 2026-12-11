<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CropRecommendationController extends Controller
{
    private const SOILS = [
        'sandy' => 'Sandy',
        'clay' => 'Clay',
        'loamy' => 'Loamy',
        'silt' => 'Silty',
        'sandy_loam' => 'Sandy loam',
    ];

    private const SEASONS = [
        'cool' => 'Cool season',
        'warm' => 'Warm season',
        'rainy' => 'Rainy season',
    ];

    private const WATER_LEVELS = [
        'low' => 'Limited',
        'medium' => 'Moderate',
        'high' => 'Plentiful',
    ];

    private const CROPS = [
        [
            'name' => 'Wheat',
            'soils' => ['loamy', 'clay', 'silt'],
            'seasons' => ['cool'],
            'water' => 'medium',
            'note' => 'Usually grows well in fertile, well-drained soil. Avoid waterlogging.',
        ],
        [
            'name' => 'Rice',
            'soils' => ['clay', 'loamy'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'high',
            'note' => 'Needs reliable water and a warm growing period; check local water availability.',
        ],
        [
            'name' => 'Maize (corn)',
            'soils' => ['loamy', 'sandy_loam', 'silt'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'medium',
            'note' => 'Prefers fertile, well-drained soil and regular moisture.',
        ],
        [
            'name' => 'Cotton',
            'soils' => ['loamy', 'clay', 'sandy_loam'],
            'seasons' => ['warm'],
            'water' => 'medium',
            'note' => 'Needs a long, warm frost-free period; local climate and water rules are important.',
        ],
        [
            'name' => 'Chickpea',
            'soils' => ['sandy_loam', 'loamy'],
            'seasons' => ['cool'],
            'water' => 'low',
            'note' => 'Often suits well-drained soils and lower-water conditions; avoid waterlogged fields.',
        ],
        [
            'name' => 'Potato',
            'soils' => ['sandy_loam', 'loamy'],
            'seasons' => ['cool'],
            'water' => 'medium',
            'note' => 'Prefers loose, well-drained soil and cool growing conditions.',
        ],
        [
            'name' => 'Millet',
            'soils' => ['sandy', 'sandy_loam', 'loamy'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'low',
            'note' => 'Some millet varieties tolerate heat and limited water; select a locally suitable variety.',
        ],
        [
            'name' => 'Mung bean',
            'soils' => ['sandy_loam', 'loamy', 'silt'],
            'seasons' => ['warm', 'rainy'],
            'water' => 'low',
            'note' => 'Usually prefers warm weather and well-drained soil; avoid standing water.',
        ],
    ];

    public function index()
    {
        return view('farmer.crop-recommendation', [
            'soils' => self::SOILS,
            'seasons' => self::SEASONS,
            'waterLevels' => self::WATER_LEVELS,
        ]);
    }

    public function recommend(Request $request)
    {
        $inputs = $request->validate([
            'soil_type' => ['required', 'in:' . implode(',', array_keys(self::SOILS))],
            'season' => ['required', 'in:' . implode(',', array_keys(self::SEASONS))],
            'water_availability' => ['required', 'in:' . implode(',', array_keys(self::WATER_LEVELS))],
        ]);

        $recommendations = collect(self::CROPS)
            ->filter(fn (array $crop) => in_array($inputs['soil_type'], $crop['soils'], true))
            ->map(function (array $crop) use ($inputs) {
                $score = 3;
                $reasons = ['Soil type is a general match.'];

                if (in_array($inputs['season'], $crop['seasons'], true)) {
                    $score += 2;
                    $reasons[] = 'Season is a general match.';
                }

                if ($inputs['water_availability'] === $crop['water']) {
                    $score++;
                    $reasons[] = 'Water availability is a general match.';
                }

                $crop['score'] = $score;
                $crop['reasons'] = $reasons;
                $crop['match'] = $score >= 5 ? 'Good match' : 'Possible match';

                return $crop;
            })
            ->sortByDesc('score')
            ->take(4)
            ->values();

        return view('farmer.crop-recommendation', [
            'soils' => self::SOILS,
            'seasons' => self::SEASONS,
            'waterLevels' => self::WATER_LEVELS,
            'inputs' => $inputs,
            'recommendations' => $recommendations,
        ]);
    }
}
