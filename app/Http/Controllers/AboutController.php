<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function about_us(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('about-us', compact('landing_data', 'blogs'));
    }
        
    public function pustak_bikri_kendra(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('pustak-bikri-kendra', compact('landing_data', 'blogs'));
    }

    public function prachar_prasar_kendra(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('prachar-prasar-kendra', compact('landing_data', 'blogs'));
    }

}
