<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Guru;
use Illuminate\Support\Facades\Log;

class GuruController extends Controller
{
    public function get_gurus()
    {
        $gurus = Guru::active()->get();
        
        try {
            return response()->json(['gurus' => $gurus], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching gurus', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get gurus',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}