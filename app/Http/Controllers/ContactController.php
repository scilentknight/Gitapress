<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use App\Models\Inquiry;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function contact(Request $request)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('contact-us', compact('landing_data', 'blogs'));
    }

    public function contact_store(Request $request)
    {     
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'message' => 'required|max:500'
        ]);

        $contact = new Inquiry();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->message = $request->message;
        $contact->save();

        return back()->with('success', 'Thank you for contacting us. We will respond you shortly.');
    }

}
