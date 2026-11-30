<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use App\Models\Carousel;
use App\CentralLogics\Helpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Throwable;

class BannerController extends Controller
{
    /**
     * Get active banners for app
     */
    public function get_banners()
    {
        try {

            $banners = Carousel::active()
                ->where('carousel_for', 'app')
                ->orderBy('display_order', 'asc')
                ->get();

            return response()->json([
                'success' => true,
                'message' => 'Banners fetched successfully.',
                'banners' => $banners
            ], 200);

        } catch (Throwable $e) {

            Log::error('Banner fetch error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to fetch banners.'
            ], 500);
        }
    }

    /**
     * Upload new banner
     */
    public function upload_banner(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'caption' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'display_order' => 'nullable|integer|min:0',
            'carousel_for' => 'nullable|string|max:50',
            'status' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors()
            ], 422);
        }

        $imageName = null;

        try {

            DB::beginTransaction();

            $image = $request->file('image');

            // Upload image using existing project helper
            $imageName = Helpers::upload(
                'backend/carousel_files',
                $image->getClientOriginalExtension(),
                $image
            );

            $banner = Carousel::create([
                'caption' => $request->caption,
                'file_path' => $imageName,
                'display_order' => $request->input('display_order', 0),
                'carousel_for' => $request->input('carousel_for', 'app'),
                'status' => $request->input('status', 1),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Banner uploaded successfully.',
                'banner' => $banner->fresh()
            ], 201);

        } catch (Throwable $e) {

            DB::rollBack();

            // Remove uploaded image if database operation fails
            if ($imageName) {
                try {
                    Storage::disk(Helpers::getDisk())
                        ->delete('backend/carousel_files/' . $imageName);
                } catch (Throwable $deleteError) {
                    Log::error('Banner image cleanup failed', [
                        'error' => $deleteError->getMessage()
                    ]);
                }
            }

            Log::error('Banner upload error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to upload banner.'
            ], 500);
        }
    }
}
