<?php

namespace App\Http\Controllers;

use App\CentralLogics\Helpers;
use App\Models\Blog;
use App\Models\Book;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $landing_data = Helpers::get_landing_data();
        $blogs = Blog::active()->latest()->paginate(8);
        $query = $request->input('search');

        $books = Book::active()
                ->where('book_name', 'LIKE', "%{$query}%")
                ->orWhere('book_code', 'LIKE', "%{$query}%")
                ->get();
        $news = Blog::active()->where('title', 'LIKE', "%{$query}%")->get();

        return view('search-results', compact('landing_data', 'blogs', 'query', 'books', 'news'));
    }

}
