<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Carousel;
use App\Models\SystemSetting;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {   
        $books = Book::active()->latest()->limit(6)->get();
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);
        $sliders = Carousel::active()->where('carousel_for', 'website')->orderBy('display_order')->get();

        return view('index', compact('sliders', 'landing_data', 'books', 'blogs'));
    }
    
    public function lang($local)
    {
        $direction = SystemSetting::where('key', 'site_direction')->first();
        $direction = $direction->value ?? 'ltr';
        $language = SystemSetting::where('key', 'system_language')->first();
        foreach (json_decode($language['value'], true) as $key => $data) {
            if ($data['code'] == $local) {
                $direction = isset($data['direction']) ? $data['direction'] : 'ltr';
            }
        }
        session()->forget('landing_language_settings');
        Helpers::landing_language_load();
        session()->put('landing_site_direction', $direction);
        session()->put('landing_local', $local);
        return redirect()->back();
    }

}
