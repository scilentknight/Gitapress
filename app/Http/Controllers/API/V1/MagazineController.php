<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use Illuminate\Support\Facades\Log;

class MagazineController extends Controller
{
    public function get_magazines()
    {
        try {
            // Eager load relationships and order by year and month
            $magazines = Magazine::with(['year', 'month'])
                ->orderBy('year_id')
                ->orderBy('month_id')
                ->get();

            // Group by year and then by month
            $groupedByYear = $magazines->groupBy('year_id');

            $years = $groupedByYear->map(function ($yearMagazines, $yearId) {
                $year = $yearMagazines->first()->year;

                // Group magazines by month within this year
                $months = $yearMagazines->groupBy('month_id')->map(function ($monthMagazines, $monthId) {
                    $month = $monthMagazines->first()->month;
                    
                    // Get all magazines for this month with their specific attributes
                    $magazinesData = $monthMagazines->map(function ($magazine) {
                        return [
                            'id' => $magazine->id,
                            'name' => $magazine->magazine_name,
                            'image_full_url' => $magazine->image_full_url,
                            'file_full_url' => $magazine->file_full_url
                        ];
                    });

                    return [
                        'id' => $month?->id,
                        'name' => $month?->month_name,
                        'magazines' => $magazinesData
                    ];
                })->values();

                return [
                    'id' => $year?->id,
                    'name' => $year?->year,
                    'months' => $months
                ];
            })->values();

            return response()->json([
                'success' => true,
                'years' => $years
            ], 200);

        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching magazines', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get magazines',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}