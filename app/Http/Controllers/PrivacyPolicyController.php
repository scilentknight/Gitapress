<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use Illuminate\Http\Request;

class PrivacyPolicyController extends Controller
{
    public function privacy_policy(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('privacy-policy', compact('landing_data', 'blogs'));
    }
}
