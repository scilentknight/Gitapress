<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\Magazine;
use App\Models\Month;
use App\Models\Year;
use Yajra\DataTables\Facades\DataTables;

class MagazineController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Magazine::select('magazines.*')->with('year', 'month')->orderBy('id', 'desc');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('year_name', function ($row) {
                    return $row->year_id ? $row->year->year : '-';
                })
                ->addColumn('month_name', function ($row) {
                    return $row->month_id ? $row->month->month_name : '-';
                })
                ->addColumn('status', function($row) {
                    $status = route('backend.magazines.status',[$row['id'],$row->status?0:1]);
                    return view('backend.magazines.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $view = route('backend.magazines.view');
                    $edit = route('backend.magazines.edit');
                    $delete = route('backend.magazines.delete', $row->id);
                    return view('backend.magazines.partials.actions', compact('row', 'view', 'edit', 'delete'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.magazines.index', compact('landing_data'));
    }

    public function new(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $years = Year::get();
        $months = Month::get();

        return view('backend.magazines.new', compact('landing_data', 'years', 'months'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cover_page' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'file' => 'nullable|mimes:pdf|max:10240',
        ]);

        try {
            $magazine = new Magazine();    
            $year = Year::find($request->year_id);
            $month = Month::find($request->month_id);    
            $magazine->year_id = $request->year_id;
            $magazine->month_id = $request->month_id;
            $magazine->magazine_name = 'Kalyan' . ' ' . $month->month_name . ' ' . $year->year;
            $magazine->cover_page = Helpers::upload_file( dir: 'backend/magazine_covers/' . $year->year . '/' . $month->month_name, file: $request->file('cover_page'));
            $magazine->file = Helpers::upload_file( dir: 'backend/magazines/' . $year->year . '/' . $month->month_name, file: $request->file('file'));
            $magazine->status = 1;
            $magazine->save();

            return redirect()->route('backend.magazines.index')->with('success', 'Magazine Added Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to add magazine: ' . $e->getMessage());
        }
    }

    public function view(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $magazine = Magazine::where('id', $request->magazine_id)->first();

        return view('backend.magazines.view', compact('magazine', 'landing_data'));
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $years = Year::get();
        $months = Month::get();
        $magazine_id = $request->magazine_id;
        $magazine = Magazine::where('id', $request->magazine_id)->first();
        
        return view('backend.magazines.edit', compact('magazine_id','magazine', 'landing_data', 'years', 'months'));
    }
    
    public function uploadFiles(Request $request, $magazine_id)
    {
        $request->validate([
            'cover_page' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'file' => 'nullable|mimes:pdf|max:20480',
        ]);

        $magazine = Magazine::with('year', 'month')->where('id', $magazine_id)->first();
        $oldYearId = $magazine->year_id;
        $oldMonthId = $magazine->month_id;

        $year = Year::find($request->year_id);
        $month = Month::find($request->month_id);    

        if ($request->hasFile('cover_page')) {
            $magazine->cover_page = Helpers::update_file( dir: 'backend/magazine_covers/' . $year->year . '/' . $month->month_name, old_file:$magazine->cover_page, file: $request->file('cover_page'));
        } else if ($oldYearId != $request->year_id || $oldMonthId != $request->month_id) {
            $magazine->cover_page = Helpers::relocate_file_if_needed( old_dir:  'backend/magazine_covers/' . $magazine->year->year . '/' . $magazine->month->month_name . '/', dir: 'backend/magazine_covers/' . $year->year . '/' . $month->month_name, file: $magazine->cover_page);
        }
        
        if ($request->hasFile('file')) {
            $magazine->file = Helpers::update_file( dir: 'backend/magazines/' . $year->year . '/' . $month->month_name, old_file:$magazine->file, file: $request->file('file'));
        } else if ($oldYearId != $request->year_id || $oldMonthId != $request->month_id) {
            $magazine->file = Helpers::relocate_file_if_needed( old_dir:  'backend/magazines/' . $magazine->year->year . '/' . $magazine->month->month_name . '/', dir: 'backend/magazines/' . $year->year . '/' . $month->month_name, file: $magazine->file);
        }
        $magazine->year_id = $request->year_id;
        $magazine->month_id = $request->month_id;
        $magazine->magazine_name = 'Kalyan' . ' ' . $month->month_name . ' ' . $year->year;
        $magazine->save();
        
        return redirect()->route('backend.magazines.edit', ['magazine_id' => $request->magazine_id])->with('success', 'Magazine updated successfully!');
    }

    public function status(Request $request)
    {
        $magazine = Magazine::findOrFail($request->id);
        $magazine->status = $request->status;
        $magazine->save();

        return back()->with('Magazine status updated.');
    }

    public function delete($id)
    {
        $magazine = Magazine::findOrFail($id);
        $year = Year::find($magazine->year_id);
        $month = Month::find($magazine->month_id);   
        Helpers::check_and_delete_file(dir: 'backend/magazine_covers/' . $year->year . '/' . $month->month_name, old_file: $magazine->cover_page);
        Helpers::check_and_delete_file(dir: 'backend/magazines/' . $year->year . '/' . $month->month_name, old_file: $magazine->file);
        $magazine->storage()->delete();
        $magazine->delete();

        return redirect()->route('backend.magazines.index')->with('success', 'Magazine deleted successfully');
    }

}
