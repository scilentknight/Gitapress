<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Carousel;
use App\Models\Product;
use App\CentralLogics\Helpers;
use Illuminate\Support\Facades\Validator;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WebsiteController extends Controller
{
    public function data()
    {
        $landing_data = Helpers::get_landing_data();
        return view('backend.website.setting', compact('landing_data'));
    }

    public function update(Request $request)
    {
        Validator::make($request->all(), [
            'company_logo_header' => 'nullable|max:2048'
        ]);

        $key =['company_logo_header'];
        $settings =  array_column(SystemSetting::whereIn('key', $key)->get()->toArray(), 'value', 'key');

        SystemSetting::query()->updateOrInsert(['key' => 'company_name'], [
            'value' => $request['company_name']
        ]);

        if ($request->has('company_logo_header')) {
            $image_name = Helpers::update( dir: 'system/', old_image:$settings['company_logo_header'],format: 'png',image: $request->file('company_logo_header'));
        } else {
            $image_name = $settings['company_logo_header'];
        }

        SystemSetting::query()->updateOrInsert(['key' => 'company_logo_header'], [
            'value' => $image_name
        ]);
        
        return back()->with('success', 'Successfully updated. To see the changes in app restart the app.');
    }

    public function carousel_data()
    {
        $landing_data = Helpers::get_landing_data();
        $carouseldata = Carousel::orderBy('display_order')->get();
        if (!$carouseldata) {
            $carouseldata = new Carousel();
        }
        return view('backend.website.carousel', compact('carouseldata', 'landing_data'));
    }

    public function carousel_add(Request $request)
    {
        $request->validate([
            'file_path' => 'required|file|mimes:jpeg,png,gif,mp4,webm,ogg|max:5120', // Max 5MB
        ]);
        
        $carousel = new Carousel();
        $carousel->caption = $request->caption;
        $carousel->carousel_for = $request->carousel_for;
        $carousel->status = 1;
        $carousel->file_path = Helpers::upload_file( dir: 'backend/carousel_files/', file: $request->file('file_path'));
        
        if ($carousel->save()) {
            session()->flash('success', 'Carousel File Added Successfully !');
        } else {
            session()->flash('error', 'Error occured while adding carousel file!');
        }
        return redirect()->route('backend.website.carousel');
    }
        
    public function carousel_view(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $carousel = Carousel::where('id', $request->input('id'))->first();
        if (!$carousel) {
            abort(404, 'Carousel File not found');
        }

        return view('backend.website.view', compact('carousel', 'landing_data'));
    }

    public function carousel_edit(Request $request, $id)
    {
        $landing_data = Helpers::get_landing_data();
        $carousel = Carousel::findOrFail($id);
        return view('backend.website.edit', compact('carousel', 'landing_data'));
    }
    
    public function carousel_update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'file_path' => 'nullable|file|mimes:png,jpg,gif,jpeg,mp4,webm,ogg|max:5120'
        ]);
        
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }
  
        $carousel = Carousel::findOrFail($id);
        $carousel->caption = $request->caption;
        $carousel->carousel_for = $request->carousel_for;
        if ($request->has('file_path')) {
            $carousel->file_path = Helpers::update_file( dir: 'backend/carousel_files/', old_file:$carousel->file_path, file: $request->file('file_path'));
        } else {
            $carousel->file_path = $carousel->file_path;
        }
        $carousel->save();
    
        return redirect()->route('backend.website.carousel')
            ->with('success', 'Carousel details updated successfully.');
    }
    
    public function carousel_status(Request $request)
    {
        $carousel = Carousel::findOrFail($request->id);
        $carousel->status = $request->status;
        $carousel->save();

        return back()->with('Carousel status updated.');
    }
    
    public function carousel_delete($id)
    {
        $carousel = Carousel::findOrFail($id);
        Helpers::check_and_delete_file(dir: 'backend/carousel_files/', old_file: $carousel->file_path);
        $carousel->storage()->delete();
        $carousel->delete();
        return redirect()->back()->with('success', 'Carousel File deleted successfully');
    }

    public function reorder(Request $request)
    {
        $order = $request->input('order'); // This will be an array of IDs

        foreach ($order as $index => $id) {
            DB::table('carousel_images')->where('id', $id)->update(['display_order' => $index + 1]);
        }

        return response()->json(['success' => true]);
    }
    
    public function destroy(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();

        return redirect()->route('login');
    }
    
}
