<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Audio;
use App\Models\Category;
use Illuminate\Support\Facades\Log;

class AudioController extends Controller
{
    public function get_audios()
    {
        $audios = Audio::active()->with('category', 'guru', 'language')->get();
        
        try {
            return response()->json(['audios' => $audios], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching audios', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get audios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function get_audios_by_category()
    {
        try {
            $total_audio_count = Audio::active()->where('audio_type', 'audio')->count();
            // $audios_by_category = Category::with(['audios' => function ($query) {
            //     $query->active()->with('guru', 'language');
            // }])->get();
            
            $audios_by_category = Category::whereHas('audios', function ($query) {
                $query->active();
            })->with([
                'audios' => function ($query) {
                    $query->active()->where('audio_type', 'audio')->with('guru', 'language');
                }
            ])->get();

            $result = $audios_by_category->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->category_name,
                    'audio_count' => $category->audios->count(),
                    'audios' => $category->audios,
                ];
            });

            return response()->json([
                'total_audio_count' => $total_audio_count,
                'audios_by_categories' => $result
            ], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching categories and audios', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get categories and audios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function get_prabachans_by_category()
    {
        try {
            $total_prabachan_count = Audio::active()->where('audio_type', 'prabachan')->count();
            
            $prabachans_by_category = Category::whereHas('audios', function ($query) {
                $query->active();
            })->with([
                'audios' => function ($query) {
                    $query->active()->where('audio_type', 'prabachan')->with('guru', 'language');
                }
            ])->get();

            $result = $prabachans_by_category->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->category_name,
                    'audio_count' => $category->audios->count(),
                    'audios' => $category->audios,
                ];
            });

            return response()->json([
                'total_prabachan_count' => $total_prabachan_count,
                'prabachans_by_categories' => $result
            ], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching categories and prabachans', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get categories and prabachans',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}