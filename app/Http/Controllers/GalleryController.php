<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function gallery(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('gallery', compact('landing_data', 'blogs'));
    }
}
