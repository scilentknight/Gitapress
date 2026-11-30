<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\Blog;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Str;

class BlogNewsController extends Controller
{
    public function index(Request $request) 
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Blog::select('blogs.*')->latest();
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    $status = route('backend.news.status',[$row['id'],$row->status?0:1]);
                    return view('backend.news.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $view = route('backend.news.view');
                    $edit = route('backend.news.edit');
                    $delete = route('backend.news.delete', $row->id);
                    return view('backend.news.partials.actions', compact('row', 'view', 'edit', 'delete'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.news.index', compact('landing_data'));
    }

    public function new(Request $request)
    {
        $landing_data = Helpers::get_landing_data();

        return view('backend.news.new', compact('landing_data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'title' => 'required',
            'type' => 'required'
        ]);

        try {
            $blog = new Blog(); 
            $blog->slug = Helpers::createNepaliSlug($request->title);
            $blog->title = $request->title;
            $blog->type = $request->type;
            $blog->contents = $request->contents;
            $blog->cover_image = Helpers::upload_file( dir: 'backend/blog/cover_image/', file: $request->file('cover_image'));
            $blog->status = 1;
            $blog->save();

            return redirect()->route('backend.news.index')->with('success', 'Blog / News Added Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to add blog: ' . $e->getMessage());
        }
    }

    public function view(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $blog = Blog::where('id', $request->blog_id)->first();

        return view('backend.news.view', compact('blog', 'landing_data'));
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $blog_id = $request->blog_id;
        $blog = Blog::where('id', $request->blog_id)->first();
        
        return view('backend.news.edit', compact('blog_id','blog', 'landing_data'));
    }
    
    public function uploadFiles(Request $request, $blog_id)
    {
        $request->validate([
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $blog = Blog::where('id', $blog_id)->first();
        $blog->slug = Helpers::createNepaliSlug($request->title);
        $blog->type = $request->type;
        $blog->title = $request->title;
        $blog->contents = $request->contents;

        if ($request->hasFile('cover_image')) {
            $blog->cover_image = Helpers::update_file( dir: 'backend/blog/cover_image/', old_file:$blog->cover_image, file: $request->file('cover_image'));
        } else {
            $blog->cover_image = $blog->cover_image;
        }
        
        $blog->save();
        
        return redirect()->route('backend.news.edit', ['blog_id' => $request->blog_id])->with('success', 'Blog & News updated successfully!');
    }

    public function status(Request $request)
    {
        $blog = Blog::findOrFail($request->id);
        $blog->status = $request->status;
        $blog->save();

        return back()->with('Blog & News status updated.');
    }

    public function delete($id)
    {
        $blog = Blog::findOrFail($id);  
        Helpers::check_and_delete_file(dir: 'backend/cover_image/', old_file: $blog->cover_image);
        $blog->storage()->delete();
        $blog->delete();

        return redirect()->route('backend.news.index')->with('success', 'Blog & News deleted successfully');
    }

}
