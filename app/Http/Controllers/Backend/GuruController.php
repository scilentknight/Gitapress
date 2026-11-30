<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;
use App\CentralLogics\Helpers;
use Yajra\DataTables\Facades\DataTables;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Guru::select('gurus.*');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    $status = route('backend.guru.status',[$row['id'],$row->status?0:1]);
                    return view('backend.guru.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $edit = route('backend.guru.edit');
                    return view('backend.guru.partials.actions', compact('row', 'edit'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.guru.index', compact('landing_data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        $category = new Guru();
        $category->name = $request->name;
        $category->status = 1;
        $category->save();

        return redirect()->route('backend.guru.index')->with('success', 'Guru Added Successfully.');
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $guru_id = $request->input('guru_id');
        $guru = Guru::where('id', $request->input('guru_id'))->first();
        $gurus = Guru::where('id', '!=', $guru_id)->get();

        return view('backend.guru.edit', compact('guru_id','guru', 'gurus', 'landing_data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required'
        ]);
        $guru = Guru::where('id', $id)->first();
        $guru->name = $request->name;
        $guru->save();
        
        return redirect()->route('backend.guru.index')->with('success', 'Guru Updated Successfully.');
    }
    
    public function status(Request $request)
    {
        $guru = Guru::findOrFail($request->id);
        $guru->status = $request->status;
        $guru->save();

        return back()->with('Guru status updated.');
    }
    
}
