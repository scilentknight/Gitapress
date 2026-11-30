<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\CentralLogics\Helpers;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Category::select('categories.*');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('status', function($row) {
                    $status = route('backend.categories.status',[$row['id'],$row->status?0:1]);
                    return view('backend.categories.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $edit = route('backend.categories.edit');
                    return view('backend.categories.partials.actions', compact('row', 'edit'))->render();
                })
                ->rawColumns(['category_name','status','action'])
                ->make(true);
        }
        return view('backend.categories.index', compact('landing_data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required',
            'category_type' => 'required'
        ]);

        $category = new Category();
        $category->category_name = $request->category_name;
        $category->category_type = $request->category_type;
        $category->status = 1;
        $category->save();

        return redirect()->route('backend.categories.index')->with('success', 'Category Added Successfully.');
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $category_id = $request->input('category_id');
        $category = Category::where('id', $request->input('category_id'))->first();
        $categories = Category::where('id', '!=', $category_id)->get();

        return view('backend.categories.edit', compact('category_id','category', 'categories', 'landing_data'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_name' => 'required',
            'category_type' => 'required'
        ]);
        $category = Category::where('id', $id)->first();
        $category->category_name = $request->category_name;
        $category->category_type = $request->category_type;
        $category->save();
        
        return redirect()->route('backend.categories.index')->with('success', 'Category Updated Successfully.');
    }
    
    public function status(Request $request)
    {
        $category = Category::findOrFail($request->id);
        $category->status = $request->status;
        $category->save();

        return back()->with('Category status updated.');
    }
    
}
