<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Category;
use App\Models\Guru;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function books_list(Request $request)
    {     
        $gurus = Guru::active()->get();
        $categories = Category::active()->where('category_type', 'book')->get();
        
        $query = Book::active()->with('guru')->latest();
        if ($request->has('search') && $request->search != '') {    
            $query->where(function ($q) use ($request) {
                $q->where('book_name', 'LIKE', '%' . $request->search . '%')
                ->orWhere('book_code', 'LIKE', '%' . $request->search . '%');
            });
        }
        $books = $query->paginate(32)->appends($request->all());

        $books_count = Book::active()->count();
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);

        return view('books-list', compact('landing_data', 'books', 'books_count', 'gurus', 'categories', 'blogs'));
    }
    
    public function book_details(Request $request, $id)
    {     
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);
        $book = Book::with('category', 'guru', 'language')->where('id', $id)->first();
        $similarbooks = Book::active()
                        ->with('category', 'guru', 'language')
                        ->where('category_id', $book->category_id)
                        ->where('id', '!=', $book->id)
                        ->limit(6)
                        ->get();
        if(!$book){
            return back();
        }

        return view('book-details', compact('landing_data', 'book', 'blogs', 'similarbooks'));
    }

}
