<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\CentralLogics\Helpers;
use App\Models\Audio;
use App\Models\Category;
use App\Models\Language;
use Yajra\DataTables\Facades\DataTables;

class AudioController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $categories = Category::active()    
            ->where(function ($query) {
                $query->where('category_type', 'audio')
                    ->orWhere('id', 1000);
            })
            ->get();
        $gurus = Guru::active()->get();
        $languages = Language::get();
        if ($request->ajax()) {
            $data = Audio::with('category', 'guru')->select('audios.*');
            return DataTables::eloquent($data)
                ->addIndexColumn()        
                ->addColumn('guru_name', function ($row) {
                    return $row->guru ? $row->guru->name : '-';
                })
                ->addColumn('category_name', function ($row) {
                    return $row->category ? $row->category->category_name : '-';
                })
                ->addColumn('status', function($row) {
                    $status = route('backend.audio.status',[$row['id'],$row->status?0:1]);
                    return view('backend.audios.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $edit = route('backend.audio.edit');
                    return view('backend.audios.partials.actions', compact('row', 'edit'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.audios.index', compact('landing_data', 'categories', 'gurus', 'languages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',    
            'file' => 'nullable|file|mimes:mp3,wav,ogg|max:20480'
        ]);

        $audio = new Audio();
        $audio->title = $request->title;
        $audio->link = $request->link;
        $audio->file = Helpers::upload_file( dir: 'backend/audios/', file: $request->file('file'));
        $audio->audio_type = $request->audio_type;
        $audio->category_id = $request->category_id;
        $audio->guru_id = $request->guru_id;
        $audio->language_id = $request->language_id;
        $audio->status = 1;
        $audio->save();

        return redirect()->route('backend.audio.index')->with('success', 'Audio Added Successfully.');
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $categories = Category::active()    
            ->where(function ($query) {
                $query->where('category_type', 'audio')
                    ->orWhere('id', 1000);
            })
            ->get();
        $gurus = Guru::active()->get();
        $languages = Language::get();
        $audio_id = $request->input('audio_id');
        $audio = Audio::where('id', $request->input('audio_id'))->first();
        $audios = Audio::where('id', '!=', $audio_id)->get();

        return view('backend.audios.edit', compact('audio_id','audio', 'audios', 'landing_data', 'categories', 'gurus', 'languages'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'file' => 'nullable|file|mimes:mp3,wav,ogg|max:20480'
        ]);
        $audio = Audio::where('id', $id)->first();
        $audio->title = $request->title;
        $audio->link = $request->link;            
        $audio->file = Helpers::update_file( dir: 'backend/audios/', old_file:$audio->file, file: $request->file('file'));
        $audio->audio_type = $request->audio_type;
        $audio->guru_id = $request->guru_id;
        $audio->language_id = $request->language_id;
        $audio->save();
        
        return redirect()->route('backend.audio.index')->with('success', 'Audio Updated Successfully.');
    }
    
    public function status(Request $request)
    {
        $audio = Audio::findOrFail($request->id);
        $audio->status = $request->status;
        $audio->save();

        return back()->with('Audio status updated.');
    }
    
}
