<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Video;
use Illuminate\Support\Facades\Log;

class VideoController extends Controller
{
    public function get_videos()
    {
        $videos = Video::active()->get();
        
        try {
            return response()->json(['videos' => $videos], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching videos', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get videos',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}