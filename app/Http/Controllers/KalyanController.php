<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use Illuminate\Http\Request;

class KalyanController extends Controller
{
    public function kalyan(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('kalyan', compact('landing_data', 'blogs'));
    }
}
