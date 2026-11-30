<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\Video;
use Yajra\DataTables\Facades\DataTables;

class VideoController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Video::select('videos.*');
            return DataTables::eloquent($data)
                ->addIndexColumn()        
                ->addColumn('status', function($row) {
                    $status = route('backend.video.status',[$row['id'],$row->status?0:1]);
                    return view('backend.videos.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $edit = route('backend.video.edit');
                    return view('backend.videos.partials.actions', compact('row', 'edit'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.videos.index', compact('landing_data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'link' => 'required'
        ]);

        $video = new Video();
        $video->title = $request->title;
        $video->link = $request->link;
        $video->status = 1;
        $video->save();

        return redirect()->route('backend.video.index')->with('success', 'Video Added Successfully.');
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $video_id = $request->input('video_id');
        $video = Video::where('id', $request->input('video_id'))->first();
        $videos = Video::where('id', '!=', $video_id)->get();

        return view('backend.videos.edit', compact('video_id','video', 'videos', 'landing_data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'link' => 'required'
        ]);
        $video = Video::where('id', $id)->first();
        $video->title = $request->title;
        $video->link = $request->link;      
        $video->save();
        
        return redirect()->route('backend.video.index')->with('success', 'Video Updated Successfully.');
    }
    
    public function status(Request $request)
    {
        $video = Video::findOrFail($request->id);
        $video->status = $request->status;
        $video->save();

        return back()->with('Video status updated.');
    }
    
}
