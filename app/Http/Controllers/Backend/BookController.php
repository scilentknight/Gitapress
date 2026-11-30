<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CentralLogics\Helpers;
use App\Models\Book;
use App\Models\Category;
use App\Models\Guru;
use App\Models\Language;
use Yajra\DataTables\Facades\DataTables;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        if ($request->ajax()) {
            $data = Book::select('books.*')->with('category', 'guru')->orderBy('id', 'desc');
            return DataTables::eloquent($data)
                ->addIndexColumn()
                ->addColumn('guru_name', function ($row) {
                    return $row->guru ? $row->guru->name : '-';
                })
                ->addColumn('category_name', function ($row) {
                    return $row->category ? $row->category->category_name : '-';
                })
                ->addColumn('status', function($row) {
                    $status = route('backend.books.status',[$row['id'],$row->status?0:1]);
                    return view('backend.books.partials.status', compact('row', 'status'))->render();
                })
                ->addColumn('action', function($row) {
                    $view = route('backend.books.view');
                    $edit = route('backend.books.edit');
                    $delete = route('backend.books.delete', $row->id);
                    return view('backend.books.partials.actions', compact('row', 'view', 'edit', 'delete'))->render();
                })
                ->rawColumns(['status','action'])
                ->make(true);
        }
        return view('backend.books.index', compact('landing_data'));
    }

    public function new(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $categories = Category::active()    
            ->where(function ($query) {
                $query->where('category_type', 'book')
                    ->orWhere('id', 1000);
            })
            ->get();
        $gurus = Guru::active()->get();
        $languages = Language::get();

        return view('backend.books.new', compact('landing_data', 'categories', 'gurus', 'languages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_name' => 'required',
            'book_cover' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'book_file' => 'nullable|mimes:pdf|max:20480',
        ]);

        try {
            $book = new Book();        
            $book->book_code = $request->book_code;
            $book->book_name = $request->book_name;
            $book->book_cover = Helpers::upload_file( dir: 'backend/book_covers/', file: $request->file('book_cover'));
            $book->book_file = Helpers::upload_file( dir: 'backend/books/', file: $request->file('book_file'));
            $book->category_id = $request->category_id;
            $book->guru_id = $request->guru_id;
            $book->language_id = $request->language_id;
            $book->status = 1;
            $book->save();

            return redirect()->route('backend.books.index')->with('success', 'Book Added Successfully.');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to add book: ' . $e->getMessage());
        }
    }

    public function view(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $book = Book::where('id', $request->book_id)->first();

        return view('backend.books.view', compact('book', 'landing_data'));
    }
    
    public function edit(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $categories = Category::active()    
            ->where(function ($query) {
                $query->where('category_type', 'book')
                    ->orWhere('id', 1000);
            })
            ->get();
        $languages = Language::get();
        $gurus = Guru::active()->get();
        $book_id = $request->book_id;
        $book = Book::where('id', $request->book_id)->first();
        
        return view('backend.books.edit', compact('book_id','book', 'landing_data', 'categories', 'gurus', 'languages'));
    }
    
    public function uploadFiles(Request $request, $book_id)
    {
        $request->validate([
            'book_name' => 'required',
            'book_cover' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'book_file' => 'nullable|mimes:pdf|max:20480',
        ]);

        $book = Book::where('id', $book_id)->first();
        $book->book_code = $request->book_code;
        $book->book_name = $request->book_name;
        $book->book_cover = Helpers::update_file( dir: 'backend/book_covers/', old_file:$book->book_cover, file: $request->file('book_cover'));
        $book->book_file = Helpers::update_file( dir: 'backend/books/', old_file:$book->book_file, file: $request->file('book_file'));
        $book->category_id = $request->category_id;
        $book->guru_id = $request->guru_id;
        $book->language_id = $request->language_id;
        $book->save();
        
        return redirect()->route('backend.books.edit', ['book_id' => $request->book_id])->with('success', 'Book updated successfully!');
    }

    public function status(Request $request)
    {
        $book = Book::findOrFail($request->id);
        $book->status = $request->status;
        $book->save();

        return back()->with('Book status updated.');
    }

    public function delete($id)
    {
        $book = Book::findOrFail($id);
        Helpers::check_and_delete_file(dir: 'backend/book_covers/', old_file: $book->book_cover);
        Helpers::check_and_delete_file(dir: 'backend/books/', old_file: $book->book_file);
        $book->storage()->delete();
        $book->delete();
        return redirect()->route('backend.books.index')->with('success', 'Book deleted successfully');
    }

}
