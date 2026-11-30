<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\CentralLogics\Helpers;

class InquiryController extends Controller
{
    public function index(Request $request, DataTables $dataTables)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Inquiry::select('inquiries.*')->latest();
            return $dataTables->eloquent($data)
                ->addIndexColumn()
                ->editColumn('created_at', function($row) {
                    return Helpers::time_date_format($row->created_at);
                })
                ->addColumn('action', function($row) {
                    $view = route('backend.inquiries.view');
                    $delete = route('backend.inquiries.delete', $row->id);
                    return view('backend.inquiries.partials.actions', compact('row', 'view', 'delete'))->render();
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('backend.inquiries.index', compact('landing_data'));
    }

    public function view(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $inquiry = Inquiry::findOrFail($request->id);
        return view('backend.inquiries.view', compact('inquiry', 'landing_data'));
    }

    public function delete($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();
        return redirect()->route('backend.inquiries.index')->with('success', 'Inquiry deleted successfully');
    }

}
