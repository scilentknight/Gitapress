<?php

namespace App\Http\Controllers\Backend;

use App\CentralLogics\Helpers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $landing_data = Helpers::get_landing_data();
        return view('backend.dashboard', compact('landing_data'));
    }
}
