<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Support\Facades\Log;

class CategoryController extends Controller
{
    public function get_categories()
    {
        $categories = Category::active()->where('category_type', 'book')->get();
        
        try {
            return response()->json(['categories' => $categories], 200);
        } catch (\Exception $e) {
            Log::error('Exception occurred while fetching categories', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to get categories',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}