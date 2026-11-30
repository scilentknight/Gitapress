<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class LanguageController extends Controller
{
    // GET: Language List
    public function index()
    {
        try {
            $languages = DB::table('languages')
                ->select('id', 'name')
                ->orderBy('name')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Languages fetched successfully.',
                'total' => $languages->count(),
                'languages' => $languages
            ]);

        } catch (\Throwable $e) {
            Log::error('Language list error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to fetch languages.'
            ], 500);
        }
    }

    // POST: Add Language
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $name = trim($request->name);

            $exists = DB::table('languages')
                ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                ->exists();

            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Language already exists.'
                ], 409);
            }

            $id = DB::table('languages')->insertGetId([
                'name' => $name,
                'created_at' => now(),
                'updated_at' => now()
            ]);

            $language = DB::table('languages')
                ->select('id', 'name')
                ->where('id', $id)
                ->first();

            return response()->json([
                'success' => true,
                'message' => 'Language added successfully.',
                'language' => $language
            ], 201);

        } catch (\Throwable $e) {
            Log::error('Language store error: '.$e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Unable to add language.'
            ], 500);
        }
    }
}
