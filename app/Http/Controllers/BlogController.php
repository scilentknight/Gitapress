<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blog_news(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();

        $query = Blog::active()->latest();
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'LIKE', '%' . $request->search . '%');
        }

        if ($request->has('type') && in_array($request->type, ['news', 'blog'])) {
            $query->where('type', $request->type);
        }

        $blogs = $query->paginate(12)->appends($request->all());

        return view('blog-news', compact('landing_data', 'blogs'));
    }
    
    public function blog_details(Request $request, $slug)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);
        $blog = Blog::where('slug', $slug)->first();
        if(!$blog){
            return back();
        }

        return view('blog-details', compact('landing_data', 'blog', 'blogs'));
    }

}
